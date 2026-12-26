'use client';

import { useRouter } from 'next/navigation';
import type { Profile } from '@/types/database';
import AdminFeedback from '@/components/admin/AdminFeedback';
import AdminSectionTitle from '@/components/admin/AdminSectionTitle';
import { useAdminActionFeedback } from '@/components/admin/useAdminActionFeedback';

export default function AdminCustomersManager({ customers }: { customers: Profile[] }) {
  const router = useRouter();
  const { error, success, setError, setSuccess, clearFeedback } = useAdminActionFeedback();

  async function updateCustomer(id: string, is_active: boolean) {
    clearFeedback();
    const res = await fetch('/api/admin/customers', {
      method: 'PATCH',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id, is_active }),
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
      setError(typeof data.error === 'string' ? data.error : 'Actie mislukt.');
      return;
    }
    setSuccess(is_active ? 'Klant geactiveerd.' : 'Klant gedeactiveerd.');
    router.refresh();
  }

  async function deleteCustomer(id: string) {
    if (!confirm('Klant en gekoppelde afspraken verwijderen?')) return;
    clearFeedback();
    const res = await fetch('/api/admin/customers', {
      method: 'DELETE',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id }),
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
      setError(typeof data.error === 'string' ? data.error : 'Verwijderen mislukt.');
      return;
    }
    setSuccess('Klant verwijderd.');
    router.refresh();
  }

  return (
    <>
      <AdminFeedback success={success} error={error} onDismissSuccess={() => setSuccess('')} />

      {customers.length > 0 && (
        <AdminSectionTitle icon="fa-users">Klanten ({customers.length})</AdminSectionTitle>
      )}

      <div className="row g-3">
        {customers.map((c) => (
          <div className="col-md-6 col-lg-4" key={c.id}>
            <div className="admin-data-card h-100">
              <div className="admin-data-card-top">
                <div className="admin-data-card-avatar">
                  <i className="fas fa-user" aria-hidden="true" />
                </div>
                <div className="flex-grow-1 min-w-0">
                  <strong className="admin-data-card-title">{c.first_name} {c.last_name}</strong>
                  <div className="admin-data-card-meta text-truncate">{c.email}</div>
                </div>
                <span className={`admin-status-badge ${c.is_active ? 'admin-status-badge--success' : 'admin-status-badge--muted'}`}>
                  {c.is_active ? 'Actief' : 'Inactief'}
                </span>
              </div>
              <div className="admin-data-card-body">
                <div className="admin-data-row">
                  <i className="fas fa-phone" aria-hidden="true" />
                  <span>{c.phone || 'Geen telefoon'}</span>
                </div>
              </div>
              <div className="admin-data-card-actions d-flex gap-2">
                <button
                  type="button"
                  className="admin-action-btn flex-grow-1"
                  onClick={() => updateCustomer(c.id, !c.is_active)}
                >
                  <i className={`fas fa-${c.is_active ? 'user-slash' : 'user-check'}`} />
                  {c.is_active ? 'Deactiveer' : 'Activeer'}
                </button>
                <button type="button" className="admin-action-btn admin-action-btn--danger" onClick={() => deleteCustomer(c.id)}>
                  <i className="fas fa-trash" />
                </button>
              </div>
            </div>
          </div>
        ))}
      </div>

      {customers.length === 0 && (
        <div className="admin-empty-state modern-card">
          <i className="fas fa-users" aria-hidden="true" />
          <p>Nog geen klanten geregistreerd.</p>
        </div>
      )}
    </>
  );
}
