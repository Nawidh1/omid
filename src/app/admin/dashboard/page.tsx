import { redirect } from 'next/navigation';
import { requireAdmin } from '@/lib/auth';
import AdminLayout from '@/components/admin/AdminLayout';
import { createServiceClient } from '@/lib/supabase/server';
import Link from 'next/link';
import { formatTimeFromDb } from '@/lib/utils';

function statusBadge(status: string) {
  const accent = ['pending', 'unread'].includes(status);
  const labels: Record<string, string> = {
    pending: 'Wachtend',
    confirmed: 'Bevestigd',
    cancelled: 'Geannuleerd',
    unread: 'Ongelezen',
    read: 'Gelezen',
    replied: 'Beantwoord',
  };
  return (
    <span className={`admin-badge${accent ? ' admin-badge--accent' : ''}`}>
      {labels[status] ?? status}
    </span>
  );
}

export default async function AdminDashboardPage() {
  const session = await requireAdmin();
  if (!session) redirect('/auth');

  const supabase = await createServiceClient();
  const today = new Date().toISOString().split('T')[0];

  const [
    { count: totalReservations },
    { count: pendingReservations },
    { count: todayReservations },
    { count: totalCustomers },
    { count: activeCoupons },
    { data: recentReservations },
    { data: recentMessages },
  ] = await Promise.all([
    supabase.from('reservations').select('*', { count: 'exact', head: true }),
    supabase.from('reservations').select('*', { count: 'exact', head: true }).eq('status', 'pending'),
    supabase.from('reservations').select('*', { count: 'exact', head: true }).eq('date', today),
    supabase.from('profiles').select('*', { count: 'exact', head: true }).eq('role', 'customer'),
    supabase.from('vouchers').select('*', { count: 'exact', head: true }).eq('is_active', true).is('redeemed_at', null),
    supabase.from('reservations').select('*').order('created_at', { ascending: false }).limit(8),
    supabase.from('contact_messages').select('*').order('created_at', { ascending: false }).limit(5),
  ]);

  const stats = [
    { key: 'total', value: totalReservations ?? 0, label: 'Totaal afspraken', icon: 'fa-calendar-check' },
    { key: 'pending', value: pendingReservations ?? 0, label: 'Wachtend', icon: 'fa-clock' },
    { key: 'today', value: todayReservations ?? 0, label: 'Vandaag', icon: 'fa-calendar-day' },
    { key: 'customers', value: totalCustomers ?? 0, label: 'Klanten', icon: 'fa-users' },
    { key: 'coupons', value: activeCoupons ?? 0, label: 'Actieve coupons', icon: 'fa-ticket-alt' },
  ];

  const quickActions = [
    { href: '/admin/display', icon: 'fa-tv', label: 'Zaal scherm' },
    { href: '/admin/reservations', icon: 'fa-plus-circle', label: 'Afspraken' },
    { href: '/admin/messages', icon: 'fa-envelope', label: 'Berichten' },
    { href: '/admin/gallery', icon: 'fa-images', label: 'Galerij' },
    { href: '/admin/settings', icon: 'fa-cog', label: 'Footer' },
    { href: '/admin/services', icon: 'fa-cut', label: 'Diensten' },
    { href: '/admin/coupons', icon: 'fa-ticket-alt', label: 'Coupons' },
  ];

  return (
    <AdminLayout profile={session.profile} activePath="/admin/dashboard">
      <div className="dashboard-hero">
        <div className="dashboard-hero-text">
          <span className="dashboard-eyebrow">KapperOmid Admin</span>
          <h1 className="dashboard-title">Welkom, {session.profile.first_name}</h1>
          <p className="dashboard-subtitle">
            Overzicht van je salon — afspraken, klanten en berichten op één plek.
          </p>
        </div>
        <div className="dashboard-quick-actions">
          {quickActions.map((action) => (
            <Link key={action.href} href={action.href} className="dashboard-quick-btn">
              <i className={`fas ${action.icon}`} aria-hidden="true" />
              <span>{action.label}</span>
            </Link>
          ))}
        </div>
      </div>

      <div className="dashboard-stats">
        {stats.map((stat) => (
          <article key={stat.key} className="dashboard-stat">
            <div className="dashboard-stat-icon">
              <i className={`fas ${stat.icon}`} aria-hidden="true" />
            </div>
            <div className="dashboard-stat-body">
              <span className="dashboard-stat-value">{stat.value}</span>
              <span className="dashboard-stat-label">{stat.label}</span>
            </div>
          </article>
        ))}
      </div>

      <div className="row g-4 dashboard-panels">
        <div className="col-lg-8">
          <div className="dashboard-panel">
            <div className="dashboard-panel-header">
              <div className="dashboard-panel-title">
                <span className="dashboard-panel-icon"><i className="fas fa-calendar-alt" /></span>
                <div>
                  <h2>Recente afspraken</h2>
                  <p>Laatste boekingen in het systeem</p>
                </div>
              </div>
              <Link href="/admin/reservations" className="dashboard-panel-link">
                Alles bekijken <i className="fas fa-arrow-right" />
              </Link>
            </div>
            <div className="dashboard-panel-body dashboard-panel-body--flush">
              {!recentReservations?.length ? (
                <div className="dashboard-empty">
                  <i className="fas fa-calendar-times" />
                  <p>Nog geen afspraken</p>
                </div>
              ) : (
                <div className="table-responsive">
                  <table className="table dashboard-table mb-0">
                    <thead>
                      <tr>
                        <th>Klant</th>
                        <th>Dienst</th>
                        <th>Datum</th>
                        <th>Status</th>
                      </tr>
                    </thead>
                    <tbody>
                      {recentReservations.map((r) => (
                        <tr key={r.id}>
                          <td>
                            <div className="dashboard-table-user">
                              <span className="dashboard-table-avatar">{r.name.charAt(0).toUpperCase()}</span>
                              <span>{r.name}</span>
                            </div>
                          </td>
                          <td>{r.service}</td>
                          <td className="text-nowrap">{r.date} · {formatTimeFromDb(r.time)}</td>
                          <td>{statusBadge(r.status)}</td>
                        </tr>
                      ))}
                    </tbody>
                  </table>
                </div>
              )}
            </div>
          </div>
        </div>

        <div className="col-lg-4">
          <div className="dashboard-panel dashboard-panel--messages">
            <div className="dashboard-panel-header">
              <div className="dashboard-panel-title">
                <span className="dashboard-panel-icon"><i className="fas fa-inbox" /></span>
                <div>
                  <h2>Berichten</h2>
                  <p>Contactformulier inbox</p>
                </div>
              </div>
              <Link href="/admin/messages" className="dashboard-panel-link">
                Inbox <i className="fas fa-arrow-right" />
              </Link>
            </div>
            <div className="dashboard-panel-body">
              {!recentMessages?.length ? (
                <div className="dashboard-empty dashboard-empty--compact">
                  <i className="fas fa-inbox" />
                  <p>Geen berichten</p>
                </div>
              ) : (
                <ul className="dashboard-message-list">
                  {recentMessages.map((m) => (
                    <li key={m.id} className="dashboard-message-item">
                      <span className="dashboard-message-avatar">{m.name.charAt(0).toUpperCase()}</span>
                      <div className="dashboard-message-content">
                        <div className="dashboard-message-top">
                          <strong>{m.name}</strong>
                          {statusBadge(m.status)}
                        </div>
                        <p>{m.subject}</p>
                      </div>
                    </li>
                  ))}
                </ul>
              )}
            </div>
          </div>
        </div>
      </div>
    </AdminLayout>
  );
}
