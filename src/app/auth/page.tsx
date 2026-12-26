import SiteLayout from '@/components/SiteLayout';
import AuthForm from '@/components/AuthForm';

export default function AuthPage() {
  return (
    <SiteLayout currentPage="auth">
      <AuthForm />
    </SiteLayout>
  );
}
