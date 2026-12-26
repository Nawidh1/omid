'use client';

import { useRouter } from 'next/navigation';
import { useState } from 'react';
import type { Voucher } from '@/types/database';
import AdminFeedback from '@/components/admin/AdminFeedback';
import AdminFormPanel from '@/components/admin/AdminFormPanel';
import AdminSectionTitle from '@/components/admin/AdminSectionTitle';
import { useAdminActionFeedback } from '@/components/admin/useAdminActionFeedback';

type VoucherWithProfile = Voucher & {
  profiles: { first_name: string; last_name: string } | null;
};

function voucherSource(v: Voucher) {
  if (v.issued_for_count > 0) return `Loyalty (${v.issued_for_count}e bezoek)`;
  return 'Handmatig';
}

export default function AdminCouponsManager({
  vouchers,
  loadError,
}: {
  vouchers: VoucherWithProfile[];
  loadError?: string;
}) {
  const router = useRouter();
  const { error, success, setError, setSuccess, clearFeedback } = useAdminActionFeedback();
  const [testEmail, setTestEmail] = useState('');
  const [loading, setLoading] = useState(false);

  async function deactivate(id: number) {
    clearFeedback();
    const res = await fetch('/api/admin/coupons', {
      method: 'PATCH',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id, is_active: false }),
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
      setError(typeof data.error === 'string' ? data.error : 'Actie mislukt.');
      return;
    }
    setSuccess('Coupon gedeactiveerd.');
    router.refresh();
  }

  async function generateTest(e: React.FormEvent) {
    e.preventDefault();
    clearFeedback();
    setLoading(true);
    const res = await fetch('/api/admin/coupons', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ email: testEmail }),
    });
    const data = await res.json().catch(() => ({}));
    setLoading(false);
    if (!res.ok) {
      setError(typeof data.error === 'string' ? data.error : 'Genereren mislukt.');
      return;
    }
    const code = typeof data.code === 'string' ? data.code : '';
    const linked = data.linkedToCustomer === true;
    const apiMessage = typeof data.message === 'string' ? data.message : '';
    setSuccess(
      apiMessage
        || (code
          ? `Coupon ${code} aangemaakt voor ${testEmail.trim()}${linked ? '' : ' (geen klantaccount met dit e-mailadres gevonden)'}`
          : `Coupon gegenereerd voor ${testEmail.trim()}.`)
    );
    setTestEmail('');
    router.refresh();
  }

  return (
    <>
      <AdminFeedback success={success} error={error || loadError} onDismissSuccess={() => setSuccess('')} />

      <AdminFormPanel
        icon="fa-ticket-alt"
        title="Coupon genereren"
        description="Koppel een coupon aan een klant via e-mail. Verschijnt ook op Mijn Coupons als er een account bestaat."
        className="mb-4"
      >
        <form onSubmit={generateTest} className="no-loading">
          <label className="gallery-field-label" htmlFor="coupon-email">E-mail klant</label>
          <div className="d-flex flex-column flex-sm-row gap-2">
            <input
              id="coupon-email"
              type="email"
              className="form-control"
              placeholder="klant@voorbeeld.nl"
              value={testEmail}
              onChange={(e) => setTestEmail(e.target.value)}
              required
            />
            <button type="submit" className="gallery-upload-submit admin-action-btn-inline flex-shrink-0" disabled={loading}>
              {loading ? <><i className="fas fa-spinner fa-spin" /> Bezig...</> : <><i className="fas fa-plus-circle" /> Genereren</>}
            </button>
          </div>
        </form>
      </AdminFormPanel>

      {vouchers.length > 0 && (
        <AdminSectionTitle icon="fa-tags">Coupons ({vouchers.length})</AdminSectionTitle>
      )}

      <div className="row g-3">
        {vouchers.map((v) => (
          <div className="col-md-6 col-lg-4" key={v.id}>
            <div className="admin-data-card h-100">
              <div className="admin-data-card-top">
                <code className="admin-coupon-code">{v.code}</code>
                <span className={`admin-status-badge ${v.redeemed_at ? 'admin-status-badge--muted' : v.is_active ? 'admin-status-badge--success' : 'admin-status-badge--muted'}`}>
                  {v.redeemed_at ? 'Ingewisseld' : v.is_active ? 'Actief' : 'Inactief'}
                </span>
              </div>
              <div className="admin-data-card-body">
                <div className="admin-data-row">
                  <i className="fas fa-user" aria-hidden="true" />
                  <span className="text-truncate">
                    {v.profiles
                      ? `${v.profiles.first_name} ${v.profiles.last_name}`.trim()
                      : 'Geen gekoppeld account'}
                  </span>
                </div>
                <div className="admin-data-row">
                  <i className="fas fa-envelope" aria-hidden="true" />
                  <span className="text-truncate">{v.email}</span>
                </div>
                <div className="admin-data-row">
                  <i className="fas fa-gift" aria-hidden="true" />
                  <span>{voucherSource(v)}</span>
                </div>
                <div className="admin-data-row">
                  <i className="fas fa-percent" aria-hidden="true" />
                  <span>{v.discount_percentage}% korting</span>
                </div>
                <div className="admin-data-row">
                  <i className="fas fa-clock" aria-hidden="true" />
                  <span>{v.expires_at ? `Verloopt ${new Date(v.expires_at).toLocaleDateString('nl-NL')}` : 'Geen vervaldatum'}</span>
                </div>
              </div>
              {v.is_active && !v.redeemed_at && (
                <div className="admin-data-card-actions">
                  <button type="button" className="admin-action-btn admin-action-btn--warning w-100" onClick={() => deactivate(v.id)}>
                    <i className="fas fa-ban" /> Deactiveer
                  </button>
                </div>
              )}
            </div>
          </div>
        ))}
      </div>

      {vouchers.length === 0 && !loadError && (
        <div className="admin-empty-state modern-card">
          <i className="fas fa-ticket-alt" aria-hidden="true" />
          <p>Nog geen coupons. Klanten ontvangen automatisch een coupon na elke 5e bezoek, of genereer er hierboven een.</p>
        </div>
      )}
    </>
  );
}
