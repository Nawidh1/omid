'use client';

import { useCallback, useEffect, useState } from 'react';
import { createPortal } from 'react-dom';
import type { GalleryItem } from '@/types/database';

export default function GalleryGrid({ items }: { items: GalleryItem[] }) {
  const [lightbox, setLightbox] = useState<{ src: string; alt: string } | null>(null);
  const [mounted, setMounted] = useState(false);

  const close = useCallback(() => setLightbox(null), []);

  useEffect(() => setMounted(true), []);

  useEffect(() => {
    if (!lightbox) {
      document.body.style.overflow = '';
      return;
    }
    document.body.style.overflow = 'hidden';
    const onKey = (e: KeyboardEvent) => { if (e.key === 'Escape') close(); };
    window.addEventListener('keydown', onKey);
    return () => {
      window.removeEventListener('keydown', onKey);
      document.body.style.overflow = '';
    };
  }, [lightbox, close]);

  const lightboxPortal = mounted && lightbox
    ? createPortal(
        <div
          className="gallery-lightbox open"
          role="dialog"
          aria-modal="true"
          aria-label={lightbox.alt}
          onClick={(e) => { if (e.target === e.currentTarget) close(); }}
        >
          <button type="button" className="gallery-lightbox-close" aria-label="Sluiten" onClick={close}>
            &times;
          </button>
          <img className="gallery-lightbox-image" src={lightbox.src} alt={lightbox.alt} />
        </div>,
        document.body
      )
    : null;

  if (items.length === 0) {
    return <p className="text-center text-muted py-5">Nog geen foto&apos;s in de galerij.</p>;
  }

  return (
    <>
      <style>{`
        .inspo-card { position: relative; overflow: hidden; border-radius: 14px; padding: 8px; background: linear-gradient(180deg, var(--bg-light), var(--bg-surface)); border: 1px solid rgba(15,23,42,.08); box-shadow: 0 10px 24px rgba(2,6,23,.06); cursor: zoom-in; }
        .inspo-img { width:100%; height:auto; display:block; border-radius: 10px; transition: transform .35s ease; pointer-events: none; }
        .inspo-overlay { position:absolute; inset:8px; display:flex; align-items:flex-end; justify-content:center; background: linear-gradient(180deg, transparent 35%, rgba(2,6,23,.75) 100%); opacity:0; padding:16px; border-radius: 10px; transition: opacity .3s ease; pointer-events: none; }
        .inspo-caption { color:#fff; font-weight:600; background: rgba(15,23,42,.45); padding:6px 12px; border-radius:999px; }
        .inspo-card:hover .inspo-img { transform: scale(1.02); }
        .inspo-card:hover .inspo-overlay { opacity:1; }
        .gallery-lightbox { position: fixed; inset: 0; background: rgba(0,0,0,.88); display: none; align-items: center; justify-content: center; z-index: 10050; padding: 24px; }
        .gallery-lightbox.open { display: flex; }
        .gallery-lightbox-image { display: block; width: auto; height: auto; max-width: min(92vw, 1200px); max-height: 86vh; object-fit: contain; border-radius: 10px; box-shadow: 0 16px 48px rgba(0,0,0,.45); position: relative; z-index: 1; }
        .gallery-lightbox-close { position: fixed; top: 20px; right: 20px; background: rgba(15,23,42,.7); color: #fff; border: none; border-radius: 999px; width: 42px; height: 42px; font-size: 24px; line-height: 1; cursor: pointer; z-index: 10051; }
        .gallery-lightbox-close:hover { background: rgba(15,23,42,.9); }
      `}</style>

      <div className="row g-3">
        {items.map((item) => (
          <div className="col-12 col-md-6 col-lg-6" key={item.id}>
            <div
              className="inspo-card"
              role="button"
              tabIndex={0}
              aria-label={`Open foto: ${item.caption}`}
              onClick={() => setLightbox({ src: item.image_url, alt: item.caption })}
              onKeyDown={(e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); setLightbox({ src: item.image_url, alt: item.caption }); } }}
            >
              <img src={item.image_url} className="inspo-img" alt={item.caption} />
              <div className="inspo-overlay"><div className="inspo-caption small">{item.caption}</div></div>
            </div>
          </div>
        ))}
      </div>

      {lightboxPortal}
    </>
  );
}
