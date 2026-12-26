'use client';

import { useState, Suspense } from 'react';
import { useSearchParams, useRouter } from 'next/navigation';
import { createClient } from '@/lib/supabase/client';
import { isSupabaseConfigured, missingSupabaseEnvMessage } from '@/lib/supabase/env';

function AuthFormInner() {
  const searchParams = useSearchParams();
  const router = useRouter();
  const initialMode = searchParams.get('mode') === 'register' ? 'register' : 'login';
  const adminError = searchParams.get('error') === 'not_admin'
    ? 'Geen admin-toegang. Log in met een admin-account of run supabase/admin_setup.sql in Supabase.'
    : '';
  const [mode, setMode] = useState<'login' | 'register'>(initialMode);
  const [error, setError] = useState(adminError);
  const [success, setSuccess] = useState('');
  const [loading, setLoading] = useState(false);

  if (!isSupabaseConfigured()) {
    return <div className="alert alert-warning">{missingSupabaseEnvMessage()}</div>;
  }

  async function handleLogin(e: React.FormEvent<HTMLFormElement>) {
    e.preventDefault();
    setLoading(true);
    setError('');
    const formData = new FormData(e.currentTarget);
    const email = formData.get('email') as string;
    const password = formData.get('password') as string;

    const supabase = createClient();
    const { data, error: authError } = await supabase.auth.signInWithPassword({ email, password });

    if (authError) {
      setError('Ongeldige inloggegevens.');
      setLoading(false);
      return;
    }

    const { data: sessionData } = await supabase.auth.getSession();
    const token = sessionData.session?.access_token;

    const res = await fetch('/api/auth/profile', {
      cache: 'no-store',
      headers: token ? { Authorization: `Bearer ${token}` } : {},
    });
    const { profile } = await res.json() as { profile: { role: string; is_active: boolean } | null };

    if (!profile) {
      await supabase.auth.signOut();
      setError('Geen profiel gevonden. Run scripts/setup-admin.mjs of supabase/admin_setup.sql in Supabase.');
      setLoading(false);
      return;
    }

    if (!profile.is_active) {
      await supabase.auth.signOut();
      setError('Uw account is gedeactiveerd. Neem contact op met de beheerder.');
      setLoading(false);
      return;
    }

    if (profile.role === 'admin') {
      window.location.href = '/admin/dashboard';
      return;
    }

    router.push('/');
    router.refresh();
  }

  async function handleRegister(e: React.FormEvent<HTMLFormElement>) {
    e.preventDefault();
    setLoading(true);
    setError('');
    const formData = new FormData(e.currentTarget);
    const first_name = formData.get('first_name') as string;
    const last_name = formData.get('last_name') as string;
    const email = formData.get('email') as string;
    const phone = formData.get('phone') as string;
    const password = formData.get('password') as string;
    const confirm_password = formData.get('confirm_password') as string;

    if (password !== confirm_password) {
      setError('Wachtwoorden komen niet overeen.');
      setLoading(false);
      return;
    }
    if (password.length < 6) {
      setError('Wachtwoord moet minimaal 6 karakters bevatten.');
      setLoading(false);
      return;
    }

    const res = await fetch('/api/auth/register', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ first_name, last_name, email, phone, password, confirm_password }),
    });
    const data = await res.json().catch(() => ({}));

    if (!res.ok) {
      if (data.code === 'email_taken') {
        setError(typeof data.error === 'string' ? data.error : 'Dit e-mailadres is al geregistreerd. Ga naar Inloggen.');
        setMode('login');
      } else {
        setError(typeof data.error === 'string' ? data.error : 'Er is een fout opgetreden.');
      }
      setLoading(false);
      return;
    }

    setSuccess(
      typeof data.message === 'string'
        ? data.message
        : 'Account succesvol aangemaakt! U kunt nu inloggen.'
    );
    setMode('login');
    setLoading(false);
  }

  return (
    <div className="auth-page-bg">
      <div className="auth-container">
      <div className="auth-card">
        <div className="auth-tabs">
          <button type="button" className={`auth-tab ${mode === 'login' ? 'active' : ''}`} onClick={() => { setMode('login'); setError(''); }}>
            Inloggen
          </button>
          <button type="button" className={`auth-tab ${mode === 'register' ? 'active' : ''}`} onClick={() => { setMode('register'); setError(''); }}>
            Registreren
          </button>
        </div>

        {error && <div className="alert alert-danger">{error}</div>}
        {success && <div className="alert alert-success">{success}</div>}

        {mode === 'login' ? (
          <form onSubmit={handleLogin} className="no-loading">
            <div className="mb-3">
              <label className="form-label">E-mail</label>
              <input type="email" name="email" className="form-control" required />
            </div>
            <div className="mb-3">
              <label className="form-label">Wachtwoord</label>
              <input type="password" name="password" className="form-control" required />
            </div>
            <button type="submit" className="btn btn-primary w-100" disabled={loading}>
              {loading ? 'Bezig...' : 'Inloggen'}
            </button>
          </form>
        ) : (
          <form onSubmit={handleRegister} className="no-loading">
            <div className="row g-3">
              <div className="col-md-6">
                <label className="form-label">Voornaam</label>
                <input type="text" name="first_name" className="form-control" required />
              </div>
              <div className="col-md-6">
                <label className="form-label">Achternaam</label>
                <input type="text" name="last_name" className="form-control" required />
              </div>
              <div className="col-12">
                <label className="form-label">E-mail</label>
                <input type="email" name="email" className="form-control" required />
              </div>
              <div className="col-12">
                <label className="form-label">Telefoon</label>
                <input type="tel" name="phone" className="form-control" />
              </div>
              <div className="col-md-6">
                <label className="form-label">Wachtwoord</label>
                <input type="password" name="password" className="form-control" required minLength={6} />
              </div>
              <div className="col-md-6">
                <label className="form-label">Bevestig wachtwoord</label>
                <input type="password" name="confirm_password" className="form-control" required minLength={6} />
              </div>
              <div className="col-12">
                <button type="submit" className="btn btn-primary w-100" disabled={loading}>
                  {loading ? 'Bezig...' : 'Registreren'}
                </button>
              </div>
            </div>
          </form>
        )}
      </div>
      </div>

      <style>{`
        .auth-container { min-height: 80vh; display: flex; align-items: center; justify-content: center; padding: 2rem; position: relative; }
        .auth-card { background: var(--bg-surface); border-radius: 16px; padding: 2.5rem; width: 100%; max-width: 480px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); position: relative; z-index: 1; border: 1px solid var(--border-soft); }
        .auth-tabs { display: flex; gap: 0.5rem; margin-bottom: 1.5rem; }
        .auth-tab { flex: 1; padding: 0.75rem; border: none; background: var(--bg-warm); border-radius: 8px; font-weight: 600; cursor: pointer; transition: all 0.3s; }
        .auth-tab.active { background: linear-gradient(135deg, #ffd700, #ffed4e); color: #000; }
        @media (max-width: 575.98px) {
          .auth-container { padding: 1rem; min-height: auto; align-items: flex-start; padding-top: 1.5rem; }
          .auth-card { padding: 1.5rem; max-width: 100%; }
          .auth-tab { min-height: 44px; font-size: 0.9rem; }
        }
      `}</style>
      <style>{`
        .auth-page-bg { background: linear-gradient(135deg, #000000 0%, #1a1a1a 50%, #000000 100%); position: relative; overflow: hidden; min-height: 80vh; }
        .auth-page-bg::before {
          content: '';
          position: absolute;
          inset: 0;
          background:
            radial-gradient(ellipse at 20% 20%, rgba(255, 215, 0, 0.15) 0%, transparent 50%),
            radial-gradient(ellipse at 80% 80%, rgba(255, 215, 0, 0.1) 0%, transparent 50%);
          pointer-events: none;
        }
      `}</style>
    </div>
  );
}

export default function AuthForm() {
  return (
    <Suspense fallback={<div className="text-center py-5">Laden...</div>}>
      <AuthFormInner />
    </Suspense>
  );
}
