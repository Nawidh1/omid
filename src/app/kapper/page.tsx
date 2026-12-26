import SiteLayout from '@/components/SiteLayout';

export default function KapperPage() {
  return (
    <SiteLayout currentPage="about">
      <section className="about-section py-5">
        <div className="container">
          <div className="about-grid">
            <div className="about-text">
              <h2 className="section-title">Over Mij</h2>
              <div className="about-intro">
                <p className="about-description highlight-text">
                  Mijn naam is <strong>Omid</strong> en ik ben de trotse eigenaar van <span className="brand-name">KapperOmid</span>.
                  Al meer dan <span className="experience-highlight">15 jaar</span> help ik mannen om er op hun best uit te zien
                  met professionele kapsels.
                </p>
              </div>
              <div className="about-philosophy">
                <p className="about-description">
                  Bij <span className="brand-name">KapperOmid</span> geloof ik dat <em>elke klant uniek is</em>.
                  Daarom neem ik de tijd om naar jouw wensen te luisteren en een kapsel te creëren
                  dat perfect bij jouw stijl past.
                </p>
              </div>
            </div>
            <div className="about-features">
              <div className="feature-item">
                <div className="feature-icon"><i className="fas fa-cut" /></div>
                <div className="feature-content">
                  <h3>Heren Knippen</h3>
                  <p>Moderne fades en klassieke kapsels</p>
                </div>
              </div>
              <div className="feature-item">
                <div className="feature-icon"><i className="fas fa-user-tie" /></div>
                <div className="feature-content">
                  <h3>Baardtrim</h3>
                  <p>Professionele baardverzorging</p>
                </div>
              </div>
              <div className="feature-item">
                <div className="feature-icon"><i className="fas fa-magic" /></div>
                <div className="feature-content">
                  <h3>Styling & Advies</h3>
                  <p>Persoonlijk advies voor jouw stijl</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </SiteLayout>
  );
}
