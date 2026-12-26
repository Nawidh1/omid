'use client';

import { useRouter } from 'next/navigation';
import { useState } from 'react';
import type { ContactMessage } from '@/types/database';
import AdminFeedback from '@/components/admin/AdminFeedback';
import AdminSectionTitle from '@/components/admin/AdminSectionTitle';
import { useAdminActionFeedback } from '@/components/admin/useAdminActionFeedback';

function statusLabel(status: string) {
  const map: Record<string, string> = { unread: 'Ongelezen', read: 'Gelezen', replied: 'Beantwoord' };
  return map[status] ?? status;
}

function statusClass(status: string) {
  if (status === 'unread') return 'admin-status-badge--pending';
  if (status === 'replied') return 'admin-status-badge--success';
  return 'admin-status-badge--info';
}

export default function AdminMessagesManager({ messages }: { messages: ContactMessage[] }) {
  const router = useRouter();
  const { error, success, setError, setSuccess, clearFeedback } = useAdminActionFeedback();
  const [replyText, setReplyText] = useState<Record<number, string>>({});
  const [sendingId, setSendingId] = useState<number | null>(null);

  async function apiCall(method: string, body: object, successMsg: string) {
    clearFeedback();
    setSendingId(typeof (body as { id?: number }).id === 'number' ? (body as { id: number }).id : null);
    const res = await fetch('/api/admin/messages', {
      method,
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(body),
    });
    const data = await res.json().catch(() => ({}));
    setSendingId(null);
    if (!res.ok) {
      setError(typeof data.error === 'string' ? data.error : 'Actie mislukt.');
      return false;
    }
    setSuccess(typeof data.message === 'string' ? data.message : successMsg);
    router.refresh();
    return true;
  }

  return (
    <>
      <AdminFeedback success={success} error={error} onDismissSuccess={() => setSuccess('')} />

      {messages.length > 0 && (
        <AdminSectionTitle icon="fa-inbox">Berichten ({messages.length})</AdminSectionTitle>
      )}

      <div className="row g-3">
        {messages.map((m) => (
          <div className="col-12" key={m.id}>
            <div className={`admin-data-card admin-message-card${m.status === 'unread' ? ' is-unread' : ''}`}>
              <div className="admin-data-card-top">
                <div>
                  <strong className="admin-data-card-title">{m.name}</strong>
                  <div className="admin-data-card-meta">{m.email}</div>
                  <div className="admin-data-card-meta">{new Date(m.created_at).toLocaleString('nl-NL')}</div>
                </div>
                <span className={`admin-status-badge ${statusClass(m.status)}`}>{statusLabel(m.status)}</span>
              </div>
              <div className="admin-data-card-body">
                <h6 className="admin-message-subject">{m.subject}</h6>
                <p className="admin-message-body">{m.message}</p>
              </div>
              <div className="admin-message-reply">
                <label className="gallery-field-label" htmlFor={`reply-${m.id}`}>Antwoord</label>
                <textarea
                  id={`reply-${m.id}`}
                  className="form-control mb-2"
                  rows={3}
                  placeholder="Typ je antwoord aan de klant..."
                  value={replyText[m.id] ?? ''}
                  onChange={(e) => setReplyText({ ...replyText, [m.id]: e.target.value })}
                />
                <div className="d-flex flex-wrap gap-2">
                  <button
                    type="button"
                    className="gallery-upload-submit admin-action-btn-inline"
                    disabled={sendingId === m.id || !(replyText[m.id]?.trim())}
                    onClick={() => apiCall('POST', { id: m.id, reply: replyText[m.id] ?? '' }, 'Antwoord verzonden.')}
                  >
                    {sendingId === m.id ? <><i className="fas fa-spinner fa-spin" /> Bezig...</> : <><i className="fas fa-paper-plane" /> Beantwoorden</>}
                  </button>
                  <button type="button" className="admin-action-btn" onClick={() => apiCall('PATCH', { id: m.id, status: 'read' }, 'Bericht gemarkeerd als gelezen.')}>
                    <i className="fas fa-envelope-open" /> Gelezen
                  </button>
                  <button type="button" className="admin-action-btn admin-action-btn--danger" onClick={() => apiCall('DELETE', { id: m.id }, 'Bericht verwijderd.')}>
                    <i className="fas fa-trash" /> Verwijder
                  </button>
                </div>
              </div>
            </div>
          </div>
        ))}
      </div>

      {messages.length === 0 && (
        <div className="admin-empty-state modern-card">
          <i className="fas fa-envelope-open" aria-hidden="true" />
          <p>Geen berichten ontvangen.</p>
        </div>
      )}
    </>
  );
}
