import { redirect } from 'next/navigation';
import { requireAdmin } from '@/lib/auth';
import ShopDisplayBoard from '@/components/admin/ShopDisplayBoard';

export default async function AdminDisplayPage() {
  const session = await requireAdmin();
  if (!session) redirect('/auth');

  return <ShopDisplayBoard />;
}
