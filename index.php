<?php
$page_title = 'Home';
$current_page = 'home';
require_once 'includes/header.php';
?>

<div class="hero-section">
    <div class="hero-content">
        <div class="container text-center">
            <div class="row justify-content-center">
                <div class="col-lg-8 animate-fade-in">
                    <div class="hero-logo mb-4">
                        <img src="images/omid.jpeg" alt="Kapsalon Logo" class="hero-logo-img">
                    </div>
                    <h1>Uw Stijl, <br>Onze Passie</h1>
                    <p class="lead mx-auto" style="max-width: 600px;">Transformeer uw look met onze ervaren stylisten. Wij creëren de perfecte stijl die bij uw persoonlijkheid past en uw natuurlijke schoonheid versterkt.</p>
                    <div class="hero-buttons justify-content-center">
                        <a href="reservation.php" class="btn btn-primary btn-lg me-3">
                            <i class="fas fa-calendar-alt me-2"></i>Afspraak Maken
                        </a>
                        <a href="services.php" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-list me-2"></i>Onze Diensten
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="features-section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Waarom Kiezen voor Ons</h2>
            <p class="section-subtitle mx-auto">Ervaar het verschil met onze premium kapsalondiensten</p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-4 animate-fade-in" style="animation-delay: 0.2s;">
                <div class="feature-card text-center">
                    <div class="feature-icon">
                        <i class="fas fa-cut fa-3x"></i>
                    </div>
                    <h3>Ervaren Stylisten</h3>
                    <p>Ons team van professionele stylisten brengt jarenlange ervaring en creativiteit in elke knipbeurt. We blijven op de hoogte van de laatste trends en technieken.</p>
                </div>
            </div>
            <div class="col-md-4 animate-fade-in" style="animation-delay: 0.4s;">
                <div class="feature-card text-center">
                    <div class="feature-icon">
                        <i class="fas fa-spa fa-3x"></i>
                    </div>
                    <h3>Premium Producten</h3>
                    <p>We gebruiken alleen de hoogste kwaliteit haarverzorgingsproducten van vertrouwde merken, zodat uw haar gezond, levendig en mooi blijft.</p>
                </div>
            </div>
            <div class="col-md-4 animate-fade-in" style="animation-delay: 0.6s;">
                <div class="feature-card text-center">
                    <div class="feature-icon">
                        <i class="fas fa-clock fa-3x"></i>
                    </div>
                    <h3>Flexibele Openingstijden</h3>
                    <p>6 dagen per week open met handige afspraaktijden. Vroege ochtend- en avondafspraken beschikbaar om aan te sluiten bij uw drukke schema.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?> 