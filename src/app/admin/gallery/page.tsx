import { redirect } from 'next/navigation';
import { requireAdmin } from '@/lib/auth';
import AdminLayout from '@/components/admin/AdminLayout';
import AdminPageHeader from '@/components/admin/AdminPageHeader';
import AdminGalleryManager from '@/components/admin/AdminGalleryManager';
import { getGalleryItems } from '@/lib/gallery';

export default async function AdminGalleryPage() {
  const session = await requireAdmin();
  if (!session) redirect('/auth');

  const items = await getGalleryItems(false);

  return (
    <AdminLayout profile={session.profile} activePath="/admin/gallery">
      <AdminPageHeader
        icon="fa-images"
        title="Galerij"
        description="Beheer foto's op de publieke galerijpagina."
      />
      <AdminGalleryManager items={items} />
    </AdminLayout>
  );
}
