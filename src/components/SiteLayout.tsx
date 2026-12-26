import Header from '@/components/Header';
import Footer from '@/components/Footer';
import PageScripts from '@/components/PageScripts';
import { getSessionUser } from '@/lib/auth';
import { getSiteSettings } from '@/lib/site-settings';

export default async function SiteLayout({
  children,
  currentPage,
}: {
  children: React.ReactNode;
  currentPage?: string;
}) {
  const [session, siteSettings] = await Promise.all([
    getSessionUser(),
    getSiteSettings(),
  ]);

  return (
    <>
      <Header currentPage={currentPage} profile={session?.profile ?? null} />
      <main className="page-transition is-visible">
        {children}
        <Footer settings={siteSettings} />
        <PageScripts />
      </main>
    </>
  );
}
