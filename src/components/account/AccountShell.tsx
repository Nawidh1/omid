import Link from 'next/link';
import type { ReactNode } from 'react';

const navItems = [
  { href: '/profile', icon: 'fa-user-edit', label: 'Profiel', key: 'profile' },
  { href: '/my-reservations', icon: 'fa-calendar-alt', label: 'Mijn Afspraken', key: 'reservations' },
  { href: '/my-coupons', icon: 'fa-ticket-alt', label: 'Mijn Coupons', key: 'coupons' },
] as const;

export type AccountNavKey = (typeof navItems)[number]['key'];

export default function AccountShell({
  active,
  title,
  description,
  icon,
  children,
}: {
  active: AccountNavKey;
  title: string;
  description: string;
  icon: string;
  children: ReactNode;
}) {
  return (
    <>
      <link rel="stylesheet" href="/css/account.css" />
      <div className="account-page">
        <div className="account-hero">
          <div className="container">
            <div className="account-hero-icon">
              <i className={`fas ${icon}`} aria-hidden="true" />
            </div>
            <h1 className="account-hero-title">{title}</h1>
            <p className="account-hero-description">{description}</p>
          </div>
        </div>

        <div className="container account-body">
          <div className="row g-4">
            <div className="col-lg-3">
              <nav className="account-nav" aria-label="Accountmenu">
                {navItems.map((item) => (
                  <Link
                    key={item.key}
                    href={item.href}
                    className={`account-nav-link${active === item.key ? ' is-active' : ''}`}
                  >
                    <i className={`fas ${item.icon}`} aria-hidden="true" />
                    <span>{item.label}</span>
                  </Link>
                ))}
              </nav>
            </div>
            <div className="col-lg-9">
              <div className="account-panel">{children}</div>
            </div>
          </div>
        </div>
      </div>
    </>
  );
}
