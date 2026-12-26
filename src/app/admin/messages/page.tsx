import { redirect } from 'next/navigation';
import { requireAdmin } from '@/lib/auth';
import AdminLayout from '@/components/admin/AdminLayout';
import AdminPageHeader from '@/components/admin/AdminPageHeader';
import AdminMessagesManager from '@/components/admin/AdminMessagesManager';
import { createServiceClient } from '@/lib/supabase/server';
import type { ContactMessage } from '@/types/database';

export default async function AdminMessagesPage() {
  const session = await requireAdmin();
  if (!session) redirect('/auth');

  const supabase = await createServiceClient();
  const { data: messages } = await supabase
    .from('contact_messages')
    .select('*')
    .order('created_at', { ascending: false });

  return (
    <AdminLayout profile={session.profile} activePath="/admin/messages">
      <AdminPageHeader
        icon="fa-envelope"
        title="Berichten"
        description="Lees en beantwoord contactformulier-berichten van de website."
      />
      <AdminMessagesManager messages={(messages ?? []) as ContactMessage[]} />
    </AdminLayout>
  );
}
