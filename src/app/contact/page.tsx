import SiteLayout from '@/components/SiteLayout';
import ContactForm from '@/components/ContactForm';
import { getHoursRows } from '@/lib/hours';
import { getSiteSettings } from '@/lib/site-settings';

export default async function ContactPage() {
  const settings = await getSiteSettings();

  const hoursRows = getHoursRows(
    settings.hours_weekday,
    settings.hours_saturday,
    settings.hours_sunday
  );

  return (
    <SiteLayout currentPage="contact">
      <div className="contact-page">
      <div className="container py-4">
        <div className="styled-header text-center py-5 mb-5">
          <div className="header-icon mb-3"><i className="fas fa-envelope" /></div>
          <h1 className="styled-title mb-3">Contact</h1>
          <p className="styled-subtitle mb-4">Neem contact met ons op</p>
          <div className="header-ornament">
            <div className="ornament-line" /><div className="ornament-diamond" /><div className="ornament-line" />
          </div>
        </div>
      </div>

      <div className="container py-5">
        <div className="row justify-content-center g-4 contact-cards-row">
          <div className="col-lg-4">
            <aside className="modern-form-container contact-hours-panel">
              <div className="contact-hours-panel-top">
                <div className="contact-hours-icon" aria-hidden="true">
                  <i className="fas fa-clock" />
                </div>
                <h2 className="contact-hours-title">Openingstijden</h2>
                <p className="contact-hours-subtitle">Plan je bezoek op een moment dat jou uitkomt.</p>
              </div>
              <ul className="contact-hours-list">
                {hoursRows.map((row) => {
                  const isClosed = /gesloten/i.test(row.time);
                  return (
                    <li
                      key={row.day}
                      className={`contact-hours-row${isClosed ? ' contact-hours-row--closed' : ''}`}
                    >
                      <span className="contact-hours-day">{row.day}</span>
                      <span className="contact-hours-time">{row.time}</span>
                    </li>
                  );
                })}
              </ul>
            </aside>
          </div>
          <div className="col-lg-8">
            <div className="modern-form-container">
              <ContactForm />
            </div>
          </div>
        </div>
      </div>
      </div>
    </SiteLayout>
  );
}
