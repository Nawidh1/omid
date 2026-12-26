'use client';

import { useState } from 'react';

type Variant = 'account' | 'admin';

export default function CancellationReasonForm({
  variant = 'account',
  inputId = 'cancel-reason',
  loading = false,
  onSubmit,
  onCancel,
}: {
  variant?: Variant;
  inputId?: string;
  loading?: boolean;
  onSubmit: (reason: string) => void;
  onCancel: () => void;
}) {
  const [reason, setReason] = useState('');
  const [error, setError] = useState('');

  function handleSubmit(e: React.FormEvent) {
    e.preventDefault();
    const trimmed = reason.trim();
    if (!trimmed) {
      setError('Geef een reden voor de annulering op.');
      return;
    }
    if (trimmed.length > 500) {
      setError('Reden is te lang (max. 500 tekens).');
      return;
    }
    setError('');
    onSubmit(trimmed);
  }

  const labelClass = variant === 'account' ? 'account-field-label' : 'gallery-field-label';
  const primaryClass = variant === 'account' ? 'account-btn-primary' : 'admin-action-btn admin-action-btn--warning';
  const secondaryClass = variant === 'account' ? 'account-btn-secondary' : 'admin-action-btn';

  return (
    <form className={`cancellation-reason-form cancellation-reason-form--${variant}`} onSubmit={handleSubmit}>
      <label className={labelClass} htmlFor={inputId}>
        Reden voor annulering
      </label>
      <textarea
        id={inputId}
        className="form-control cancellation-reason-input"
        rows={3}
        maxLength={500}
        placeholder="Bijv. ik kan die dag niet meer..."
        value={reason}
        onChange={(e) => {
          setReason(e.target.value);
          if (error) setError('');
        }}
        disabled={loading}
        required
      />
      {error && <p className="cancellation-reason-error">{error}</p>}
      <div className="cancellation-reason-actions">
        <button type="submit" className={primaryClass} disabled={loading}>
          {loading ? (
            <>
              <i className="fas fa-spinner fa-spin" aria-hidden="true" /> Bezig...
            </>
          ) : (
            <>
              <i className="fas fa-ban" aria-hidden="true" /> Annulering bevestigen
            </>
          )}
        </button>
        <button type="button" className={secondaryClass} onClick={onCancel} disabled={loading}>
          Terug
        </button>
      </div>
    </form>
  );
}
