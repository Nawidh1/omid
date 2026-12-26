import { redirect } from 'next/navigation';
import { requireAdmin } from '@/lib/auth';
import AdminLayout from '@/components/admin/AdminLayout';
import AdminPageHeader from '@/components/admin/AdminPageHeader';
import AdminCouponsManager from '@/components/admin/AdminCouponsManager';
import { createServiceClient } from '@/lib/supabase/server';
import { linkOrphanVouchers } from '@/lib/vouchers';
import type { Voucher } from '@/types/database';

type VoucherWithProfile = Voucher & {
  profiles: { first_name: string; last_name: string } | null;
};

export default async function AdminCouponsPage() {
  const session = await requireAdmin();
  if (!session) redirect('/auth');

  const supabase = await createServiceClient();
  await linkOrphanVouchers(supabase);

  const { data: vouchers, error } = await supabase
    .from('vouchers')
    .select('*, profiles(first_name, last_name)')
    .order('issued_at', { ascending: false });

  if (error) {
    console.error('Admin coupons load failed:', error.message);
  }

  return (
    <AdminLayout profile={session.profile} activePath="/admin/coupons">
      <AdminPageHeader
        icon="fa-ticket-alt"
        title="Coupons"
        description="Alle loyalty-coupons van klanten — automatisch na elke 5e bezoek of handmatig gegenereerd."
      />
      <AdminCouponsManager
        vouchers={(vouchers ?? []) as VoucherWithProfile[]}
        loadError={error?.message}
      />
    </AdminLayout>
  );
}
