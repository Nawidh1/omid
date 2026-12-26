import type { SupabaseClient } from '@supabase/supabase-js';

type ServiceSupabase = SupabaseClient;

export function normalizeEmail(email: string) {
  return email.trim().toLowerCase();
}

export async function findProfileIdByEmail(supabase: ServiceSupabase, email: string) {
  const normalized = normalizeEmail(email);
  const { data } = await supabase
    .from('profiles')
    .select('id')
    .ilike('email', normalized)
    .maybeSingle();
  return data?.id ?? null;
}

/** Link vouchers that only have email set (e.g. admin-generated) to a customer profile. */
export async function linkOrphanVouchers(supabase: ServiceSupabase) {
  const { data: orphans } = await supabase
    .from('vouchers')
    .select('id, email')
    .is('user_id', null);

  for (const voucher of orphans ?? []) {
    const userId = await findProfileIdByEmail(supabase, voucher.email);
    if (!userId) continue;
    await supabase.from('vouchers').update({ user_id: userId }).eq('id', voucher.id);
  }
}

export async function createVoucher(
  supabase: ServiceSupabase,
  input: {
    email: string;
    code: string;
    issued_for_count: number;
    discount_percentage?: number;
    minimum_amount?: number;
    expires_at: string;
    user_id?: string | null;
  }
) {
  const email = normalizeEmail(input.email);
  const userId = input.user_id ?? (await findProfileIdByEmail(supabase, email));

  return supabase.from('vouchers').insert({
    email,
    code: input.code,
    user_id: userId,
    issued_for_count: input.issued_for_count,
    discount_percentage: input.discount_percentage ?? 100,
    minimum_amount: input.minimum_amount ?? 0,
    expires_at: input.expires_at,
    is_active: true,
  });
}
