import { NextResponse } from 'next/server';
import { requireAdmin } from '@/lib/auth';
import { createServiceClient } from '@/lib/supabase/server';
import { requireServiceRoleApi } from '@/lib/api-guard';
import { deleteUploadedImage, saveUploadedImage } from '@/lib/upload-image';

export const runtime = 'nodejs';
export const dynamic = 'force-dynamic';

const DEFAULT_IMAGE = '/images/diensten.jpeg';

export async function POST(request: Request) {
  const guard = requireServiceRoleApi();
  if (guard) return guard;
  const session = await requireAdmin();
  if (!session) return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });

  const contentType = request.headers.get('content-type') ?? '';

  try {
    if (contentType.includes('multipart/form-data')) {
      const formData = await request.formData();
      const name = String(formData.get('name') ?? '').trim();
      const description = String(formData.get('description') ?? '').trim();
      const price = parseFloat(String(formData.get('price') ?? ''));
      const duration = parseInt(String(formData.get('duration') ?? '30'), 10);

      if (!name) return NextResponse.json({ error: 'Naam is verplicht.' }, { status: 400 });
      if (!Number.isFinite(price)) return NextResponse.json({ error: 'Ongeldige prijs.' }, { status: 400 });
      if (!Number.isFinite(duration)) return NextResponse.json({ error: 'Ongeldige duur.' }, { status: 400 });

      let image_url = DEFAULT_IMAGE;
      const file = formData.get('file');
      if (file instanceof File && file.size > 0) {
        image_url = await saveUploadedImage(file, 'services');
      }

      const supabase = await createServiceClient();
      const { data, error } = await supabase
        .from('services')
        .insert({ name, description: description || null, price, duration, image_url })
        .select('*')
        .single();

      if (error) {
        if (image_url !== DEFAULT_IMAGE) await deleteUploadedImage(image_url);
        return NextResponse.json({ error: error.message }, { status: 500 });
      }

      return NextResponse.json({ success: true, service: data });
    }

    const body = await request.json();
    const supabase = await createServiceClient();
    const { data, error } = await supabase.from('services').insert(body).select('*').single();
    if (error) return NextResponse.json({ error: error.message }, { status: 500 });
    return NextResponse.json({ success: true, service: data });
  } catch (err) {
    const message = err instanceof Error ? err.message : 'Opslaan mislukt.';
    return NextResponse.json({ error: message }, { status: 400 });
  }
}

export async function PATCH(request: Request) {
  const guard = requireServiceRoleApi();
  if (guard) return guard;
  const session = await requireAdmin();
  if (!session) return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });

  const contentType = request.headers.get('content-type') ?? '';

  try {
    if (contentType.includes('multipart/form-data')) {
      const formData = await request.formData();
      const id = parseInt(String(formData.get('id') ?? ''), 10);
      if (!Number.isFinite(id)) return NextResponse.json({ error: 'Ongeldig ID.' }, { status: 400 });

      const supabase = await createServiceClient();
      const { data: existing, error: fetchError } = await supabase.from('services').select('*').eq('id', id).single();
      if (fetchError || !existing) return NextResponse.json({ error: 'Dienst niet gevonden.' }, { status: 404 });

      const updates: Record<string, unknown> = {};
      if (formData.has('name')) updates.name = String(formData.get('name') ?? '').trim();
      if (formData.has('description')) updates.description = String(formData.get('description') ?? '').trim() || null;
      if (formData.has('price')) {
        const price = parseFloat(String(formData.get('price')));
        if (!Number.isFinite(price)) return NextResponse.json({ error: 'Ongeldige prijs.' }, { status: 400 });
        updates.price = price;
      }
      if (formData.has('duration')) {
        const duration = parseInt(String(formData.get('duration')), 10);
        if (!Number.isFinite(duration)) return NextResponse.json({ error: 'Ongeldige duur.' }, { status: 400 });
        updates.duration = duration;
      }

      const file = formData.get('file');
      let oldUrlToDelete: string | null = null;
      if (file instanceof File && file.size > 0) {
        updates.image_url = await saveUploadedImage(file, 'services');
        oldUrlToDelete = existing.image_url;
      }

      const { data, error } = await supabase.from('services').update(updates).eq('id', id).select('*').single();
      if (error) {
        if (typeof updates.image_url === 'string') await deleteUploadedImage(updates.image_url as string);
        return NextResponse.json({ error: error.message }, { status: 500 });
      }

      if (oldUrlToDelete && oldUrlToDelete !== DEFAULT_IMAGE) await deleteUploadedImage(oldUrlToDelete);
      return NextResponse.json({ success: true, service: data });
    }

    const { id, ...updates } = await request.json();
    const supabase = await createServiceClient();
    const { error } = await supabase.from('services').update(updates).eq('id', id);
    if (error) return NextResponse.json({ error: error.message }, { status: 500 });
    return NextResponse.json({ success: true });
  } catch (err) {
    const message = err instanceof Error ? err.message : 'Bijwerken mislukt.';
    return NextResponse.json({ error: message }, { status: 400 });
  }
}

export async function DELETE(request: Request) {
  const guard = requireServiceRoleApi();
  if (guard) return guard;
  const session = await requireAdmin();
  if (!session) return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });

  const { id } = await request.json();
  const supabase = await createServiceClient();
  const { data: existing } = await supabase.from('services').select('image_url').eq('id', id).single();

  const { error } = await supabase.from('services').delete().eq('id', id);
  if (error) return NextResponse.json({ error: error.message }, { status: 500 });

  if (existing?.image_url && existing.image_url !== DEFAULT_IMAGE) {
    await deleteUploadedImage(existing.image_url);
  }
  return NextResponse.json({ success: true });
}
