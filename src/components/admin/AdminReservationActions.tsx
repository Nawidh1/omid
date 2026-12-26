'use client';

import { useRouter } from 'next/navigation';
import { useState } from 'react';
import CancellationReasonForm from '@/components/CancellationReasonForm';
import { useAdminActionFeedback } from '@/components/admin/useAdminActionFeedback';
import type { Reservation } from '@/types/database';

export default function AdminReservationActions({
  reservation,
  onSuccess,
  onError,
}: {
  reservation: Reservation;
  onSuccess?: (message: string) => void;
  onError?: (message: string) => void;
}) {
  const router = useRouter();
  const local = useAdminActionFeedback();
  const error = onError ? undefined : local.error;
  const setError = onError ?? local.setError;
  const [showCancelForm, setShowCancelForm] = useState(false);
  const [cancelLoading, setCancelLoading] = useState(false);

  async function updateStatus(status: string, cancellation_reason?: string) {
    setError('');
    const res = await fetch('/api/admin/reservations', {
      method: 'PATCH',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id: reservation.id, status, cancellation_reason }),
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
      const msg = typeof data.error === 'string' ? data.error : 'Actie mislukt.';
      setError(msg);
      return;
    }
    const labels: Record<string, string> = {
      confirmed: 'Afspraak bevestigd.',
      cancelled: 'Afspraak geannuleerd.',
    };
    const msg = typeof data.message === 'string'
      ? data.message
      : labels[status] ?? 'Status bijgewerkt.';
    onSuccess?.(msg);
    setShowCancelForm(false);
    router.refresh();
  }

  async function cancelWithReason(reason: string) {
    setCancelLoading(true);
    await updateStatus('cancelled', reason);
    setCancelLoading(false);
  }

  async function deleteReservation() {
    if (!confirm('Weet u zeker dat u deze afspraak wilt verwijderen?')) return;
    setError('');
    const res = await fetch('/api/admin/reservations', {
      method: 'DELETE',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id: reservation.id }),
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
      const msg = typeof data.error === 'string' ? data.error : 'Verwijderen mislukt.';
      setError(msg);
      return;
    }
    onSuccess?.('Afspraak verwijderd.');
    router.refresh();
  }

  return (
    <div className="w-100">
      {!onError && error && <small className="text-danger d-block mb-2">{error}</small>}
      {showCancelForm ? (
        <CancellationReasonForm
          variant="admin"
          inputId={`cancel-reason-admin-${reservation.id}`}
          loading={cancelLoading}
          onSubmit={cancelWithReason}
          onCancel={() => setShowCancelForm(false)}
        />
      ) : (
        <div className="d-flex flex-wrap gap-2">
          {reservation.status !== 'confirmed' && (
            <button type="button" className="admin-action-btn admin-action-btn--success" onClick={() => updateStatus('confirmed')}>
              <i className="fas fa-check" /> Bevestig
            </button>
          )}
          {reservation.status !== 'cancelled' && (
            <button type="button" className="admin-action-btn admin-action-btn--warning" onClick={() => setShowCancelForm(true)}>
              <i className="fas fa-ban" /> Annuleer
            </button>
          )}
          <button type="button" className="admin-action-btn admin-action-btn--danger" onClick={deleteReservation}>
            <i className="fas fa-trash" /> Verwijder
          </button>
        </div>
      )}
    </div>
  );
}
