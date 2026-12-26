import Link from 'next/link';
import type { Profile } from '@/types/database';

const navItems = [
  { href: '/admin/dashboard', icon: 'fa-tachometer-alt', label: 'Dashboard' },
  { href: '/admin/display', icon: 'fa-tv', label: 'Zaal scherm' },
  { href: '/admin/reservations', icon: 'fa-calendar-alt', label: 'Afspraken' },
  { href: '/admin/customers', icon: 'fa-users', label: 'Klanten' },
  { href: '/admin/messages', icon: 'fa-envelope', label: 'Berichten' },
  { href: '/admin/services', icon: 'fa-cut', label: 'Diensten' },
  { href: '/admin/gallery', icon: 'fa-images', label: 'Galerij' },
  { href: '/admin/coupons', icon: 'fa-ticket-alt', label: 'Coupons' },
  { href: '/admin/settings', icon: 'fa-cog', label: 'Instellingen' },
];

export default function AdminLayout({
  children,
  profile,
  activePath,
}: {
  children: React.ReactNode;
  profile: Profile;
  activePath: string;
}) {
  return (
    <div className="admin-page">
      <div className="admin-sidebar">
        <div className="sidebar-header">
          <div className="logo-container">
            <img src="/images/omid.jpeg" alt="KapperOmid Logo" className="logo-img" />
          </div>
          <h4>KapperOmid Admin</h4>
          <p className="welcome-text">Welkom, {profile.first_name} {profile.last_name}</p>
        </div>
        <nav className="nav">
          {navItems.map((item) => (
            <div className="nav-item" key={item.href}>
              <Link href={item.href} className={`admin-nav-link${activePath === item.href ? ' active' : ''}`}>
                <i className={`fas ${item.icon}`} aria-hidden="true" />
                <span>{item.label}</span>
              </Link>
            </div>
          ))}
          <div className="nav-divider" />
        </nav>
      </div>

      <div className="admin-content">
        <div className="admin-topbar">
          <div className="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div className="header-links">
              <Link href="/" className="modern-header-btn btn-website">
                <i className="fas fa-external-link-alt" /> Website Bekijken
              </Link>
              <Link href="/logout" className="modern-header-btn btn-logout">
                <i className="fas fa-sign-out-alt" /> Uitloggen
              </Link>
            </div>
            <div className="header-date">
              <i className="fas fa-calendar" /> {new Date().toLocaleString('nl-NL')}
            </div>
          </div>
        </div>
        <div className="content-body">{children}</div>
      </div>
    </div>
  );
}
