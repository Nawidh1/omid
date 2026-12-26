'use client';

import { useRouter } from 'next/navigation';
import { useState } from 'react';
import type { SiteSettings } from '@/types/database';
import AdminFeedback from '@/components/admin/AdminFeedback';
import { useAdminActionFeedback } from '@/components/admin/useAdminActionFeedback';

export default function AdminFooterSettingsForm({ settings }: { settings: SiteSettings }) {
  const router = useRouter();
  const [form, setForm] = useState(settings);
  const { error, success, setError, setSuccess, clearFeedback } = useAdminActionFeedback();
  const [loading, setLoading] = useState(false);

  function setField(key: keyof SiteSettings, value: string) {
    setForm((prev) => ({ ...prev, [key]: value }));
  }

  async function handleSubmit(e: React.FormEvent) {
    e.preventDefault();
    setLoading(true);
    clearFeedback();
    const res = await fetch('/api/admin/site-settings', {
      method: 'PATCH',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(form),
    });
    const data = await res.json().catch(() => ({}));
    setLoading(false);
    if (!res.ok) {
      setError(typeof data.error === 'string' ? data.error : 'Opslaan mislukt.');
      return;
    }
    setSuccess('Footer en contactgegevens opgeslagen.');
    router.refresh();
  }

  return (
    <form onSubmit={handleSubmit} className="no-loading">
      <AdminFeedback success={success} error={error} onDismissSuccess={() => setSuccess('')} />

      <h6 className="admin-form-section-title">Algemeen</h6>
      <div className="row g-3 mb-4">
        <div className="col-md-6">
          <label className="gallery-field-label">Bedrijfsnaam</label>
          <input className="form-control" value={form.brand_name} onChange={(e) => setField('brand_name', e.target.value)} required />
        </div>
        <div className="col-md-6">
          <label className="gallery-field-label">Tagline</label>
          <input className="form-control" value={form.tagline} onChange={(e) => setField('tagline', e.target.value)} required />
        </div>
        <div className="col-12">
          <label className="gallery-field-label">Copyright tekst</label>
          <input className="form-control" value={form.copyright_text} onChange={(e) => setField('copyright_text', e.target.value)} required />
        </div>
      </div>

      <h6 className="admin-form-section-title">Contact</h6>
      <div className="row g-3 mb-4">
        <div className="col-12">
          <label className="gallery-field-label">Adres</label>
          <input className="form-control" value={form.address} onChange={(e) => setField('address', e.target.value)} required />
        </div>
        <div className="col-md-6">
          <label className="gallery-field-label">E-mail</label>
          <input type="email" className="form-control" value={form.email} onChange={(e) => setField('email', e.target.value)} required />
        </div>
        <div className="col-md-6">
          <label className="gallery-field-label">Telefoon (optioneel)</label>
          <input className="form-control" value={form.phone ?? ''} onChange={(e) => setField('phone', e.target.value)} />
        </div>
        <div className="col-md-4">
          <label className="gallery-field-label">Ma - Vr</label>
          <input className="form-control" value={form.hours_weekday} onChange={(e) => setField('hours_weekday', e.target.value)} />
        </div>
        <div className="col-md-4">
          <label className="gallery-field-label">Zaterdag</label>
          <input className="form-control" value={form.hours_saturday} onChange={(e) => setField('hours_saturday', e.target.value)} />
        </div>
        <div className="col-md-4">
          <label className="gallery-field-label">Zondag</label>
          <input className="form-control" value={form.hours_sunday} onChange={(e) => setField('hours_sunday', e.target.value)} />
        </div>
      </div>

      <h6 className="admin-form-section-title">Social media</h6>
      <div className="row g-3 mb-4">
        <div className="col-md-4">
          <label className="gallery-field-label">Snapchat URL</label>
          <input className="form-control" value={form.social_snapchat ?? ''} onChange={(e) => setField('social_snapchat', e.target.value)} placeholder="https://..." />
        </div>
        <div className="col-md-4">
          <label className="gallery-field-label">Instagram URL</label>
          <input className="form-control" value={form.social_instagram ?? ''} onChange={(e) => setField('social_instagram', e.target.value)} placeholder="https://..." />
        </div>
        <div className="col-md-4">
          <label className="gallery-field-label">TikTok URL</label>
          <input className="form-control" value={form.social_tiktok ?? ''} onChange={(e) => setField('social_tiktok', e.target.value)} placeholder="https://..." />
        </div>
      </div>

      <h6 className="admin-form-section-title">Diensten in footer</h6>
      <div className="row g-3 mb-4">
        {[1, 2, 3, 4].map((n) => {
          const labelKey = `footer_service_${n}_label` as keyof SiteSettings;
          const hrefKey = `footer_service_${n}_href` as keyof SiteSettings;
          return (
            <div className="col-md-6" key={n}>
              <label className="gallery-field-label">Link {n}</label>
              <div className="input-group mb-2">
                <input className="form-control" value={String(form[labelKey] ?? '')} onChange={(e) => setField(labelKey, e.target.value)} placeholder="Label" />
                <input className="form-control" value={String(form[hrefKey] ?? '')} onChange={(e) => setField(hrefKey, e.target.value)} placeholder="/services#..." />
              </div>
            </div>
          );
        })}
      </div>

      <button type="submit" className="gallery-upload-submit admin-action-btn-inline" disabled={loading}>
        {loading ? <><i className="fas fa-spinner fa-spin" /> Bezig...</> : <><i className="fas fa-save" /> Footer opslaan</>}
      </button>
    </form>
  );
}
