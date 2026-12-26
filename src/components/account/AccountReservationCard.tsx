'use client';

import { useRouter } from 'next/navigation';
import { useState } from 'react';
import CancellationReasonForm from '@/components/CancellationReasonForm';

type ReservationCardData = {
  id: number;
  service: string;
  dateLabel: string;
  status: string;
  notes: string | null;
  cancellation_reason: string | null;
};

function statusLabel(status: string) {
  const map: Record<string, string> = {
    pending: 'Wachtend',
    confirmed: 'Bevestigd',
    cancelled: 'Geannuleerd',
  };
  return map[status] ?? status;
}

function statusClass(status: string) {
  if (status === 'pending') return 'account-status-badge--pending';
  if (status === 'confirmed') return 'account-status-badge--confirmed';
  return 'account-status-badge--cancelled';
}

export default function AccountReservationCard({ reservation }: { reservation: ReservationCardData }) {
  const router = useRouter();
  const [showCancelForm, setShowCancelForm] = useState(false);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');

  const canCancel = reservation.status === 'pending' || reservation.status === 'confirmed';

  async function cancelReservation(reason: string) {
    setLoading(true);
    setError('');
    const res = await fetch('/api/reservations', {
      method: 'PATCH',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id: reservation.id, cancellation_reason: reason }),
    });
    const data = await res.json().catch(() => ({}));
    setLoading(false);
    if (!res.ok) {
      setError(typeof data.error === 'string' ? data.error : 'Annuleren mislukt.');
      return;
    }
    setShowCancelForm(false);
    router.refresh();
  }

  return (
    <article className="account-reservation-card h-100">
      <div className="account-reservation-top">
        <div>
          <h3 className="account-reservation-title">{reservation.service}</h3>
          <div className="account-reservation-meta">
            <i className="fas fa-calendar me-1" aria-hidden="true" />
            {reservation.dateLabel}
          </div>
        </div>
        <span className={`account-status-badge ${statusClass(reservation.status)}`}>
          {statusLabel(reservation.status)}
        </span>
      </div>

      {reservation.notes && (
        <p className="account-reservation-meta mb-2">
          <i className="fas fa-sticky-note me-1" aria-hidden="true" />
          {reservation.notes}
        </p>
      )}

      {reservation.status === 'cancelled' && reservation.cancellation_reason && (
        <p className="account-reservation-cancel-reason mb-2">
          <i className="fas fa-comment-alt me-1" aria-hidden="true" />
          <span>{reservation.cancellation_reason}</span>
        </p>
      )}

      {canCancel && !showCancelForm && (
        <button
          type="button"
          className="account-btn-secondary account-reservation-cancel-btn"
          onClick={() => setShowCancelForm(true)}
        >
          <i className="fas fa-ban" aria-hidden="true" />
          Afspraak annuleren
        </button>
      )}

      {showCancelForm && (
        <div className="account-reservation-cancel-form">
          {error && <p className="account-feedback-error mb-2">{error}</p>}
          <CancellationReasonForm
            variant="account"
            inputId={`cancel-reason-${reservation.id}`}
            loading={loading}
            onSubmit={cancelReservation}
            onCancel={() => {
              setShowCancelForm(false);
              setError('');
            }}
          />
        </div>
      )}
    </article>
  );
}
