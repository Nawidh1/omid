import { NextResponse } from 'next/server';
import { requireAdmin } from '@/lib/auth';
import { createServiceClient } from '@/lib/supabase/server';
import { requireServiceRoleApi } from '@/lib/api-guard';
import { generateCouponCode } from '@/lib/utils';
import { createVoucher, findProfileIdByEmail, linkOrphanVouchers, normalizeEmail } from '@/lib/vouchers';
import { emailDeliveryNote, sendAdminGeneratedCouponEmail } from '@/lib/email';

async function uniqueCode(supabase: Awaited<ReturnType<typeof createServiceClient>>) {
  for (let i = 0; i < 10; i++) {
    const code = generateCouponCode();
    const { data } = await supabase.from('vouchers').select('id').eq('code', code).maybeSingle();
    if (!data) return code;
  }
  return null;
}

export async function POST(request: Request) {
  const guard = requireServiceRoleApi();
  if (guard) return guard;
  const session = await requireAdmin();
  if (!session) return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });

  const body = await request.json();
  const email = normalizeEmail(body.email ?? '');
  if (!email) return NextResponse.json({ error: 'E-mail is verplicht.' }, { status: 400 });

  const supabase = await createServiceClient();
  const code = await uniqueCode(supabase);
  if (!code) return NextResponse.json({ error: 'Kon geen unieke code genereren.' }, { status: 500 });

  const expiresAt = new Date();
  expiresAt.setMonth(expiresAt.getMonth() + 6);

  const userId = await findProfileIdByEmail(supabase, email);
  const { error } = await createVoucher(supabase, {
    email,
    code,
    user_id: userId,
    issued_for_count: 0,
    expires_at: expiresAt.toISOString(),
  });

  if (error) return NextResponse.json({ error: error.message }, { status: 500 });

  const emailResult = await sendAdminGeneratedCouponEmail({
    email,
    code,
    expiresAt: expiresAt.toISOString(),
  });

  return NextResponse.json({
    success: true,
    code,
    linkedToCustomer: !!userId,
    message: `Coupon ${code} aangemaakt.${emailDeliveryNote(emailResult)}`,
  });
}

export async function GET() {
  const guard = requireServiceRoleApi();
  if (guard) return guard;
  const session = await requireAdmin();
  if (!session) return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });

  const supabase = await createServiceClient();
  await linkOrphanVouchers(supabase);

  const { data, error } = await supabase
    .from('vouchers')
    .select('*, profiles(first_name, last_name)')
    .order('issued_at', { ascending: false });

  if (error) return NextResponse.json({ error: error.message }, { status: 500 });
  return NextResponse.json({ vouchers: data ?? [] });
}

export async function PATCH(request: Request) {
  const guard = requireServiceRoleApi();
  if (guard) return guard;
  const session = await requireAdmin();
  if (!session) return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });

  const { id, is_active } = await request.json();
  const supabase = await createServiceClient();
  const { error } = await supabase.from('vouchers').update({ is_active }).eq('id', id);
  if (error) return NextResponse.json({ error: error.message }, { status: 500 });
  return NextResponse.json({ success: true });
}
