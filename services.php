<?php
$page_title = 'Onze Diensten';
$current_page = 'services';
require_once 'includes/header.php';
?>

<!-- Link to external CSS file -->
<link rel="stylesheet" href="css/services.css">

<!-- Services Page Container -->
<div class="services-page">
<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-content">
        <div class="hero-text">
            <div class="hero-badge">Premium Haarverzorging</div>
            <h1 class="hero-title">
                Ontdek Onze <strong>Luxe Diensten</strong>
            </h1>
            <p class="hero-subtitle">
                Van professioneel knippen tot revitaliserende behandelingen - wij zorgen voor uw perfecte look
            </p>
            <a href="#services" class="hero-cta">
                <span>Bekijk Onze Diensten</span>
                <i class="fas fa-arrow-down"></i>
            </a>
        </div>
        <div class="hero-image">
            <img src="images/diensten.jpeg" alt="Onze Diensten">
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="services-section" id="services">
    <div class="services-container">
        <div class="section-header">
            <div class="section-badge">Onze Diensten</div>
            <h2 class="section-title">
                Premium <strong>Haarverzorging</strong>
            </h2>
            <p class="section-subtitle">
                Elke service wordt uitgevoerd met de hoogste kwaliteit en aandacht voor detail door onze ervaren professionals.
            </p>
        </div>
        
        <div class="services-grid">
            <!-- Haircut Service -->
            <div class="service-card">
                <img src="images/haircut.jpg" alt="Professioneel Knippen" class="service-image">
                <div class="service-content">
                    <div class="service-header">
                        <div class="service-icon">
                            <i class="fas fa-cut"></i>
                        </div>
                        <h3 class="service-title">Professioneel Knippen</h3>
                    </div>
                    <p class="service-description">
                        Professionele knipbeurt aangepast aan uw stijl en gezichtsvorm.
                    </p>
                    <ul class="service-features">
                        <li>Gratis consultatie</li>
                        <li>Wassen en drogen</li>
                        <li>Styling tips</li>
                    </ul>
                    <div class="service-footer">
                        <div class="service-price">Vanaf €25</div>
                        <a href="reservation.php?service=haircut" class="service-button">
                            Afspraak Maken
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Coloring Service -->
            <div class="service-card">
                <img src="images/coloring.jpg" alt="Haarkleuring" class="service-image">
                <div class="service-content">
                    <div class="service-header">
                        <div class="service-icon">
                            <i class="fas fa-palette"></i>
                        </div>
                        <h3 class="service-title">Haarkleuring</h3>
                    </div>
                    <p class="service-description">
                        Van highlights tot volledige kleurverandering met premium producten.
                    </p>
                    <ul class="service-features">
                        <li>Kleur consultatie</li>
                        <li>Premium producten</li>
                        <li>Naverzorging</li>
                    </ul>
                    <div class="service-footer">
                        <div class="service-price">Vanaf €60</div>
                        <a href="reservation.php?service=coloring" class="service-button">
                            Afspraak Maken
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Styling Service -->
            <div class="service-card">
                <img src="images/styling.jpg" alt="Haarstyling" class="service-image">
                <div class="service-content">
                    <div class="service-header">
                        <div class="service-icon">
                            <i class="fas fa-magic"></i>
                        </div>
                        <h3 class="service-title">Haarstyling</h3>
                    </div>
                    <p class="service-description">
                        Speciale styling voor bruiloften, feesten en dagelijkse gelegenheden.
                    </p>
                    <ul class="service-features">
                        <li>Bruidsstyling</li>
                        <li>Feest styling</li>
                        <li>Dagelijkse styling</li>
                    </ul>
                    <div class="service-footer">
                        <div class="service-price">Vanaf €40</div>
                        <a href="reservation.php?service=styling" class="service-button">
                            Afspraak Maken
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Treatment Service -->
            <div class="service-card">
                <img src="images/treatment.jpg" alt="Haarbehandeling" class="service-image">
                <div class="service-content">
                    <div class="service-header">
                        <div class="service-icon">
                            <i class="fas fa-spa"></i>
                        </div>
                        <h3 class="service-title">Haarbehandeling</h3>
                    </div>
                    <p class="service-description">
                        Intensieve verzorgingsbehandelingen voor gezond en mooi haar.
                    </p>
                    <ul class="service-features">
                        <li>Keratine behandeling</li>
                        <li>Olie therapie</li>
                        <li>Hydratatie behandeling</li>
                    </ul>
                    <div class="service-footer">
                        <div class="service-price">Vanaf €45</div>
                        <a href="reservation.php?service=treatment" class="service-button">
                            Afspraak Maken
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section">
    <div class="features-container">
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-award"></i>
                </div>
                <h3 class="feature-title">Ervaren Professionals</h3>
                <p class="feature-description">
                    Onze stylisten hebben jarenlange ervaring en blijven op de hoogte van de nieuwste trends.
                </p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-leaf"></i>
                </div>
                <h3 class="feature-title">Premium Producten</h3>
                <p class="feature-description">
                    We gebruiken alleen de beste merken en producten om uw haar te verzorgen en te beschermen.
                </p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-heart"></i>
                </div>
                <h3 class="feature-title">Persoonlijke Aandacht</h3>
                <p class="feature-description">
                    Elke klant krijgt onze volledige aandacht en een behandeling op maat van hun behoeften.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="cta-container">
        <h2 class="cta-title">
            Klaar Voor Uw <strong>Nieuwe Look?</strong>
        </h2>
        <p class="cta-subtitle">
            Boek vandaag nog een afspraak en ervaar het verschil van professionele haarverzorging.
        </p>
        <a href="reservation.php" class="cta-button">
            <span>Boek Nu Een Afspraak</span>
            <i class="fas fa-calendar-alt"></i>
        </a>
    </div>
</section>
</div> <!-- End services-page container -->

<?php require_once 'includes/footer.php'; ?>