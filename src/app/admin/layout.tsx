import AdminBodyClass from '@/components/admin/AdminBodyClass';

export default function AdminRootLayout({ children }: { children: React.ReactNode }) {
  return (
    <>
      <style>{`
        body { padding-top: 0 !important; filter: none !important; }
      `}</style>
      <link rel="stylesheet" href="/css/admin.css" />
      <link rel="stylesheet" href="/css/mobile.css" />
      <AdminBodyClass />
      {children}
    </>
  );
}
