import Link from 'next/link';
import { t } from '@/lib/i18n';
import type { Profile } from '@/types/database';

const navLinks = [
  { href: '/', key: 'nav_home' as const, page: 'home' },
  { href: '/galerij', key: 'nav_gallery' as const, page: 'gallery' },
  { href: '/services', key: 'nav_services' as const, page: 'services' },
  { href: '/reservation', key: 'nav_reservation' as const, page: 'reservation' },
  { href: '/contact', key: 'nav_contact' as const, page: 'contact' },
];

export default function Header({
  currentPage,
  profile,
}: {
  currentPage?: string;
  profile: Profile | null;
}) {
  return (
    <nav className="navbar navbar-expand-lg">
      <div className="container">
        <Link className="navbar-brand" href="/">
          <div className="logo-container">
            <img src="/images/omid.jpeg" alt="KapperOmid Logo" className="logo-img" />
          </div>
          <span className="brand-text">KapperOmid</span>
        </Link>
        <button
          className="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarNav"
          aria-controls="navbarNav"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <i className="fas fa-bars" />
        </button>
        <div className="collapse navbar-collapse" id="navbarNav">
          <ul className="navbar-nav ms-auto">
            {navLinks.map((link) => (
              <li className="nav-item" key={link.href}>
                <Link
                  className={`nav-link ${currentPage === link.page ? 'active' : ''}`}
                  href={link.href}
                >
                  {t(link.key)}
                </Link>
              </li>
            ))}

            {profile ? (
              <li className="nav-item nav-account-wrap">
                <div className="nav-account-actions">
                  {profile.role === 'admin' && (
                    <Link className="nav-account-btn nav-admin-btn" href="/admin/dashboard">
                      <i className="fas fa-shield-alt" aria-hidden="true" />
                      <span>Admin</span>
                    </Link>
                  )}
                  <div className="dropdown nav-user-dropdown">
                    <button
                      className="nav-account-btn nav-user-btn dropdown-toggle"
                      type="button"
                      id="userDropdown"
                      data-bs-toggle="dropdown"
                      aria-expanded="false"
                      aria-label="Accountmenu"
                    >
                      <i className="fas fa-user" aria-hidden="true" />
                      <span className="nav-user-name">{profile.first_name}</span>
                      <i className="fas fa-chevron-down nav-user-caret" aria-hidden="true" />
                    </button>
                    <ul className="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                      <li>
                        <Link className="dropdown-item" href="/profile">
                          <i className="fas fa-user-edit me-2" aria-hidden="true" />
                          Profiel
                        </Link>
                      </li>
                      {profile.role !== 'admin' && (
                        <>
                          <li>
                            <Link className="dropdown-item" href="/my-reservations">
                              <i className="fas fa-calendar-alt me-2" aria-hidden="true" />
                              Mijn Afspraken
                            </Link>
                          </li>
                          <li>
                            <Link className="dropdown-item" href="/my-coupons">
                              <i className="fas fa-ticket-alt me-2" aria-hidden="true" />
                              Mijn Coupons
                            </Link>
                          </li>
                        </>
                      )}
                      <li><hr className="dropdown-divider" /></li>
                      <li>
                        <Link className="dropdown-item" href="/logout">
                          <i className="fas fa-sign-out-alt me-2" aria-hidden="true" />
                          Uitloggen
                        </Link>
                      </li>
                    </ul>
                  </div>
                </div>
              </li>
            ) : (
              <li className="nav-item">
                <Link className="nav-link" href="/auth">
                  <i className="fas fa-sign-in-alt me-1" />
                  Inloggen
                </Link>
              </li>
            )}
          </ul>
        </div>
      </div>
    </nav>
  );
}
