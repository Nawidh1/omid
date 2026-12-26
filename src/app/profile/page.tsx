import { redirect } from 'next/navigation';
import SiteLayout from '@/components/SiteLayout';
import AccountShell from '@/components/account/AccountShell';
import AccountSectionTitle from '@/components/account/AccountSectionTitle';
import ProfileForm from '@/components/ProfileForm';
import { requireAuth } from '@/lib/auth';

export default async function ProfilePage() {
  const session = await requireAuth();
  if (!session) redirect('/auth');

  return (
    <SiteLayout currentPage="profile">
      <AccountShell
        active="profile"
        icon="fa-user-edit"
        title="Mijn Profiel"
        description="Beheer je gegevens en wachtwoord."
      >
        <AccountSectionTitle icon="fa-user-edit">Accountinstellingen</AccountSectionTitle>
        <ProfileForm profile={session.profile} variant="account" />
      </AccountShell>
    </SiteLayout>
  );
}
