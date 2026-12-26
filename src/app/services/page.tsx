import Link from 'next/link';
import SiteLayout from '@/components/SiteLayout';
import { createClient } from '@/lib/supabase/server';
import { isSupabaseConfigured } from '@/lib/supabase/env';
import { t } from '@/lib/i18n';
import { serviceSlug } from '@/lib/utils';
import type { Service } from '@/types/database';

export default async function ServicesPage() {
  let serviceList: Service[] = [];
  if (isSupabaseConfigured()) {
    const supabase = await createClient();
    const { data: services } = await supabase
      .from('services')
      .select('*')
      .order('created_at', { ascending: false });
    serviceList = (services ?? []) as Service[];
  }

  return (
    <SiteLayout currentPage="services">
      <div className="services-page">
        <section className="hero-section">
          <div className="hero-content">
            <div className="hero-text">
              <div className="hero-badge">{t('srv_hero_badge')}</div>
              <h1 className="hero-title" dangerouslySetInnerHTML={{ __html: t('srv_hero_title') }} />
              <p className="hero-subtitle">{t('srv_hero_sub')}</p>
              <a href="#services" className="hero-cta">
                <span>{t('srv_hero_cta')}</span>
                <i className="fas fa-arrow-down" />
              </a>
            </div>
            <div className="hero-image">
              <img src="/images/diensten.jpeg" alt="Onze Barber Diensten" />
            </div>
          </div>
        </section>

        <section className="services-section" id="services">
          <div className="services-container">
            <div className="section-header">
              <h2 className="section-title" dangerouslySetInnerHTML={{ __html: t('srv_section_title') }} />
              <p className="section-subtitle">{t('srv_section_sub')}</p>
            </div>

            <div className="services-grid">
              {serviceList.length === 0 ? (
                <div className="no-services">
                  <i className="fas fa-cut fa-3x" />
                  <h3>Geen diensten beschikbaar</h3>
                  <p>Er zijn momenteel geen diensten beschikbaar. Neem contact met ons op voor meer informatie.</p>
                </div>
              ) : (
                serviceList.map((service) => (
                  <div className="service-card" key={service.id} id={serviceSlug(service.name)}>
                    <img
                      src={service.image_url || '/images/hero.JPG'}
                      alt={service.name}
                      className="service-image"
                    />
                    <div className="service-content">
                      <div className="service-header">
                        <div className="service-icon"><i className="fas fa-cut" /></div>
                        <h3 className="service-title">{service.name}</h3>
                      </div>
                      <p className="service-description">
                        {service.description || 'Professionele service van hoge kwaliteit.'}
                      </p>
                      <ul className="service-features">
                        <li>Professionele behandeling</li>
                        <li>Hoge kwaliteit producten</li>
                        <li>Ervaren stylist</li>
                      </ul>
                      <div className="service-footer">
                        <div className="service-price">€{Number(service.price).toFixed(2)}</div>
                        <Link
                          href={`/reservation?service=${encodeURIComponent(service.name)}`}
                          className="service-button"
                        >
                          {t('srv_book')}
                        </Link>
                      </div>
                    </div>
                  </div>
                ))
              )}
            </div>
          </div>
        </section>
      </div>
    </SiteLayout>
  );
}
