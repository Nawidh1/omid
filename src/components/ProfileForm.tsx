'use client';

import { useState } from 'react';
import { useRouter } from 'next/navigation';
import { createClient } from '@/lib/supabase/client';
import { isSupabaseConfigured } from '@/lib/supabase/env';
import type { Profile } from '@/types/database';
import AdminFeedback from '@/components/admin/AdminFeedback';
import { useAdminActionFeedback } from '@/components/admin/useAdminActionFeedback';

export default function ProfileForm({
  profile,
  variant = 'admin',
}: {
  profile: Profile;
  variant?: 'admin' | 'account';
}) {
  const router = useRouter();
  const { error, success, setError, setSuccess, clearFeedback } = useAdminActionFeedback();
  const [profileLoading, setProfileLoading] = useState(false);
  const [passwordLoading, setPasswordLoading] = useState(false);

  async function handleProfileUpdate(e: React.FormEvent<HTMLFormElement>) {
    e.preventDefault();
    setProfileLoading(true);
    clearFeedback();
    const formData = new FormData(e.currentTarget);
    const res = await fetch('/api/profile', {
      method: 'PATCH',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        first_name: formData.get('first_name'),
        last_name: formData.get('last_name'),
        phone: formData.get('phone'),
      }),
    });
    const data = await res.json().catch(() => ({}));
    if (res.ok) {
      setSuccess('Profiel bijgewerkt.');
      router.refresh();
    } else {
      setError(typeof data.error === 'string' ? data.error : 'Opslaan mislukt.');
    }
    setProfileLoading(false);
  }

  async function handlePasswordChange(e: React.FormEvent<HTMLFormElement>) {
    e.preventDefault();
    setPasswordLoading(true);
    clearFeedback();
    const formData = new FormData(e.currentTarget);
    const password = formData.get('password') as string;
    const confirm = formData.get('confirm_password') as string;
    if (password !== confirm) {
      setError('Wachtwoorden komen niet overeen.');
      setPasswordLoading(false);
      return;
    }

    if (!isSupabaseConfigured()) {
      setError('Supabase is niet geconfigureerd.');
      setPasswordLoading(false);
      return;
    }

    const supabase = createClient();
    const { error: pwError } = await supabase.auth.updateUser({ password });
    if (pwError) setError(pwError.message);
    else setSuccess('Wachtwoord gewijzigd.');
    setPasswordLoading(false);
  }

  const isAccount = variant === 'account';
  const labelClass = isAccount ? 'account-field-label' : 'gallery-field-label';
  const primaryBtnClass = isAccount ? 'account-btn-primary' : 'gallery-upload-submit admin-action-btn-inline';
  const secondaryBtnClass = isAccount ? 'account-btn-secondary' : 'admin-action-btn';

  function Feedback() {
    if (isAccount) {
      return (
        <>
          {success && (
            <div className="account-feedback-success" role="status">
              <i className="fas fa-check-circle" aria-hidden="true" />
              <span>{success}</span>
            </div>
          )}
          {error && <div className="account-feedback-error" role="alert">{error}</div>}
        </>
      );
    }
    return <AdminFeedback success={success} error={error} onDismissSuccess={() => setSuccess('')} />;
  }

  return (
    <>
      <Feedback />

      <form onSubmit={handleProfileUpdate} className="mb-4 no-loading">
        <h6 className="account-form-section-title">Profielgegevens</h6>
        <div className="row g-3">
          <div className="col-md-6">
            <label className={labelClass}>Voornaam</label>
            <input name="first_name" className="form-control" defaultValue={profile.first_name} required />
          </div>
          <div className="col-md-6">
            <label className={labelClass}>Achternaam</label>
            <input name="last_name" className="form-control" defaultValue={profile.last_name} required />
          </div>
          <div className="col-md-6">
            <label className={labelClass}>Email</label>
            <input className="form-control" value={profile.email} disabled />
          </div>
          <div className="col-md-6">
            <label className={labelClass}>Telefoon</label>
            <input name="phone" className="form-control" defaultValue={profile.phone ?? ''} />
          </div>
          <div className="col-12">
            <button type="submit" className={primaryBtnClass} disabled={profileLoading}>
              {profileLoading ? <><i className="fas fa-spinner fa-spin" /> Bezig...</> : <><i className="fas fa-save" /> Opslaan</>}
            </button>
          </div>
        </div>
      </form>

      <form onSubmit={handlePasswordChange} className="no-loading">
        <h6 className="account-form-section-title">Wachtwoord wijzigen</h6>
        <div className="row g-3">
          <div className="col-md-6">
            <label className={labelClass}>Nieuw wachtwoord</label>
            <input type="password" name="password" className="form-control" required minLength={6} />
          </div>
          <div className="col-md-6">
            <label className={labelClass}>Bevestig wachtwoord</label>
            <input type="password" name="confirm_password" className="form-control" required minLength={6} />
          </div>
          <div className="col-12">
            <button type="submit" className={secondaryBtnClass} disabled={passwordLoading}>
              {passwordLoading ? <><i className="fas fa-spinner fa-spin" /> Bezig...</> : <><i className="fas fa-key" /> Wachtwoord wijzigen</>}
            </button>
          </div>
        </div>
      </form>
    </>
  );
}
