'use client';

import { useRouter } from 'next/navigation';
import { useEffect, useRef, useState } from 'react';
import type { GalleryItem } from '@/types/database';

const ACCEPT = 'image/jpeg,image/png,image/webp,image/gif,.jpg,.jpeg,.png,.webp,.gif';

function pickImageFile(files: FileList | null): File | null {
  if (!files?.length) return null;
  const file = files[0];
  const ext = file.name.split('.').pop()?.toLowerCase() ?? '';
  if (['jpg', 'jpeg', 'png', 'webp', 'gif'].includes(ext)) return file;
  return null;
}

export default function AdminGalleryManager({ items }: { items: GalleryItem[] }) {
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
  const [form, setForm] = useState({ caption: '', sort_order: String(items.length + 1), file: null as File | null });
  const [editingId, setEditingId] = useState<number | null>(null);
  const [editForm, setEditForm] = useState({ caption: '', sort_order: '1', file: null as File | null });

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
  }, [highlightId, items]);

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
    if (!form.file) {
      setError('Selecteer of sleep een afbeelding.');
      return;
    }
    setLoading(true);
    clearFeedback();
    const fd = new FormData();
    fd.append('file', form.file);
    fd.append('caption', form.caption);
    fd.append('sort_order', form.sort_order);
    const res = await fetch('/api/admin/gallery', { method: 'POST', body: fd, credentials: 'same-origin' });
    const data = await res.json().catch(() => ({}));
    setLoading(false);
    if (!res.ok) {
      setError(typeof data.error === 'string' ? data.error : 'Toevoegen mislukt.');
      return;
    }
    const newId = typeof data.item?.id === 'number' ? data.item.id : null;
    const captionNote = form.caption.trim() ? ` "${form.caption.trim()}"` : '';
    setSuccess(`Foto${captionNote} is toegevoegd aan de galerij.`);
    if (newId) {
      setHighlightId(newId);
      setHighlightLabel('Zojuist toegevoegd');
    }
    setForm({ caption: '', sort_order: String(items.length + 2), file: null });
    if (fileInputRef.current) fileInputRef.current.value = '';
    router.refresh();
  }

  function startEdit(item: GalleryItem) {
    setEditingId(item.id);
    setEditForm({ caption: item.caption, sort_order: String(item.sort_order), file: null });
    setError('');
  }

  async function handleUpdate(e: React.FormEvent) {
    e.preventDefault();
    if (editingId === null) return;
    setLoading(true);
    clearFeedback();
    const fd = new FormData();
    fd.append('id', String(editingId));
    fd.append('caption', editForm.caption);
    fd.append('sort_order', editForm.sort_order);
    if (editForm.file) fd.append('file', editForm.file);
    const res = await fetch('/api/admin/gallery', { method: 'PATCH', body: fd, credentials: 'same-origin' });
    const data = await res.json().catch(() => ({}));
    setLoading(false);
    if (!res.ok) {
      setError(typeof data.error === 'string' ? data.error : 'Opslaan mislukt.');
      return;
    }
    setSuccess('Wijzigingen opgeslagen.');
    setHighlightId(editingId);
    setHighlightLabel('Bijgewerkt');
    setEditingId(null);
    router.refresh();
  }

  async function handleDelete(id: number) {
    if (!confirm('Foto verwijderen?')) return;
    clearFeedback();
    const res = await fetch('/api/admin/gallery', {
      method: 'DELETE',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ id }),
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
      setError(typeof data.error === 'string' ? data.error : 'Verwijderen mislukt.');
      return;
    }
    setSuccess('Foto verwijderd uit de galerij.');
    router.refresh();
  }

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
            <i className="fas fa-cloud-upload-alt" aria-hidden="true" />
          </div>
          <div>
            <h5>Nieuwe galerijfoto</h5>
            <p>Voeg een foto toe aan de publieke galerij op de website.</p>
          </div>
        </div>

        <div className="gallery-upload-body">
          <div className="row g-4">
            <div className="col-lg-5">
              <div
                className={`gallery-dropzone${dragOver ? ' is-dragover' : ''}${previewUrl ? ' has-preview' : ''}`}
                onDragOver={(e) => { e.preventDefault(); setDragOver(true); }}
                onDragLeave={() => setDragOver(false)}
                onDrop={handleDrop}
              >
                <div className="gallery-dropzone-content" aria-hidden="true">
                  {previewUrl ? (
                    <div className="gallery-dropzone-preview-wrap">
                      <img src={previewUrl} alt="" className="gallery-dropzone-preview" />
                      <span className="gallery-dropzone-change">
                        <i className="fas fa-sync-alt me-1" />Klik om te wijzigen
                      </span>
                    </div>
                  ) : (
                    <>
                      <div className="gallery-dropzone-icon">
                        <i className="fas fa-image" />
                      </div>
                      <p className="gallery-dropzone-title">Sleep een foto hierheen</p>
                      <p className="gallery-dropzone-hint">of klik om een bestand te kiezen</p>
                      <span className="gallery-dropzone-browse">
                        <i className="fas fa-folder-open" aria-hidden="true" /> Bestand kiezen
                      </span>
                    </>
                  )}
                </div>
                <input
                  ref={fileInputRef}
                  id="gallery-file-input"
                  type="file"
                  className="gallery-dropzone-input"
                  accept={ACCEPT}
                  onChange={handleFileInput}
                  onClick={(e) => { (e.target as HTMLInputElement).value = ''; }}
                  aria-label="Afbeelding kiezen"
                />
              </div>
              <span className="gallery-field-hint mt-2 d-block text-center">
                JPG, PNG, WebP of GIF · max. 5 MB
              </span>
            </div>

            <div className="col-lg-7">
              <div className="gallery-upload-fields">
                <div>
                  <label className="gallery-field-label" htmlFor="gallery-caption">
                    Bijschrift
                  </label>
                  <input
                    id="gallery-caption"
                    className="form-control"
                    placeholder="Bijv. Skin fade • Strak en modern"
                    value={form.caption}
                    onChange={(e) => setForm({ ...form, caption: e.target.value })}
                  />
                  <span className="gallery-field-hint">Wordt getoond onder de foto in de galerij.</span>
                </div>

                <div>
                  <label className="gallery-field-label" htmlFor="gallery-order">
                    Volgorde
                  </label>
                  <input
                    id="gallery-order"
                    type="number"
                    className="form-control"
                    value={form.sort_order}
                    onChange={(e) => setForm({ ...form, sort_order: e.target.value })}
                    min={1}
                  />
                  <span className="gallery-field-hint">Lager nummer = eerder in de galerij.</span>
                </div>

                <div className="gallery-upload-actions">
                  <button type="submit" className="gallery-upload-submit" disabled={loading || !form.file}>
                    {loading ? (
                      <><i className="fas fa-spinner fa-spin" aria-hidden="true" /> Bezig met uploaden...</>
                    ) : (
                      <><i className="fas fa-plus-circle" aria-hidden="true" /> Foto toevoegen aan galerij</>
                    )}
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </form>

      {items.length > 0 && (
        <h6 className="gallery-section-title">
          <i className="fas fa-th" aria-hidden="true" />
          Huidige foto&apos;s ({items.length})
        </h6>
      )}

      <div className="row g-3" id="gallery-items-list">
        {items.map((item) => (
          <div
            className="col-md-6 col-lg-4"
            key={item.id}
            ref={(el) => {
              if (el) cardRefs.current.set(item.id, el);
              else cardRefs.current.delete(item.id);
            }}
          >
            <div className={`gallery-admin-card h-100${highlightId === item.id ? ' is-highlighted' : ''}`}>
              {editingId === item.id ? (
                <form onSubmit={handleUpdate} className="no-loading p-3">
                  <img src={item.image_url} alt={item.caption} className="gallery-admin-card-img rounded mb-3" />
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
                  <label className="gallery-field-label">Bijschrift</label>
                  <input
                    className="form-control form-control-sm mb-2"
                    value={editForm.caption}
                    onChange={(e) => setEditForm({ ...editForm, caption: e.target.value })}
                  />
                  <label className="gallery-field-label">Volgorde</label>
                  <input
                    type="number"
                    className="form-control form-control-sm mb-3"
                    value={editForm.sort_order}
                    onChange={(e) => setEditForm({ ...editForm, sort_order: e.target.value })}
                    min={1}
                  />
                  <div className="d-flex gap-2">
                    <button type="submit" className="btn btn-sm gallery-upload-submit flex-grow-1" disabled={loading}>Opslaan</button>
                    <button type="button" className="btn btn-sm btn-outline-secondary" onClick={() => setEditingId(null)}>Annuleer</button>
                  </div>
                </form>
              ) : (
                <>
                  <img src={item.image_url} alt={item.caption} className="gallery-admin-card-img" />
                  <div className="gallery-admin-card-body">
                    {highlightId === item.id && highlightLabel && (
                      <span className="gallery-admin-card-new">{highlightLabel}</span>
                    )}
                    <span className="gallery-admin-card-order">Volgorde {item.sort_order}</span>
                    <p className="gallery-admin-card-caption">{item.caption || 'Geen bijschrift'}</p>
                    <div className="d-flex gap-2">
                      <button type="button" className="btn btn-sm btn-outline-secondary flex-grow-1" onClick={() => startEdit(item)}>
                        <i className="fas fa-pen me-1" />Bewerken
                      </button>
                      <button type="button" className="btn btn-sm btn-outline-danger" onClick={() => handleDelete(item.id)}>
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

      {items.length === 0 && (
        <div className="modern-card p-4 text-center text-muted">
          Nog geen foto&apos;s. Upload hierboven je eerste galerijfoto.
        </div>
      )}
    </>
  );
}
