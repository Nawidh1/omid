import { redirect } from 'next/navigation';
import { requireAdmin } from '@/lib/auth';
import AdminLayout from '@/components/admin/AdminLayout';
import AdminPageHeader from '@/components/admin/AdminPageHeader';
import AdminReservationsManager from '@/components/admin/AdminReservationsManager';
import { createServiceClient } from '@/lib/supabase/server';
import type { Reservation } from '@/types/database';

export default async function AdminReservationsPage() {
  const session = await requireAdmin();
  if (!session) redirect('/auth');

  const supabase = await createServiceClient();
  const { data: reservations } = await supabase
    .from('reservations')
    .select('*')
    .order('date', { ascending: false })
    .order('time', { ascending: false });

  return (
    <AdminLayout profile={session.profile} activePath="/admin/reservations">
      <AdminPageHeader
        icon="fa-calendar-alt"
        title="Afspraken"
        description="Beheer boekingen, bevestig of annuleer afspraken."
      />
      <AdminReservationsManager reservations={(reservations ?? []) as Reservation[]} />
    </AdminLayout>
  );
}
