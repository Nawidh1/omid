<?php
$page_title = 'Onze Diensten';
$current_page = 'services';
require_once 'includes/header.php';
require_once 'includes/db.php';

// Get services from database
try {
    $stmt = $pdo->query("SELECT * FROM services ORDER BY created_at DESC");
    $services = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Services fetch error: " . $e->getMessage());
    $services = [];
}
?>

<!-- Link to external CSS file -->
<link rel="stylesheet" href="css/services.css">

<!-- Services Page Container -->
<div class="services-page">
<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-content">
        <div class="hero-text">
            <div class="hero-badge"><?php echo t('srv_hero_badge'); ?></div>
            <h1 class="hero-title"><?php echo t('srv_hero_title'); ?></h1>
            <p class="hero-subtitle"><?php echo t('srv_hero_sub'); ?></p>
            <a href="#services" class="hero-cta">
                <span><?php echo t('srv_hero_cta'); ?></span>
                <i class="fas fa-arrow-down"></i>
            </a>
        </div>
        <div class="hero-image">
            <img src="images/diensten.jpeg" alt="Onze Barber Diensten">
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="services-section" id="services">
    <div class="services-container">
        <div class="section-header">
            <h2 class="section-title"><?php echo t('srv_section_title'); ?></h2>
            <p class="section-subtitle"><?php echo t('srv_section_sub'); ?></p>
        </div>
        
        <div class="services-grid">
            <?php if (empty($services)): ?>
                <div class="no-services">
                    <i class="fas fa-cut fa-3x"></i>
                    <h3>Geen diensten beschikbaar</h3>
                    <p>Er zijn momenteel geen diensten beschikbaar. Neem contact met ons op voor meer informatie.</p>
                </div>
            <?php else: ?>
                <?php foreach ($services as $service): ?>
                    <div class="service-card">
                        <img src="<?php echo !empty($service['image_url']) ? htmlspecialchars($service['image_url']) : 'images/hero.JPG'; ?>" 
                             alt="<?php echo htmlspecialchars($service['name']); ?>" class="service-image">
                        <div class="service-content">
                            <div class="service-header">
                                <div class="service-icon">
                                    <i class="fas fa-cut"></i>
                                </div>
                                <h3 class="service-title"><?php echo htmlspecialchars($service['name']); ?></h3>
                            </div>
                            <p class="service-description"><?php echo htmlspecialchars($service['description'] ?? 'Professionele service van hoge kwaliteit.'); ?></p>
                            <ul class="service-features">
                                <li>Professionele behandeling</li>
                                <li>Hoge kwaliteit producten</li>
                                <li>Ervaren stylist</li>
                            </ul>
                            <div class="service-footer">
                                <div class="service-price">€<?php echo number_format($service['price'], 2); ?></div>
                                <a href="reservation.php?service=<?php echo urlencode($service['name']); ?>" class="service-button">
                                    <?php echo t('srv_book'); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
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

<!-- CTA Section removed as requested -->
</div> <!-- End services-page container -->

<?php require_once 'includes/footer.php'; ?>