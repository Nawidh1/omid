import Link from 'next/link';
import SiteLayout from '@/components/SiteLayout';
import { t } from '@/lib/i18n';

const reviews = [
  { name: 'Ahmed', rating: 5, text: 'Strakke herenfade, heel precies gewerkt.' },
  { name: 'Jeroen', rating: 5, text: 'Top knipbeurt en baardtrim. Ziet er super uit.' },
  { name: 'Mark', rating: 4, text: 'Netjes en snel. Modern herenkapsel precies zoals gevraagd.' },
];

export default function HomePage() {
  const avg = reviews.reduce((s, r) => s + r.rating, 0) / reviews.length;

  return (
    <SiteLayout currentPage="home">
      <div className="hero-section">
        <div className="hero-content">
          <div className="container text-center">
            <div className="row justify-content-center">
              <div className="col-lg-8">
                <div className="hero-logo mb-4 animate-scale-in">
                  <img src="/images/omid.jpeg" alt="KapperOmid Logo" className="hero-logo-img" />
                </div>
                <div className="hero-group animate-fade-in animate-delay-1">
                  <h2 className="slogan-text mb-3">Kapper Omid zit je altijd goed</h2>
                  <div className="hero-buttons d-flex flex-column flex-sm-row justify-content-center animate-slide-left animate-delay-2">
                    <Link href="/reservation" className="btn btn-primary hero-cta-btn">
                      <i className="fas fa-calendar-alt me-1" />{t('hero_book')}
                    </Link>
                    <Link href="/services" className="btn btn-primary hero-cta-btn">
                      <i className="fas fa-list me-1" />{t('hero_services')}
                    </Link>
                    <Link href="/kapper" className="btn btn-primary hero-cta-btn">
                      <i className="fas fa-user me-1" />{t('hero_about')}
                    </Link>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div className="features-section">
        <div className="container">
          <div className="text-center mb-5">
            <h2 className="section-title">{t('why_choose')}</h2>
            <p className="section-subtitle mx-auto">{t('why_subtitle')}</p>
          </div>
          <div className="row g-4 justify-content-center">
            <div className="col-md-4 animate-on-scroll animate-stagger-1">
              <div className="feature-card text-center">
                <div className="feature-icon"><i className="fas fa-cut fa-3x" /></div>
                <h3>{t('feat1_title')}</h3>
                <p>{t('feat1_desc')}</p>
              </div>
            </div>
            <div className="col-md-4 animate-on-scroll animate-stagger-2">
              <div className="feature-card text-center">
                <div className="feature-icon"><i className="fas fa-spa fa-3x" /></div>
                <h3>{t('feat2_title')}</h3>
                <p>{t('feat2_desc')}</p>
              </div>
            </div>
            <div className="col-md-4 animate-on-scroll animate-stagger-3">
              <div className="feature-card text-center">
                <div className="feature-icon"><i className="fas fa-clock fa-3x" /></div>
                <h3>{t('feat3_title')}</h3>
                <p>{t('feat3_desc')}</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <style>{`
        .hours-section { background: var(--bg-light); }
        .hours-card { background: var(--bg-surface); border:1px solid rgba(15,23,42,.06); box-shadow:0 12px 30px rgba(2,6,23,.06); }
        .hours-title { margin:10px 0 4px; font-weight:700; letter-spacing:.2px; }
        .hours-row { display:flex; align-items:center; justify-content:space-between; padding:10px 0; border-bottom:1px dashed rgba(15,23,42,.08); }
        .hours-row:last-child { border-bottom:0; }
      `}</style>

      <div className="hours-section py-5">
        <div className="container">
          <div className="text-center mb-4">
            <h2 className="hours-title display-6">Openingstijden</h2>
            <p className="text-muted mb-0">Plan je bezoek of maak direct een afspraak.</p>
          </div>
          <div className="row justify-content-center">
            <div className="col-md-10 col-lg-8">
              <div className="hours-card rounded-4 p-4">
                <div className="hours-row"><span>Maandag – Vrijdag</span><strong>09:00 – 19:00</strong></div>
                <div className="hours-row"><span>Zaterdag</span><strong>09:00 – 18:00</strong></div>
                <div className="hours-row"><span>Zondag</span><strong>Gesloten</strong></div>
                <div className="text-center mt-3">
                  <Link href="/reservation" className="btn btn-primary px-4 py-2">
                    <i className="fas fa-calendar-plus me-2" />Afspraak maken
                  </Link>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div className="container py-5" id="reviews">
        <div className="text-center mb-4">
          <h2 className="section-title mb-1">{t('reviews_title')}</h2>
          <div className="text-warning fw-bold">
            {avg.toFixed(1)} / 5
            <span className="ms-2">
              {Array.from({ length: 5 }, (_, i) => (
                <i key={i} className={i < Math.round(avg) ? 'fas fa-star' : 'far fa-star'} />
              ))}
            </span>
          </div>
          <div className="text-muted small">{t('reviews_based_on')} {reviews.length} {t('reviews_reviews')}</div>
        </div>
        <div className="row g-3">
          {reviews.map((r) => (
            <div className="col-md-6 col-lg-4" key={r.name}>
              <div className="card h-100 shadow-sm border-0">
                <div className="card-body">
                  <div className="d-flex align-items-center justify-content-between mb-2">
                    <strong>{r.name}</strong>
                    <span className="text-warning">
                      {Array.from({ length: 5 }, (_, i) => (
                        <i key={i} className={i < r.rating ? 'fas fa-star' : 'far fa-star'} />
                      ))}
                    </span>
                  </div>
                  <p className="mb-0 text-muted">{r.text}</p>
                </div>
              </div>
            </div>
          ))}
        </div>
      </div>
    </SiteLayout>
  );
}
