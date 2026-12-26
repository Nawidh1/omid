'use client';

import { useState } from 'react';
import type { Reservation } from '@/types/database';
import AdminFeedback from '@/components/admin/AdminFeedback';
import AdminSectionTitle from '@/components/admin/AdminSectionTitle';
import AdminReservationActions from '@/components/admin/AdminReservationActions';
import { useAdminActionFeedback } from '@/components/admin/useAdminActionFeedback';
import { formatTimeFromDb } from '@/lib/utils';

function statusLabel(status: string) {
  const map: Record<string, string> = {
    pending: 'Wachtend',
    confirmed: 'Bevestigd',
    cancelled: 'Geannuleerd',
  };
  return map[status] ?? status;
}

function statusClass(status: string) {
  if (status === 'pending') return 'admin-status-badge--pending';
  if (status === 'confirmed') return 'admin-status-badge--success';
  return 'admin-status-badge--muted';
}

export default function AdminReservationsManager({ reservations }: { reservations: Reservation[] }) {
  const { error, success, setError, setSuccess, clearFeedback } = useAdminActionFeedback();
  const [filter, setFilter] = useState<'all' | 'pending' | 'confirmed' | 'cancelled'>('all');

  const filtered = filter === 'all' ? reservations : reservations.filter((r) => r.status === filter);

  return (
    <>
      <AdminFeedback success={success} error={error} onDismissSuccess={() => setSuccess('')} />

      <div className="admin-filter-bar mb-4">
        {(['all', 'pending', 'confirmed', 'cancelled'] as const).map((key) => (
          <button
            key={key}
            type="button"
            className={`admin-filter-btn${filter === key ? ' is-active' : ''}`}
            onClick={() => setFilter(key)}
          >
            {key === 'all' ? 'Alle' : statusLabel(key)}
            <span className="admin-filter-count">
              {key === 'all' ? reservations.length : reservations.filter((r) => r.status === key).length}
            </span>
          </button>
        ))}
      </div>

      {filtered.length > 0 && (
        <AdminSectionTitle icon="fa-calendar-check">
          {filter === 'all' ? `Afspraken (${filtered.length})` : `${statusLabel(filter)} (${filtered.length})`}
        </AdminSectionTitle>
      )}

      <div className="row g-3">
        {filtered.map((r) => (
          <div className="col-lg-6" key={r.id}>
            <div className="admin-data-card h-100">
              <div className="admin-data-card-top">
                <div>
                  <strong className="admin-data-card-title">{r.name}</strong>
                  <div className="admin-data-card-meta">{r.email}</div>
                </div>
                <span className={`admin-status-badge ${statusClass(r.status)}`}>{statusLabel(r.status)}</span>
              </div>
              <div className="admin-data-card-body">
                <div className="admin-data-row">
                  <i className="fas fa-cut" aria-hidden="true" />
                  <span>{r.service}</span>
                </div>
                <div className="admin-data-row">
                  <i className="fas fa-calendar" aria-hidden="true" />
                  <span>{r.date} · {formatTimeFromDb(r.time)}</span>
                </div>
                {r.phone && (
                  <div className="admin-data-row">
                    <i className="fas fa-phone" aria-hidden="true" />
                    <span>{r.phone}</span>
                  </div>
                )}
                {r.notes && <p className="admin-data-note">{r.notes}</p>}
                {r.status === 'cancelled' && r.cancellation_reason && (
                  <p className="admin-data-note admin-data-note--cancel">
                    <i className="fas fa-comment-alt me-1" aria-hidden="true" />
                    {r.cancellation_reason}
                  </p>
                )}
              </div>
              <div className="admin-data-card-actions">
                <AdminReservationActions
                  reservation={r}
                  onSuccess={(msg) => { clearFeedback(); setSuccess(msg); }}
                  onError={setError}
                />
              </div>
            </div>
          </div>
        ))}
      </div>

      {filtered.length === 0 && (
        <div className="admin-empty-state modern-card">
          <i className="fas fa-calendar-times" aria-hidden="true" />
          <p>Geen afspraken gevonden.</p>
        </div>
      )}
    </>
  );
}
