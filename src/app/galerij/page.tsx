import SiteLayout from '@/components/SiteLayout';
import GalleryGrid from '@/components/GalleryGrid';
import { getGalleryItems } from '@/lib/gallery';

export default async function GalerijPage() {
  const items = await getGalleryItems();

  return (
    <SiteLayout currentPage="gallery">
      <div className="container py-4">
        <div className="styled-header text-center py-5 mb-5">
          <div className="header-icon mb-3"><i className="fas fa-images" /></div>
          <h1 className="styled-title mb-3">Galerij</h1>
          <p className="styled-subtitle mb-4">Laat je inspireren door recente herenkapsels</p>
          <div className="header-ornament">
            <div className="ornament-line" /><div className="ornament-diamond" /><div className="ornament-line" />
          </div>
        </div>
        <GalleryGrid items={items} />
      </div>
    </SiteLayout>
  );
}
