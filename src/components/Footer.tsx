import Link from 'next/link';
import { t } from '@/lib/i18n';
import { getHoursRows } from '@/lib/hours';
import type { SiteSettings } from '@/types/database';

type SocialLink = { href: string; label: string; icon: string };

function socialLinks(settings: SiteSettings): SocialLink[] {
  const links: SocialLink[] = [];
  if (settings.social_snapchat?.trim()) {
    links.push({ href: settings.social_snapchat.trim(), label: 'Snapchat', icon: 'fab fa-snapchat-ghost' });
  }
  if (settings.social_instagram?.trim()) {
    links.push({ href: settings.social_instagram.trim(), label: 'Instagram', icon: 'fab fa-instagram' });
  }
  if (settings.social_tiktok?.trim()) {
    links.push({ href: settings.social_tiktok.trim(), label: 'TikTok', icon: 'fab fa-tiktok' });
  }
  return links;
}

export default function Footer({ settings }: { settings: SiteSettings }) {
  const year = new Date().getFullYear();
  const socials = socialLinks(settings);
  const serviceLinks = [
    { label: settings.footer_service_1_label, href: settings.footer_service_1_href },
    { label: settings.footer_service_2_label, href: settings.footer_service_2_href },
    { label: settings.footer_service_3_label, href: settings.footer_service_3_href },
    { label: settings.footer_service_4_label, href: settings.footer_service_4_href },
  ].filter((l) => l.label?.trim());

  const hoursRows = getHoursRows(
    settings.hours_weekday,
    settings.hours_saturday,
    settings.hours_sunday
  );

  return (
    <footer className="footer">
      <div className="container">
        <div className="row g-4">
          <div className="col-lg-4 col-md-6">
            <div className="footer-info">
              <h3><i className="fas fa-cut me-2" />{settings.brand_name}</h3>
              <p className="mt-3">{settings.tagline}</p>
              {socials.length > 0 && (
                <div className="social-links mt-4">
                  {socials.map((s) => (
                    <a key={s.label} href={s.href} className="social-link" aria-label={s.label} target="_blank" rel="noopener noreferrer">
                      <i className={s.icon} />
                    </a>
                  ))}
                </div>
              )}
            </div>
          </div>
          <div className="col-lg-2 col-md-6">
            <div className="footer-links">
              <h4>{t('foot_quick')}</h4>
              <ul>
                <li><Link href="/">Home</Link></li>
                <li><Link href="/services">{t('nav_services')}</Link></li>
                <li><Link href="/reservation">{t('nav_reservation')}</Link></li>
                <li><Link href="/contact">{t('nav_contact')}</Link></li>
              </ul>
            </div>
          </div>
          <div className="col-lg-2 col-md-6">
            <div className="footer-links">
              <h4>{t('foot_services')}</h4>
              <ul>
                {serviceLinks.map((link) => (
                  <li key={link.href}>
                    <Link href={link.href}>{link.label}</Link>
                  </li>
                ))}
              </ul>
            </div>
          </div>
          <div className="col-lg-4 col-md-6">
            <div className="footer-contact footer-hours">
              <h4>{t('foot_hours')}</h4>
              <ul className="footer-hours-list">
                {hoursRows.map((row) => {
                  const isClosed = /gesloten/i.test(row.time);
                  return (
                    <li
                      key={row.day}
                      className={`footer-hours-row${isClosed ? ' footer-hours-row--closed' : ''}`}
                    >
                      <span className="footer-hours-day">{row.day}</span>
                      <span className="footer-hours-time">{row.time}</span>
                    </li>
                  );
                })}
              </ul>
            </div>
          </div>
        </div>
      </div>
      <div className="footer-bottom mt-5">
        <div className="container">
          <div className="row">
            <div className="col-12 text-center">
              <p className="mb-0" suppressHydrationWarning>
                &copy; {year} {settings.brand_name}. {settings.copyright_text}
              </p>
            </div>
          </div>
        </div>
      </div>
    </footer>
  );
}
