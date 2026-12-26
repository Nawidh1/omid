import { redirect } from 'next/navigation';
import { requireAdmin } from '@/lib/auth';
import AdminLayout from '@/components/admin/AdminLayout';
import AdminPageHeader from '@/components/admin/AdminPageHeader';
import AdminCustomersManager from '@/components/admin/AdminCustomersManager';
import { createServiceClient } from '@/lib/supabase/server';
import type { Profile } from '@/types/database';

export default async function AdminCustomersPage() {
  const session = await requireAdmin();
  if (!session) redirect('/auth');

  const supabase = await createServiceClient();
  const { data: customers } = await supabase
    .from('profiles')
    .select('*')
    .eq('role', 'customer')
    .order('created_at', { ascending: false });

  return (
    <AdminLayout profile={session.profile} activePath="/admin/customers">
      <AdminPageHeader
        icon="fa-users"
        title="Klanten"
        description="Overzicht van geregistreerde klanten en accountstatus."
      />
      <AdminCustomersManager customers={(customers ?? []) as Profile[]} />
    </AdminLayout>
  );
}
