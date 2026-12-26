import { NextResponse } from 'next/server';
import { requireAdmin } from '@/lib/auth';
import { createServiceClient } from '@/lib/supabase/server';
import { requireServiceRoleApi } from '@/lib/api-guard';

const ALLOWED_KEYS = [
  'brand_name', 'tagline', 'address', 'email', 'phone',
  'hours_weekday', 'hours_saturday', 'hours_sunday',
  'social_snapchat', 'social_instagram', 'social_tiktok',
  'footer_service_1_label', 'footer_service_1_href',
  'footer_service_2_label', 'footer_service_2_href',
  'footer_service_3_label', 'footer_service_3_href',
  'footer_service_4_label', 'footer_service_4_href',
  'copyright_text',
] as const;

export async function PATCH(request: Request) {
  const guard = requireServiceRoleApi();
  if (guard) return guard;
  const session = await requireAdmin();
  if (!session) return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });

  const body = await request.json();
  const updates: Record<string, string> = { updated_at: new Date().toISOString() };

  for (const key of ALLOWED_KEYS) {
    if (key in body) updates[key] = String(body[key] ?? '').trim();
  }

  const supabase = await createServiceClient();
  const { error } = await supabase.from('site_settings').update(updates).eq('id', 1);
  if (error) return NextResponse.json({ error: error.message }, { status: 500 });

  return NextResponse.json({ success: true });
}
