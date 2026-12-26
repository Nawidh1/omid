import { redirect } from 'next/navigation';
import { requireAdmin } from '@/lib/auth';
import AdminLayout from '@/components/admin/AdminLayout';
import AdminPageHeader from '@/components/admin/AdminPageHeader';
import AdminServicesManager from '@/components/admin/AdminServicesManager';
import { createServiceClient } from '@/lib/supabase/server';
import type { Service } from '@/types/database';

export default async function AdminServicesPage() {
  const session = await requireAdmin();
  if (!session) redirect('/auth');

  const supabase = await createServiceClient();
  const { data: services } = await supabase.from('services').select('*').order('created_at', { ascending: false });

  return (
    <AdminLayout profile={session.profile} activePath="/admin/services">
      <AdminPageHeader
        icon="fa-cut"
        title="Diensten"
        description="Beheer diensten, prijzen en foto's op de services-pagina."
      />
      <AdminServicesManager services={(services ?? []) as Service[]} />
    </AdminLayout>
  );
}
