'use client';

import { useRouter } from 'next/navigation';
import { useEffect, useRef, useState } from 'react';
import type { Service } from '@/types/database';

const ACCEPT = 'image/jpeg,image/png,image/webp,image/gif,.jpg,.jpeg,.png,.webp,.gif';
const DEFAULT_IMAGE = '/images/diensten.jpeg';

function pickImageFile(files: FileList | null): File | null {
  if (!files?.length) return null;
  const file = files[0];
  const ext = file.name.split('.').pop()?.toLowerCase() ?? '';
  if (['jpg', 'jpeg', 'png', 'webp', 'gif'].includes(ext)) return file;
  return null;
}

const emptyForm = () => ({
  name: '',
  description: '',
  price: '',
  duration: '30',
  file: null as File | null,
});

export default function AdminServicesManager({ services }: { services: Service[] }) {
  const router = useRouter();
  const fileInputRef = useRef<HTMLInputElement>(null);
  const cardRefs = useRef<Map<number, HTMLDivElement>>(new Map());
  const [error, setError] = useState('');
  const [success, setSuccess] = useState('');
  const [highlightId, setHighlightId] = useState<number | null>(null);
  const [highlightLabel, setHighlightLabel] = useState('');
  const [loading, setLoading] = useState(false);
  const [dragOver, setDragOver] = useState(false);
  const [previewUrl, setPreviewUrl] = useState<string | null>(null);
  const [form, setForm] = useState(emptyForm);
  const [editingId, setEditingId] = useState<number | null>(null);
  const [editForm, setEditForm] = useState({
    name: '',
    description: '',
    price: '',
    duration: '30',
    file: null as File | null,
    currentImage: DEFAULT_IMAGE,
  });
  const [editPreviewUrl, setEditPreviewUrl] = useState<string | null>(null);

  useEffect(() => {
    if (!form.file) {
      setPreviewUrl(null);
      return;
    }
    const url = URL.createObjectURL(form.file);
    setPreviewUrl(url);
    return () => URL.revokeObjectURL(url);
  }, [form.file]);

  useEffect(() => {
    if (!editForm.file) {
      setEditPreviewUrl(null);
      return;
    }
    const url = URL.createObjectURL(editForm.file);
    setEditPreviewUrl(url);
    return () => URL.revokeObjectURL(url);
  }, [editForm.file]);

  useEffect(() => {
    if (!success) return;
    const t = setTimeout(() => setSuccess(''), 8000);
    return () => clearTimeout(t);
  }, [success]);

  useEffect(() => {
    if (highlightId == null) return;
    const el = cardRefs.current.get(highlightId);
    if (!el) return;
    el.scrollIntoView({ behavior: 'smooth', block: 'center' });
    const t = setTimeout(() => {
      setHighlightId(null);
      setHighlightLabel('');
    }, 5000);
    return () => clearTimeout(t);
  }, [highlightId, services]);

  function clearFeedback() {
    setError('');
    setSuccess('');
  }

  function setFile(file: File | null) {
    setForm((prev) => ({ ...prev, file }));
    clearFeedback();
  }

  function handleFileInput(e: React.ChangeEvent<HTMLInputElement>) {
    const file = pickImageFile(e.target.files);
    if (e.target.files?.length && !file) {
      setError('Alleen JPG, PNG, WebP of GIF is toegestaan.');
      e.target.value = '';
      return;
    }
    if (file) setFile(file);
  }

  function handleDrop(e: React.DragEvent) {
    e.preventDefault();
    setDragOver(false);
    const file = pickImageFile(e.dataTransfer.files);
    if (!file) {
      setError('Alleen JPG, PNG, WebP of GIF is toegestaan.');
      return;
    }
    setFile(file);
  }

  async function handleCreate(e: React.FormEvent) {
    e.preventDefault();
    setLoading(true);
    clearFeedback();
    const fd = new FormData();
    fd.append('name', form.name);
    fd.append('description', form.description);
    fd.append('price', form.price);
    fd.append('duration', form.duration);
    if (form.file) fd.append('file', form.file);

    const res = await fetch('/api/admin/services', { method: 'POST', body: fd, credentials: 'same-origin' });
    const data = await res.json().catch(() => ({}));
    setLoading(false);

    if (!res.ok) {
      setError(typeof data.error === 'string' ? data.error : 'Toevoegen mislukt.');
      return;
    }

    const newId = typeof data.service?.id === 'number' ? data.service.id : null;
    setSuccess(`Dienst "${form.name.trim()}" is toegevoegd.`);
    if (newId) {
      setHighlightId(newId);
      setHighlightLabel('Zojuist toegevoegd');
    }
    setForm(emptyForm());
    if (fileInputRef.current) fileInputRef.current.value = '';
    router.refresh();
  }

  function startEdit(service: Service) {
    setEditingId(service.id);
    setEditForm({
      name: service.name,
      description: service.description ?? '',
      price: String(service.price),
      duration: String(service.duration),
      file: null,
      currentImage: service.image_url ?? DEFAULT_IMAGE,
    });
    clearFeedback();
  }

  async function handleUpdate(e: React.FormEvent) {
    e.preventDefault();
    if (editingId === null) return;
    setLoading(true);
    clearFeedback();
    const fd = new FormData();
    fd.append('id', String(editingId));
    fd.append('name', editForm.name);
    fd.append('description', editForm.description);
    fd.append('price', editForm.price);
    fd.append('duration', editForm.duration);
    if (editForm.file) fd.append('file', editForm.file);

    const res = await fetch('/api/admin/services', { method: 'PATCH', body: fd, credentials: 'same-origin' });
    const data = await res.json().catch(() => ({}));
    setLoading(false);

    if (!res.ok) {
      setError(typeof data.error === 'string' ? data.error : 'Opslaan mislukt.');
      return;
    }

    setSuccess('Dienst bijgewerkt.');
    setHighlightId(editingId);
    setHighlightLabel('Bijgewerkt');
    setEditingId(null);
    router.refresh();
  }

  async function handleDelete(id: number) {
    if (!confirm('Dienst verwijderen?')) return;
    clearFeedback();
    const res = await fetch('/api/admin/services', {
      method: 'DELETE',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id }),
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
      setError(typeof data.error === 'string' ? data.error : 'Verwijderen mislukt.');
      return;
    }
    setSuccess('Dienst verwijderd.');
    router.refresh();
  }

  const previewSrc = previewUrl ?? null;

  return (
    <>
      {success && (
        <div className="gallery-success-banner" role="status">
          <div className="gallery-success-banner-inner">
            <i className="fas fa-check-circle" aria-hidden="true" />
            <span>{success}</span>
          </div>
          <button type="button" className="gallery-success-dismiss" onClick={() => setSuccess('')} aria-label="Sluiten">
            <i className="fas fa-times" />
          </button>
        </div>
      )}
      {error && <div className="alert alert-danger">{error}</div>}

      <form onSubmit={handleCreate} className="gallery-upload-panel modern-card no-loading">
        <div className="gallery-upload-header">
          <div className="gallery-upload-header-icon">
            <i className="fas fa-cut" aria-hidden="true" />
          </div>
          <div>
            <h5>Nieuwe dienst</h5>
            <p>Voeg een dienst toe die op de website wordt getoond.</p>
          </div>
        </div>

        <div className="gallery-upload-body">
          <div className="row g-4">
            <div className="col-lg-4">
              <label className="gallery-field-label d-block mb-2">Afbeelding (optioneel)</label>
              <div
                className={`gallery-dropzone gallery-dropzone--compact${dragOver ? ' is-dragover' : ''}${previewSrc ? ' has-preview' : ''}`}
                onDragOver={(e) => { e.preventDefault(); setDragOver(true); }}
                onDragLeave={() => setDragOver(false)}
                onDrop={handleDrop}
              >
                <div className="gallery-dropzone-content" aria-hidden="true">
                  {previewSrc ? (
                    <div className="gallery-dropzone-preview-wrap">
                      <img src={previewSrc} alt="" className="gallery-dropzone-preview" />
                      <span className="gallery-dropzone-change">
                        <i className="fas fa-sync-alt me-1" />Wijzigen
                      </span>
                    </div>
                  ) : (
                    <>
                      <div className="gallery-dropzone-icon">
                        <i className="fas fa-image" />
                      </div>
                      <p className="gallery-dropzone-title">Foto kiezen</p>
                      <p className="gallery-dropzone-hint">Standaard foto als je niets kiest</p>
                    </>
                  )}
                </div>
                <input
                  ref={fileInputRef}
                  type="file"
                  className="gallery-dropzone-input"
                  accept={ACCEPT}
                  onChange={handleFileInput}
                  onClick={(e) => { (e.target as HTMLInputElement).value = ''; }}
                  aria-label="Dienstafbeelding kiezen"
                />
              </div>
            </div>

            <div className="col-lg-8">
              <div className="gallery-upload-fields">
                <div className="row g-3">
                  <div className="col-md-8">
                    <label className="gallery-field-label" htmlFor="svc-name">Naam</label>
                    <input
                      id="svc-name"
                      className="form-control"
                      placeholder="Bijv. Heren knippen"
                      value={form.name}
                      onChange={(e) => setForm({ ...form, name: e.target.value })}
                      required
                    />
                  </div>
                  <div className="col-md-4">
                    <label className="gallery-field-label" htmlFor="svc-price">Prijs (€)</label>
                    <input
                      id="svc-price"
                      type="number"
                      step="0.01"
                      min="0"
                      className="form-control"
                      placeholder="25.00"
                      value={form.price}
                      onChange={(e) => setForm({ ...form, price: e.target.value })}
                      required
                    />
                  </div>
                  <div className="col-md-4">
                    <label className="gallery-field-label" htmlFor="svc-duration">Duur (min)</label>
                    <input
                      id="svc-duration"
                      type="number"
                      min="1"
                      className="form-control"
                      value={form.duration}
                      onChange={(e) => setForm({ ...form, duration: e.target.value })}
                      required
                    />
                  </div>
                  <div className="col-md-8">
                    <label className="gallery-field-label" htmlFor="svc-desc">Beschrijving</label>
                    <input
                      id="svc-desc"
                      className="form-control"
                      placeholder="Korte omschrijving van de dienst"
                      value={form.description}
                      onChange={(e) => setForm({ ...form, description: e.target.value })}
                    />
                  </div>
                </div>

                <div className="gallery-upload-actions mt-2">
                  <button type="submit" className="gallery-upload-submit" disabled={loading}>
                    {loading ? (
                      <><i className="fas fa-spinner fa-spin" aria-hidden="true" /> Bezig...</>
                    ) : (
                      <><i className="fas fa-plus-circle" aria-hidden="true" /> Dienst toevoegen</>
                    )}
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </form>

      {services.length > 0 && (
        <h6 className="gallery-section-title">
          <i className="fas fa-list" aria-hidden="true" />
          Huidige diensten ({services.length})
        </h6>
      )}

      <div className="row g-3">
        {services.map((s) => (
          <div
            className="col-md-6 col-lg-4"
            key={s.id}
            ref={(el) => {
              if (el) cardRefs.current.set(s.id, el);
              else cardRefs.current.delete(s.id);
            }}
          >
            <div className={`gallery-admin-card h-100${highlightId === s.id ? ' is-highlighted' : ''}`}>
              {editingId === s.id ? (
                <form onSubmit={handleUpdate} className="no-loading p-3">
                  <img
                    src={editPreviewUrl ?? editForm.currentImage}
                    alt={editForm.name}
                    className="gallery-admin-card-img rounded mb-3"
                  />
                  <div className="mb-2">
                    <label className="gallery-field-label">Nieuwe afbeelding (optioneel)</label>
                    <input
                      type="file"
                      className="form-control form-control-sm"
                      accept={ACCEPT}
                      onClick={(e) => { (e.target as HTMLInputElement).value = ''; }}
                      onChange={(e) => setEditForm({ ...editForm, file: e.target.files?.[0] ?? null })}
                    />
                  </div>
                  <label className="gallery-field-label">Naam</label>
                  <input className="form-control form-control-sm mb-2" value={editForm.name} onChange={(e) => setEditForm({ ...editForm, name: e.target.value })} required />
                  <div className="row g-2 mb-2">
                    <div className="col-6">
                      <label className="gallery-field-label">Prijs</label>
                      <input type="number" step="0.01" className="form-control form-control-sm" value={editForm.price} onChange={(e) => setEditForm({ ...editForm, price: e.target.value })} required />
                    </div>
                    <div className="col-6">
                      <label className="gallery-field-label">Min</label>
                      <input type="number" className="form-control form-control-sm" value={editForm.duration} onChange={(e) => setEditForm({ ...editForm, duration: e.target.value })} required />
                    </div>
                  </div>
                  <label className="gallery-field-label">Beschrijving</label>
                  <input className="form-control form-control-sm mb-3" value={editForm.description} onChange={(e) => setEditForm({ ...editForm, description: e.target.value })} />
                  <div className="d-flex gap-2">
                    <button type="submit" className="btn btn-sm gallery-upload-submit flex-grow-1" disabled={loading}>Opslaan</button>
                    <button type="button" className="btn btn-sm btn-outline-secondary" onClick={() => setEditingId(null)}>Annuleer</button>
                  </div>
                </form>
              ) : (
                <>
                  <img src={s.image_url ?? DEFAULT_IMAGE} alt={s.name} className="gallery-admin-card-img" />
                  <div className="gallery-admin-card-body">
                    {highlightId === s.id && highlightLabel && (
                      <span className="gallery-admin-card-new">{highlightLabel}</span>
                    )}
                    <span className="gallery-admin-card-order">{s.duration} min · €{Number(s.price).toFixed(2)}</span>
                    <p className="gallery-admin-card-caption">{s.name}</p>
                    {s.description && <p className="text-muted small mb-3">{s.description}</p>}
                    <div className="d-flex gap-2">
                      <button type="button" className="btn btn-sm btn-outline-secondary flex-grow-1" onClick={() => startEdit(s)}>
                        <i className="fas fa-pen me-1" />Bewerken
                      </button>
                      <button type="button" className="btn btn-sm btn-outline-danger" onClick={() => handleDelete(s.id)}>
                        <i className="fas fa-trash" />
                      </button>
                    </div>
                  </div>
                </>
              )}
            </div>
          </div>
        ))}
      </div>

      {services.length === 0 && (
        <div className="modern-card p-4 text-center text-muted">
          Nog geen diensten. Voeg hierboven je eerste dienst toe.
        </div>
      )}
    </>
  );
}
