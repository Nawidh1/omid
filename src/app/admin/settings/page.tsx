import { redirect } from 'next/navigation';
import { requireAdmin } from '@/lib/auth';
import AdminLayout from '@/components/admin/AdminLayout';
import AdminPageHeader from '@/components/admin/AdminPageHeader';
import AdminFormPanel from '@/components/admin/AdminFormPanel';
import ProfileForm from '@/components/ProfileForm';
import AdminFooterSettingsForm from '@/components/admin/AdminFooterSettingsForm';
import { getSiteSettings } from '@/lib/site-settings';

export default async function AdminSettingsPage() {
  const session = await requireAdmin();
  if (!session) redirect('/auth');

  const siteSettings = await getSiteSettings();

  return (
    <AdminLayout profile={session.profile} activePath="/admin/settings">
      <AdminPageHeader
        icon="fa-cog"
        title="Instellingen"
        description="Beheer je profiel, footer en contactgegevens op de website."
      />

      <AdminFormPanel icon="fa-user" title="Mijn profiel" description="Je admin-accountgegevens en wachtwoord." className="mb-4">
        <ProfileForm profile={session.profile} />
      </AdminFormPanel>

      <AdminFormPanel icon="fa-align-left" title="Footer & contactgegevens" description="Deze gegevens worden getoond in de footer en op de contactpagina.">
        <AdminFooterSettingsForm settings={siteSettings} />
      </AdminFormPanel>
    </AdminLayout>
  );
}
