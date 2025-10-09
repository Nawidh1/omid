<?php
$page_title = 'Home';
$current_page = 'home';
require_once 'includes/header.php';
?>

<div class="hero-section">
    <div class="hero-content">
        <div class="container text-center">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="hero-logo mb-4 animate-scale-in">
                        <img src="images/omid.jpeg" alt="KapperOmid Logo" class="hero-logo-img">
                    </div>
                    <div class="hero-group animate-fade-in animate-delay-1">
                        <h2 class="slogan-text mb-3">Kapper Omid zit je altijd goed</h2>
                        <div class="hero-buttons d-flex justify-content-center animate-slide-left animate-delay-2">
                            <a href="reservation.php" class="btn btn-primary btn-sm px-3 py-1 mx-2">
                                <i class="fas fa-calendar-alt me-1"></i><?php echo t('hero_book'); ?>
                            </a>
                            <a href="services.php" class="btn btn-primary btn-sm px-3 py-1 mx-2">
                                <i class="fas fa-list me-1"></i><?php echo t('hero_services'); ?>
                            </a>
                            <a href="kapper.php" class="btn btn-primary btn-sm px-3 py-1 mx-2">
                                <i class="fas fa-user me-1"></i><?php echo t('hero_about'); ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="features-section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title"><?php echo t('why_choose'); ?></h2>
            <p class="section-subtitle mx-auto"><?php echo t('why_subtitle'); ?></p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-4 animate-on-scroll animate-stagger-1">
                <div class="feature-card text-center">
                    <div class="feature-icon">
                        <i class="fas fa-cut fa-3x"></i>
                    </div>
                    <h3><?php echo t('feat1_title'); ?></h3>
                    <p><?php echo t('feat1_desc'); ?></p>
                </div>
            </div>
            <div class="col-md-4 animate-on-scroll animate-stagger-2">
                <div class="feature-card text-center">
                    <div class="feature-icon">
                        <i class="fas fa-spa fa-3x"></i>
                    </div>
                    <h3><?php echo t('feat2_title'); ?></h3>
                    <p><?php echo t('feat2_desc'); ?></p>
                </div>
            </div>
            <div class="col-md-4 animate-on-scroll animate-stagger-3">
                <div class="feature-card text-center">
                    <div class="feature-icon">
                        <i class="fas fa-clock fa-3x"></i>
                    </div>
                    <h3><?php echo t('feat3_title'); ?></h3>
                    <p><?php echo t('feat3_desc'); ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Opening Hours Section -->
<style>
    .hours-section { background: linear-gradient(180deg,#f8fafc, #ffffff); }
    .hours-card { background:#ffffff; border:1px solid rgba(15,23,42,.06); box-shadow:0 12px 30px rgba(2,6,23,.06); }
    .hours-badge { display:inline-block;padding:6px 12px;border-radius:999px;background:rgba(255,215,0,.08);border:1px solid rgba(255,215,0,.25);font-weight:600;color:#b8860b; }
    .hours-title { margin:10px 0 4px; font-weight:700; letter-spacing:.2px; }
    .hours-row { display:flex; align-items:center; justify-content:space-between; padding:10px 0; border-bottom:1px dashed rgba(15,23,42,.08); }
    .hours-row:last-child { border-bottom:0; }
</style>

<div class="hours-section py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="hours-title display-6">Openingstijden</h2>
            <p class="text-muted mb-0">Plan je bezoek of maak direct een afspraak.</p>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                <div class="hours-card rounded-4 p-4">
                    <div class="hours-row"><span>Maandag – Vrijdag</span><strong>09:00 – 19:00</strong></div>
                    <div class="hours-row"><span>Zaterdag</span><strong>09:00 – 18:00</strong></div>
                    <div class="hours-row"><span>Zondag</span><strong>Gesloten</strong></div>
                    <div class="text-center mt-3">
                        <a href="reservation.php" class="btn btn-primary px-4 py-2"><i class="fas fa-calendar-plus me-2"></i>Afspraak maken</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</div>

<!-- Reviews Section -->
<div class="container py-5" id="reviews">
    <?php
    // Static demo reviews; replace with DB later
    $reviews = [
        ['name' => 'Ahmed', 'rating' => 5, 'text' => 'Strakke herenfade, heel precies gewerkt.'],
        ['name' => 'Jeroen', 'rating' => 5, 'text' => 'Top knipbeurt en baardtrim. Ziet er super uit.'],
        ['name' => 'Mark',  'rating' => 4, 'text' => 'Netjes en snel. Modern herenkapsel precies zoals gevraagd.'],
    ];
    $avg = 0; if ($reviews) { $avg = array_sum(array_column($reviews, 'rating'))/count($reviews); }
    ?>
    <div class="text-center mb-4">
        <h2 class="section-title mb-1"><?php echo t('reviews_title'); ?></h2>
        <div class="text-warning fw-bold">
            <?php echo number_format($avg, 1); ?> / 5
            <span class="ms-2">
                <?php for ($i=1; $i<=5; $i++) { echo $i <= round($avg) ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>'; } ?>
            </span>
        </div>
        <div class="text-muted small"><?php echo t('reviews_based_on'); ?> <?php echo count($reviews); ?> <?php echo t('reviews_reviews'); ?></div>
    </div>
    <div class="row g-3">
        <?php foreach ($reviews as $r): ?>
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <strong><?php echo htmlspecialchars($r['name']); ?></strong>
                        <span class="text-warning">
                            <?php for ($i=1; $i<=5; $i++) { echo $i <= (int)$r['rating'] ? '<i class="fas fa-star"></i>' : '<i class="far fa-star"></i>'; } ?>
                        </span>
                    </div>
                    <p class="mb-0 text-muted"><?php echo htmlspecialchars($r['text']); ?></p>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>