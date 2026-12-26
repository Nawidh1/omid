'use client';

export default function AdminFeedback({
  success,
  error,
  onDismissSuccess,
}: {
  success?: string;
  error?: string;
  onDismissSuccess?: () => void;
}) {
  return (
    <>
      {success && (
        <div className="gallery-success-banner" role="status">
          <div className="gallery-success-banner-inner">
            <i className="fas fa-check-circle" aria-hidden="true" />
            <span>{success}</span>
          </div>
          {onDismissSuccess && (
            <button type="button" className="gallery-success-dismiss" onClick={onDismissSuccess} aria-label="Sluiten">
              <i className="fas fa-times" />
            </button>
          )}
        </div>
      )}
      {error && <div className="alert alert-danger admin-alert">{error}</div>}
    </>
  );
}
