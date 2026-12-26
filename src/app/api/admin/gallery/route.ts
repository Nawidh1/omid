import { NextResponse } from 'next/server';
import { requireAdmin } from '@/lib/auth';
import { createServiceClient } from '@/lib/supabase/server';
import { requireServiceRoleApi } from '@/lib/api-guard';
import { deleteUploadedImage, saveUploadedImage } from '@/lib/upload-image';

export const runtime = 'nodejs';
export const dynamic = 'force-dynamic';

export async function POST(request: Request) {
  const guard = requireServiceRoleApi();
  if (guard) return guard;
  const session = await requireAdmin();
  if (!session) return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });

  try {
    const formData = await request.formData();
    const file = formData.get('file');
    const caption = String(formData.get('caption') ?? '').trim();
    const sortOrderRaw = formData.get('sort_order');
    const sort_order = sortOrderRaw ? parseInt(String(sortOrderRaw), 10) : 0;

    if (!(file instanceof File) || file.size === 0) {
      return NextResponse.json({ error: 'Selecteer een afbeelding.' }, { status: 400 });
    }

    const image_url = await saveUploadedImage(file, 'gallery');
    const supabase = await createServiceClient();
    const { data, error } = await supabase
      .from('gallery_items')
      .insert({ image_url, caption, sort_order: Number.isFinite(sort_order) ? sort_order : 0 })
      .select('*')
      .single();

    if (error) {
      await deleteUploadedImage(image_url);
      return NextResponse.json({ error: error.message }, { status: 500 });
    }

    return NextResponse.json({ success: true, item: data });
  } catch (err) {
    const message = err instanceof Error ? err.message : 'Upload mislukt.';
    return NextResponse.json({ error: message }, { status: 400 });
  }
}

export async function PATCH(request: Request) {
  const guard = requireServiceRoleApi();
  if (guard) return guard;
  const session = await requireAdmin();
  if (!session) return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });

  try {
    const formData = await request.formData();
    const id = parseInt(String(formData.get('id') ?? ''), 10);
    if (!Number.isFinite(id)) {
      return NextResponse.json({ error: 'Ongeldig ID.' }, { status: 400 });
    }

    const supabase = await createServiceClient();
    const { data: existing, error: fetchError } = await supabase
      .from('gallery_items')
      .select('*')
      .eq('id', id)
      .single();

    if (fetchError || !existing) {
      return NextResponse.json({ error: 'Foto niet gevonden.' }, { status: 404 });
    }

    const updates: Record<string, unknown> = {};
    if (formData.has('caption')) updates.caption = String(formData.get('caption') ?? '').trim();
    if (formData.has('sort_order')) {
      const sort_order = parseInt(String(formData.get('sort_order')), 10);
      if (Number.isFinite(sort_order)) updates.sort_order = sort_order;
    }
    if (formData.has('is_active')) {
      updates.is_active = String(formData.get('is_active')) === 'true';
    }

    const file = formData.get('file');
    let oldUrlToDelete: string | null = null;
    if (file instanceof File && file.size > 0) {
      const image_url = await saveUploadedImage(file, 'gallery');
      updates.image_url = image_url;
      oldUrlToDelete = existing.image_url;
    }

    const { error } = await supabase.from('gallery_items').update(updates).eq('id', id);
    if (error) {
      if (typeof updates.image_url === 'string') await deleteUploadedImage(updates.image_url);
      return NextResponse.json({ error: error.message }, { status: 500 });
    }

    if (oldUrlToDelete) await deleteUploadedImage(oldUrlToDelete);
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
  const { data: existing } = await supabase.from('gallery_items').select('image_url').eq('id', id).single();

  const { error } = await supabase.from('gallery_items').delete().eq('id', id);
  if (error) return NextResponse.json({ error: error.message }, { status: 500 });

  if (existing?.image_url) await deleteUploadedImage(existing.image_url);
  return NextResponse.json({ success: true });
}
