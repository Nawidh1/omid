<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: auth.php');
    exit();
}

$error_message = '';
$success_message = '';

// Get user's loyalty data
try {
    $user_id = $_SESSION['user_id'];
    
    // Get user loyalty coupons
    $loyalty_coupons = getUserLoyaltyCoupons($user_id);
    
    // Get user visit count and progress
    $visit_count = getUserVisitCount($user_id);
    $loyalty_progress = getUserLoyaltyProgress($user_id);
    
    // Get user visit history
    $visit_history = getUserVisitHistory($user_id);
    
} catch (PDOException $e) {
    error_log("My coupons error: " . $e->getMessage());
    $error_message = 'Er is een fout opgetreden bij het ophalen van uw coupongegevens.';
    $loyalty_coupons = [];
    $visit_count = 0;
    $loyalty_progress = [
        'total_visits' => 0,
        'next_milestone' => 5,
        'visits_needed' => 5,
        'progress_percentage' => 0,
        'current_cycle' => 0,
        'is_milestone_reached' => false
    ];
    $visit_history = [];
}

$page_title = 'Mijn Coupons';
$current_page = 'my-coupons';
include 'includes/header.php';
?>

<style>
/* Enhanced Gold & Black Merge Theme for My Coupons */
body {
    background: linear-gradient(135deg, #000000 0%, #1a1a1a 20%, #2a2a2a 40%, #4a4a2a 60%, #6a6a2a 80%, #ffd700 100%);
    min-height: 100vh;
}

.container {
    position: relative;
    z-index: 2;
}

/* Enhanced Styled Header */
.styled-header {
    background: linear-gradient(135deg, #000000 0%, #1a1a1a 25%, #2a2a2a 50%, #4a4a2a 75%, #ffd700 100%);
    border: 3px solid #ffd700;
    border-radius: 25px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 15px 40px rgba(255, 215, 0, 0.3);
}

.styled-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: radial-gradient(circle at 50% 30%, rgba(255, 215, 0, 0.15) 0%, transparent 60%);
    pointer-events: none;
}

.header-icon i {
    color: #ffd700;
    text-shadow: 0 0 20px rgba(255, 215, 0, 0.6);
    animation: pulse 2s ease-in-out infinite;
}

.styled-title {
    color: #ffd700;
    text-shadow: 0 0 20px rgba(255, 215, 0, 0.5);
    position: relative;
    z-index: 2;
}

.styled-subtitle {
    color: #ffffff;
    position: relative;
    z-index: 2;
    text-shadow: 0 0 10px rgba(255, 255, 255, 0.3);
}

.ornament-diamond {
    background: #ffd700;
    box-shadow: 0 0 15px rgba(255, 215, 0, 0.6);
    animation: sparkle 2s ease-in-out infinite;
}

/* Enhanced Loyalty Progress */
.loyalty-progress-container {
    background: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 30%, #4a4a2a 60%, #6a6a2a 80%, #ffd700 100%);
    border: 2px solid #ffd700;
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(255, 215, 0, 0.2);
    overflow: hidden;
}

.loyalty-header {
    background: linear-gradient(135deg, #000000 0%, #1a1a1a 40%, #2a2a2a 70%, #4a4a2a 90%, #ffd700 100%);
    border-bottom: 2px solid #ffd700;
    position: relative;
    overflow: hidden;
}

.loyalty-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(90deg, #ffd700, #ffed4e, #ffd700);
    background-size: 200% 100%;
    animation: shimmer 3s ease-in-out infinite;
    opacity: 0.1;
}

.loyalty-title {
    color: #ffd700;
    text-shadow: 0 0 15px rgba(255, 215, 0, 0.5);
}

.loyalty-subtitle {
    color: #ffffff;
    text-shadow: 0 0 10px rgba(255, 255, 255, 0.3);
}

/* Enhanced Circular Progress */
.circular-progress-container {
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
}

.circular-progress {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    background: conic-gradient(#ffd700 0deg, #ffd700 var(--progress-angle, 0deg), #333 var(--progress-angle, 0deg), #333 360deg);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    box-shadow: 0 0 30px rgba(255, 215, 0, 0.4);
}

.progress-circle {
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, #1a1a1a, #2a2a2a);
    border-radius: 50%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    border: 2px solid #ffd700;
}

.progress-icon i {
    color: #ffd700;
    font-size: 1.5rem;
    text-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
}

.progress-number {
    color: #ffd700;
    font-size: 1.5rem;
    font-weight: 700;
    text-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
}

.progress-label {
    color: #ffffff;
    font-size: 0.8rem;
    text-shadow: 0 0 8px rgba(255, 255, 255, 0.3);
}

/* Enhanced Milestone Tracker */
.milestone-tracker {
    display: flex;
    justify-content: space-between;
    margin-top: 2rem;
}

.milestone {
    text-align: center;
    position: relative;
}

.milestone-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #333;
    border: 2px solid #666;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 0.5rem;
    transition: all 0.3s ease;
}

.milestone.completed .milestone-icon {
    background: linear-gradient(135deg, #ffd700, #ffed4e);
    border-color: #ffd700;
    color: #000;
    box-shadow: 0 0 15px rgba(255, 215, 0, 0.5);
}

.milestone-label {
    color: #ffffff;
    font-size: 0.8rem;
    text-shadow: 0 0 8px rgba(255, 255, 255, 0.3);
}

/* Enhanced Stats */
.loyalty-stats {
    background: linear-gradient(135deg, #1a1a1a, #2a2a2a);
    border: 2px solid #ffd700;
    border-radius: 15px;
    padding: 1.5rem;
    box-shadow: 0 8px 25px rgba(255, 215, 0, 0.2);
}

.coupon-reward, .stat-item, .next-reward {
    background: linear-gradient(135deg, #2a2a2a, #1a1a1a);
    border: 1px solid #ffd700;
    border-radius: 12px;
    padding: 1rem;
    margin-bottom: 1rem;
    transition: all 0.3s ease;
}

.coupon-reward:hover, .stat-item:hover, .next-reward:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(255, 215, 0, 0.3);
    border-color: #ffed4e;
}

.reward-icon, .stat-icon, .next-reward-icon {
    background: linear-gradient(135deg, #ffd700, #ffed4e);
    color: #000;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 0.5rem;
}

.reward-number, .stat-number {
    color: #ffd700;
    font-size: 1.5rem;
    font-weight: 700;
    text-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
}

.reward-label, .stat-label, .next-reward-desc {
    color: #ffffff;
    font-size: 0.9rem;
    text-shadow: 0 0 8px rgba(255, 255, 255, 0.3);
}

.next-reward-title {
    color: #ffd700;
    font-weight: 600;
    margin-bottom: 0.25rem;
}

/* Enhanced Status Message */
.loyalty-status-message {
    background: linear-gradient(135deg, #1a1a1a, #2a2a2a);
    border: 2px solid #ffd700;
    border-radius: 15px;
    padding: 1.5rem;
    margin-top: 2rem;
    text-align: center;
    box-shadow: 0 4px 15px rgba(255, 215, 0, 0.2);
}

.status-info, .status-success {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    color: #ffd700;
    font-weight: 600;
    background: transparent;
    border: none;
    padding: 0;
}

.status-success {
    color: #28a745;
}

/* Enhanced Coupon Cards */
.coupon-card-enhanced {
    background: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 40%, #4a4a2a 70%, #6a6a2a 90%, #ffd700 100%);
    border: 2px solid #ffd700;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(255, 215, 0, 0.2);
    transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    position: relative;
    overflow: hidden;
}

.coupon-card-enhanced::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, #ffd700, #ffed4e, #ffd700);
    background-size: 200% 100%;
    animation: shimmer 3s ease-in-out infinite;
}

.coupon-card-enhanced:hover {
    transform: translateY(-5px) scale(1.02);
    box-shadow: 0 15px 40px rgba(255, 215, 0, 0.4);
    border-color: #ffed4e;
}

.coupon-code {
    background: linear-gradient(135deg, #ffd700, #ffed4e);
    color: #000000 !important;
    border-radius: 8px;
    padding: 0.5rem 1rem;
    font-weight: 700;
    text-align: center;
    border: 2px solid #ffd700;
    box-shadow: 0 4px 15px rgba(255, 215, 0, 0.3);
}

/* Enhanced Buttons */
.btn-coupon-enhanced {
    background: linear-gradient(135deg, #ffd700 0%, #ffed4e 50%, #ffd700 100%);
    color: #000000;
    border: 2px solid #ffd700;
    border-radius: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    box-shadow: 0 6px 20px rgba(255, 215, 0, 0.4);
    transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    position: relative;
    overflow: hidden;
}

.btn-coupon-enhanced::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.5s;
}

.btn-coupon-enhanced:hover::before {
    left: 100%;
}

.btn-coupon-enhanced:hover {
    background: linear-gradient(135deg, #ffed4e 0%, #ffd700 50%, #ffed4e 100%);
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(255, 215, 0, 0.6);
    color: #000000;
}

/* Enhanced Alerts */
.alert-enhanced {
    border: 2px solid;
    border-radius: 12px;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
}

.alert-danger.alert-enhanced {
    background: linear-gradient(135deg, #dc3545, #c82333);
    border-color: #dc3545;
    color: #ffffff;
}

.alert-success.alert-enhanced {
    background: linear-gradient(135deg, #28a745, #20c997);
    border-color: #28a745;
    color: #ffffff;
}

/* Responsive Enhancements */
@media (max-width: 768px) {
    .styled-header {
        padding: 2rem 1.5rem;
    }
    
    .milestone-tracker {
        flex-wrap: wrap;
        gap: 1rem;
    }
    
    .milestone {
        flex: 1;
        min-width: 60px;
    }
    
    .btn-coupon-enhanced {
        width: 100%;
        margin-top: 1rem;
    }
}
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Styled Header -->
            <div class="styled-header text-center py-5 mb-5">
                <div class="header-icon mb-3 text-center">
                    <i class="fas fa-crown"></i>
                </div>
                <h1 class="styled-title mb-3 text-center">Mijn Coupons</h1>
                <p class="styled-subtitle mb-4 text-center">Bekijk uw verdiende couponcodes en loyaliteitsvoortgang</p>
                <div class="header-ornament text-center">
                    <div class="ornament-line"></div>
                    <div class="ornament-diamond"></div>
                    <div class="ornament-line"></div>
                </div>
            </div>

            <?php if ($error_message): ?>
                <div class="alert alert-danger alert-dismissible fade show alert-enhanced" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?php echo htmlspecialchars($error_message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($success_message): ?>
                <div class="alert alert-success alert-dismissible fade show alert-enhanced" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <?php echo htmlspecialchars($success_message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Modern Loyalty Progress Section -->
            <div class="loyalty-progress-container mb-4">
                <!-- Header with animated background -->
                <div class="loyalty-header">
                    <div class="loyalty-header-bg"></div>
                    <div class="loyalty-header-content">
                        <div class="loyalty-title">
                            <i class="fas fa-crown"></i>
                            <span>Loyaliteitsprogramma</span>
                        </div>
                        <div class="loyalty-subtitle">Verdien gratis knipbeurten door trouw te blijven</div>
                    </div>
                </div>

                <!-- Main progress area -->
                <div class="loyalty-main-content">
                    <div class="row g-4">
                        <!-- Progress visualization -->
                        <div class="col-lg-8">
                            <div class="progress-visualization">
                                <div class="progress-title">
                                    <h4>Gratis Knipbeurt Voortgang</h4>
                                    <div class="progress-percentage">
                                        <span class="current"><?php echo $loyalty_progress['current_cycle']; ?></span>
                                        <span class="separator">/</span>
                                        <span class="total">5</span>
                                    </div>
                                </div>
                                
                                <!-- Circular progress -->
                                <div class="circular-progress-container">
                                    <div class="circular-progress" data-progress="<?php echo $loyalty_progress['progress_percentage']; ?>">
                                        <div class="progress-circle">
                                            <div class="progress-fill"></div>
                                            <div class="progress-center">
                                                <div class="progress-icon">
                                                    <i class="fas fa-cut"></i>
                                                </div>
                                                <div class="progress-text">
                                                    <span class="progress-number"><?php echo $loyalty_progress['current_cycle']; ?></span>
                                                    <span class="progress-label">bezoeken</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Visit milestones -->
                                <div class="milestone-tracker">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <div class="milestone <?php echo $i <= $loyalty_progress['current_cycle'] ? 'completed' : ''; ?>">
                                            <div class="milestone-icon">
                                                <?php if ($i <= $loyalty_progress['current_cycle']): ?>
                                                    <i class="fas fa-check"></i>
                                                <?php else: ?>
                                                    <span><?php echo $i; ?></span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="milestone-label">Bezoek <?php echo $i; ?></div>
                                        </div>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Stats and rewards -->
                        <div class="col-lg-4">
                            <div class="loyalty-stats">
                                <!-- Active coupons display -->
                                <div class="coupon-reward">
                                    <div class="reward-icon">
                                        <i class="fas fa-ticket-alt"></i>
                                    </div>
                                    <div class="reward-content">
                                        <div class="reward-number"><?php echo count($loyalty_coupons); ?></div>
                                        <div class="reward-label">Actieve Coupons</div>
                                    </div>
                                </div>

                                <!-- Stats grid -->
                                <div class="stats-grid">
                                    <div class="stat-item">
                                        <div class="stat-icon">
                                            <i class="fas fa-calendar-check"></i>
                                        </div>
                                        <div class="stat-content">
                                            <div class="stat-number"><?php echo $visit_count; ?></div>
                                            <div class="stat-label">Totaal Bezoeken</div>
                                        </div>
                                    </div>
                                    
                                    <div class="stat-item">
                                        <div class="stat-icon">
                                            <i class="fas fa-clock"></i>
                                        </div>
                                        <div class="stat-content">
                                            <div class="stat-number"><?php echo $loyalty_progress['visits_needed']; ?></div>
                                            <div class="stat-label">Nog Nodig</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Next reward preview -->
                                <div class="next-reward">
                                    <div class="next-reward-icon">
                                        <i class="fas fa-gift"></i>
                                    </div>
                                    <div class="next-reward-content">
                                        <div class="next-reward-title">Volgende Beloning</div>
                                        <div class="next-reward-desc">Gratis Knipbeurt</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Status message -->
                    <div class="loyalty-status-message">
                        <?php if ($loyalty_progress['visits_needed'] > 0): ?>
                            <div class="status-info">
                                <i class="fas fa-info-circle"></i>
                                <span><strong><?php echo $loyalty_progress['visits_needed']; ?> bezoek<?php echo $loyalty_progress['visits_needed'] > 1 ? 'en' : ''; ?></strong> tot uw volgende gratis knipbeurt!</span>
                            </div>
                        <?php else: ?>
                            <div class="status-success">
                                <i class="fas fa-gift"></i>
                                <span><strong>Gefeliciteerd!</strong> U heeft een gratis knipbeurt verdiend!</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- My Coupons Section -->
            <div class="card shadow-lg border-0 mb-4 coupon-card-enhanced">
                <div class="card-header bg-gradient text-white" style="background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%); border-bottom: 2px solid #ffd700;">
                    <h5 class="mb-0" style="color: #ffd700;">
                        <i class="fas fa-ticket-alt me-2" style="color: #ffd700;"></i>
                        Mijn Couponcodes
                    </h5>
                </div>
                <div class="card-body p-4" style="background: linear-gradient(135deg, #2a2a2a 0%, #1a1a1a 100%); color: #ffffff; text-shadow: 0 0 8px rgba(255, 255, 255, 0.3);">
                    <?php if (!empty($loyalty_coupons)): ?>
                        <div class="row">
                            <?php foreach ($loyalty_coupons as $coupon): ?>
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="coupon-card h-100">
                                    <div class="card border-0 shadow-sm h-100 coupon-card-enhanced">
                                        <div class="card-body text-center" style="color: #ffffff; text-shadow: 0 0 8px rgba(255, 255, 255, 0.3);">
                                            <div class="coupon-code mb-3">
                                                <code class="fs-4 fw-bold"><?php echo htmlspecialchars($coupon['code']); ?></code>
                                                <button class="btn btn-sm ms-2" 
                                                        onclick="copyToClipboard('<?php echo htmlspecialchars($coupon['code']); ?>')"
                                                        title="Kopieer code"
                                                        style="background: #ffd700; color: #000; border: 1px solid #ffd700;">
                                                    <i class="fas fa-copy"></i>
                                                </button>
                                            </div>
                                            
                                            <div class="coupon-discount mb-3">
                                                <span class="badge fs-5 px-3 py-2" style="background: linear-gradient(135deg, #ffd700, #ffed4e); color: #000; border: 1px solid #ffd700;">
                                                    <i class="fas fa-gift me-2"></i>
                                                    Gratis Knipbeurt
                                                </span>
                                            </div>
                                            
                                            <div class="coupon-details mb-3">
                                                <p class="mb-1" style="color: #ffffff; text-shadow: 0 0 8px rgba(255, 255, 255, 0.3);">
                                                    <i class="fas fa-cut me-1" style="color: #ffd700;"></i>
                                                    Geldig voor: Knipbeurt
                                                </p>
                                                <p class="mb-1" style="color: #ffffff; text-shadow: 0 0 8px rgba(255, 255, 255, 0.3);">
                                                    <i class="fas fa-calendar-check me-1" style="color: #ffd700;"></i>
                                                    Verkregen na <?php echo $coupon['visits_required']; ?> bezoeken
                                                </p>
                                                <?php if ($coupon['expires_at']): ?>
                                                <p class="mb-1" style="color: #ffffff; text-shadow: 0 0 8px rgba(255, 255, 255, 0.3);">
                                                    <i class="fas fa-clock me-1" style="color: #ffd700;"></i>
                                                    Geldig tot: <?php echo date('d-m-Y', strtotime($coupon['expires_at'])); ?>
                                                </p>
                                                <?php endif; ?>
                                            </div>
                                            
                                            <div class="coupon-status">
                                                <?php if ($coupon['redeemed_at']): ?>
                                                    <span class="badge fs-6" style="background: #666; color: white;">Gebruikt</span>
                                                <?php elseif ($coupon['expires_at'] && strtotime($coupon['expires_at']) < time()): ?>
                                                    <span class="badge fs-6" style="background: #dc3545; color: white;">Verlopen</span>
                                                <?php else: ?>
                                                    <span class="badge fs-6" style="background: linear-gradient(135deg, #ffd700, #ffed4e); color: #000;">Actief</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fas fa-ticket-alt fa-4x mb-3" style="color: #ffd700;"></i>
                            <h5 style="color: #ffd700;">Nog geen couponcodes</h5>
                            <p style="color: #ffd700; opacity: 0.8;">
                                Maak <?php echo 5 - ($visit_count % 5); ?> meer afspraken om uw eerste coupon te verdienen!
                            </p>
                            <a href="reservation.php" class="btn" style="background: linear-gradient(135deg, #ffd700, #ffed4e); color: #000; border: 2px solid #ffd700;">
                                <i class="fas fa-calendar-plus me-2"></i>
                                Maak een Afspraak
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- How it Works Section -->
            <div class="card shadow-lg border-0 mb-4" style="background: linear-gradient(135deg, #2a2a2a 0%, #1a1a1a 100%); border: 2px solid #ffd700;">
                <div class="card-header bg-gradient text-white" style="background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%); border-bottom: 2px solid #ffd700;">
                    <h5 class="mb-0" style="color: #ffd700;">
                        <i class="fas fa-question-circle me-2" style="color: #ffd700;"></i>
                        Hoe werkt het loyaliteitsysteem?
                    </h5>
                </div>
                <div class="card-body p-4" style="background: linear-gradient(135deg, #2a2a2a 0%, #1a1a1a 100%); color: #ffffff; text-shadow: 0 0 8px rgba(255, 255, 255, 0.3);">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="text-center">
                                <div class="step-icon mb-3">
                                    <i class="fas fa-calendar-check fa-3x" style="color: #ffd700;"></i>
                                </div>
                                <h6 class="fw-bold" style="color: #ffd700;">1. Maak Afspraken</h6>
                                <p style="color: #ffd700; opacity: 0.8;">Elke afspraak telt als 1 bezoek</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="text-center">
                                <div class="step-icon mb-3">
                                    <i class="fas fa-chart-line fa-3x" style="color: #ffd700;"></i>
                                </div>
                                <h6 class="fw-bold" style="color: #ffd700;">2. Verzamel Bezoeken</h6>
                                <p style="color: #ffd700; opacity: 0.8;">Na 5 bezoeken krijgt u een coupon</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="text-center">
                                <div class="step-icon mb-3">
                                    <i class="fas fa-gift fa-3x" style="color: #ffd700;"></i>
                                </div>
                                <h6 class="fw-bold" style="color: #ffd700;">3. Krijg Gratis Knipbeurt</h6>
                                <p style="color: #ffd700; opacity: 0.8;">Na 5 bezoeken krijgt u 1 gratis knipbeurt</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Visit History Section -->
            <?php if (!empty($visit_history)): ?>
            <div class="card shadow-lg border-0" style="background: linear-gradient(135deg, #2a2a2a 0%, #1a1a1a 100%); border: 2px solid #ffd700;">
                <div class="card-header bg-gradient text-white" style="background: linear-gradient(135deg, #000000 0%, #1a1a1a 100%); border-bottom: 2px solid #ffd700;">
                    <h5 class="mb-0" style="color: #ffd700;">
                        <i class="fas fa-history me-2" style="color: #ffd700;"></i>
                        Bezoekgeschiedenis
                    </h5>
                </div>
                <div class="card-body p-4" style="background: linear-gradient(135deg, #2a2a2a 0%, #1a1a1a 100%); color: #ffffff; text-shadow: 0 0 8px rgba(255, 255, 255, 0.3);">
                    <div class="table-responsive">
                        <table class="table table-hover" style="border: 2px solid #ffd700; border-radius: 10px; overflow: hidden;">
                            <thead style="background: linear-gradient(135deg, #333 0%, #2a2a2a 100%);">
                                <tr>
                                    <th style="color: #ffd700; border: none; padding: 1rem;">Datum</th>
                                    <th style="color: #ffd700; border: none; padding: 1rem;">Dienst</th>
                                    <th style="color: #ffd700; border: none; padding: 1rem;">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_slice($visit_history, 0, 10) as $visit): ?>
                                <tr style="border-bottom: 1px solid rgba(255, 215, 0, 0.3); background: rgba(255, 255, 255, 0.05);">
                                    <td style="color: #000000 !important; border: none; padding: 1rem; background: rgba(255, 255, 255, 0.9); font-weight: 600;">
                                        <i class="fas fa-calendar me-2" style="color: #ffd700;"></i>
                                        <?php echo date('d-m-Y', strtotime($visit['visit_date'])); ?>
                                    </td>
                                    <td style="color: #000000 !important; border: none; padding: 1rem; background: rgba(255, 255, 255, 0.9); font-weight: 600;">
                                        <i class="fas fa-cut me-2" style="color: #ffd700;"></i>
                                        <?php echo htmlspecialchars($visit['service_name'] ?? 'N/A'); ?>
                                    </td>
                                    <td style="border: none; padding: 1rem; background: rgba(255, 255, 255, 0.9);">
                                        <?php if ($visit['reservation_status']): ?>
                                            <span class="badge" style="background: <?php echo $visit['reservation_status'] === 'confirmed' ? 'linear-gradient(135deg, #ffd700, #ffed4e); color: #000;' : ($visit['reservation_status'] === 'cancelled' ? '#dc3545; color: white;' : '#ffc107; color: #000;'); ?>">
                                                <?php echo ucfirst($visit['reservation_status']); ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="badge" style="background: linear-gradient(135deg, #ffd700, #ffed4e); color: #000;">Voltooid</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
/* Modern Loyalty Progress Design - Black & Gold Theme */
.loyalty-progress-container {
    background: linear-gradient(135deg, #1a1a1a 0%, #000000 100%);
    border-radius: 30px;
    overflow: hidden;
    box-shadow: 0 20px 40px rgba(0,0,0,0.3);
    position: relative;
    border: 2px solid #ffd700;
}

.loyalty-header {
    position: relative;
    padding: 2rem;
    color: #ffffff;
    text-shadow: 0 0 8px rgba(255, 255, 255, 0.3);
    overflow: hidden;
}

.loyalty-header-bg {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(45deg, rgba(255,215,0,0.1) 0%, rgba(255,215,0,0.05) 100%);
    animation: shimmer 3s ease-in-out infinite;
}

@keyframes shimmer {
    0%, 100% { transform: translateX(-100%); }
    50% { transform: translateX(100%); }
}

.loyalty-header-content {
    position: relative;
    z-index: 2;
}

.loyalty-title {
    display: flex;
    align-items: center;
    gap: 1rem;
    font-size: 1.8rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.loyalty-title i {
    color: #ffd700;
    font-size: 2rem;
    animation: pulse 2s ease-in-out infinite;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}

.loyalty-subtitle {
    font-size: 1.1rem;
    opacity: 0.9;
    font-weight: 300;
}

.loyalty-main-content {
    background: linear-gradient(135deg, #2a2a2a 0%, #1a1a1a 100%);
    padding: 2rem;
    color: #ffffff;
    text-shadow: 0 0 8px rgba(255, 255, 255, 0.3);
}

.progress-visualization {
    text-align: center;
}

.progress-title {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
}

.progress-title h4 {
    color: #ffd700;
    font-weight: 600;
    margin: 0;
}

.progress-percentage {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 1.5rem;
    font-weight: 700;
}

.progress-percentage .current {
    color: #ffd700;
}

.progress-percentage .separator {
    color: #ffd700;
}

.progress-percentage .total {
    color: #ffd700;
}

/* Circular Progress */
.circular-progress-container {
    margin: 2rem 0;
    display: flex;
    justify-content: center;
}

.circular-progress {
    position: relative;
    width: 200px;
    height: 200px;
    opacity: 0;
    transform: scale(0.8);
    transition: all 0.5s ease;
}

.progress-circle {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    background: conic-gradient(#ffd700 0deg, #ffd700 var(--progress-angle, 0deg), #333 var(--progress-angle, 0deg));
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    transition: all 0.5s ease;
    box-shadow: 0 0 30px rgba(255, 215, 0, 0.3);
}

.progress-circle::before {
    content: '';
    position: absolute;
    width: 160px;
    height: 160px;
    background: linear-gradient(135deg, #2a2a2a 0%, #1a1a1a 100%);
    border-radius: 50%;
    box-shadow: inset 0 0 20px rgba(0,0,0,0.5);
    border: 2px solid #ffd700;
}

.progress-center {
    position: relative;
    z-index: 2;
    text-align: center;
}

.progress-icon {
    font-size: 2rem;
    color: #ffd700;
    margin-bottom: 0.5rem;
    text-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
}

.progress-text {
    display: flex;
    flex-direction: column;
    align-items: center;
}

.progress-number {
    font-size: 2rem;
    font-weight: 700;
    color: #ffd700;
    line-height: 1;
    text-shadow: 0 0 10px rgba(255, 215, 0, 0.3);
}

.progress-label {
    font-size: 0.9rem;
    color: #ffd700;
    margin-top: 0.25rem;
    opacity: 0.8;
}

/* Milestone Tracker */
.milestone-tracker {
    display: flex;
    justify-content: space-between;
    margin-top: 2rem;
    padding: 0 1rem;
}

.milestone {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.5rem;
    flex: 1;
    opacity: 0;
    transform: translateY(20px);
    transition: all 0.3s ease;
}

.milestone-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #333;
    border: 2px solid #ffd700;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    color: #ffd700;
    transition: all 0.3s ease;
}

.milestone.completed .milestone-icon {
    background: linear-gradient(135deg, #ffd700, #ffed4e);
    color: #000;
    transform: scale(1.1);
    box-shadow: 0 4px 15px rgba(255, 215, 0, 0.5);
    border: 2px solid #ffd700;
}

.milestone-label {
    font-size: 0.8rem;
    color: #ffd700;
    text-align: center;
    font-weight: 500;
    opacity: 0.8;
}

/* Loyalty Stats */
.loyalty-stats {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.coupon-reward {
    background: linear-gradient(135deg, #ffd700, #ffed4e);
    border-radius: 25px;
    padding: 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    box-shadow: 0 8px 25px rgba(255, 215, 0, 0.3);
    transform: translateY(-5px);
}

.reward-icon {
    font-size: 2.5rem;
    color: #b8860b;
}

.reward-content {
    flex: 1;
}

.reward-number {
    font-size: 2rem;
    font-weight: 700;
    color: #b8860b;
    line-height: 1;
}

.reward-label {
    color: #b8860b;
    font-weight: 600;
    margin-top: 0.25rem;
}

.stats-grid {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.stat-item {
    background: linear-gradient(135deg, #333 0%, #2a2a2a 100%);
    border: 1px solid #ffd700;
    border-radius: 20px;
    padding: 1rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    transition: all 0.3s ease;
    opacity: 0;
    transform: translateX(-20px);
}

.stat-item:hover {
    background: linear-gradient(135deg, #444 0%, #333 100%);
    transform: translateX(5px);
    box-shadow: 0 4px 15px rgba(255, 215, 0, 0.2);
}

.stat-icon {
    width: 40px;
    height: 40px;
    border-radius: 18px;
    background: linear-gradient(135deg, #ffd700, #ffed4e);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #000;
    font-size: 1.2rem;
    box-shadow: 0 2px 8px rgba(255, 215, 0, 0.3);
}

.stat-content {
    flex: 1;
}

.stat-number {
    font-size: 1.5rem;
    font-weight: 700;
    color: #ffd700;
    line-height: 1;
    text-shadow: 0 0 8px rgba(255, 215, 0, 0.3);
}

.stat-label {
    color: #ffd700;
    font-size: 0.9rem;
    margin-top: 0.25rem;
    opacity: 0.8;
}

.next-reward {
    background: linear-gradient(135deg, #ffd700, #ffed4e);
    border-radius: 25px;
    padding: 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    color: #000;
    box-shadow: 0 8px 25px rgba(255, 215, 0, 0.4);
    border: 2px solid #ffd700;
}

.next-reward-icon {
    font-size: 2rem;
    color: #000;
}

.next-reward-content {
    flex: 1;
}

.next-reward-title {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 0.25rem;
    color: #000;
}

.next-reward-desc {
    font-size: 0.9rem;
    opacity: 0.8;
    color: #000;
}

/* Status Message Icons */
.status-info i, .status-success i {
    font-size: 1.2rem;
    color: #ffd700;
}

/* Responsive Design */
@media (max-width: 768px) {
    .loyalty-header {
        padding: 1.5rem;
    }
    
    .loyalty-title {
        font-size: 1.5rem;
    }
    
    .loyalty-main-content {
        padding: 1.5rem;
    }
    
    .progress-title {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .circular-progress {
        width: 150px;
        height: 150px;
    }
    
    .progress-circle::before {
        width: 120px;
        height: 120px;
    }
    
    .milestone-tracker {
        flex-wrap: wrap;
        gap: 1rem;
    }
    
    .milestone {
        flex: 0 0 calc(50% - 0.5rem);
    }
    
    .loyalty-stats {
        margin-top: 2rem;
    }
}

/* Black & Gold coupon card styles */
.coupon-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.coupon-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(255, 215, 0, 0.3) !important;
}

.coupon-code code {
    background: transparent;
    color: #000000 !important;
    padding: 8px 12px;
    border-radius: 15px;
    border: none;
    font-family: 'Courier New', monospace;
    font-weight: 700;
    text-shadow: none;
}

.step-icon {
    transition: transform 0.3s ease;
}

.step-icon:hover {
    transform: scale(1.1);
}

/* Styled Header Styles */
.styled-header {
    position: relative;
    background: linear-gradient(135deg, #1a1a1a 0%, #000000 100%);
    border-radius: 50px;
    border: 2px solid #ffd700;
    overflow: hidden;
    margin-bottom: 2rem;
}

.styled-header::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(45deg, rgba(255,215,0,0.1) 0%, rgba(255,215,0,0.05) 100%);
    animation: shimmer 3s ease-in-out infinite;
}

.header-icon {
    position: relative;
    z-index: 2;
    text-align: center;
}

.header-icon i {
    font-size: 3rem;
    color: #ffd700;
    text-shadow: 0 0 20px rgba(255, 215, 0, 0.5);
    animation: pulse 2s ease-in-out infinite;
}

.styled-title {
    position: relative;
    z-index: 2;
    font-size: 2.5rem;
    font-weight: 700;
    color: #ffd700;
    text-shadow: 0 0 15px rgba(255, 215, 0, 0.3);
    margin: 0;
    text-align: center;
}

.styled-subtitle {
    position: relative;
    z-index: 2;
    font-size: 1.2rem;
    color: #ffd700;
    opacity: 0.9;
    /* margin: 0; */
    text-align: center;
}

.header-ornament {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 1rem;
    margin-top: 1.5rem;
}

.ornament-line {
    width: 60px;
    height: 2px;
    background: linear-gradient(90deg, transparent, #ffd700, transparent);
    box-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
}

.ornament-diamond {
    width: 12px;
    height: 12px;
    background: #ffd700;
    transform: rotate(45deg);
    box-shadow: 0 0 15px rgba(255, 215, 0, 0.7);
    animation: diamondGlow 2s ease-in-out infinite;
}

@keyframes diamondGlow {
    0%, 100% { 
        box-shadow: 0 0 15px rgba(255, 215, 0, 0.7);
        transform: rotate(45deg) scale(1);
    }
    50% { 
        box-shadow: 0 0 25px rgba(255, 215, 0, 1);
        transform: rotate(45deg) scale(1.1);
    }
}

.progress-bar {
    transition: width 0.6s ease;
}

.loyalty-icon {
    transition: transform 0.3s ease;
}

.loyalty-icon:hover {
    transform: scale(1.05);
}

.card-header {
    border-radius: 25px 25px 0 0 !important;
}

.card-body {
    border-radius: 0 0 25px 25px !important;
}

.card {
    border-radius: 25px !important;
}

.btn {
    border-radius: 15px;
}

.badge {
    border-radius: 12px;
}
</style>

<script>
// Initialize circular progress animation
document.addEventListener('DOMContentLoaded', function() {
    const circularProgress = document.querySelector('.circular-progress');
    if (circularProgress) {
        const progress = circularProgress.dataset.progress;
        const progressAngle = (progress / 100) * 360;
        
        // Set CSS custom property for progress angle
        circularProgress.style.setProperty('--progress-angle', progressAngle + 'deg');
        
        // Animate the progress circle
        setTimeout(() => {
            circularProgress.style.opacity = '1';
            circularProgress.style.transform = 'scale(1)';
        }, 500);
    }
    
    // Animate milestone icons
    const milestones = document.querySelectorAll('.milestone');
    milestones.forEach((milestone, index) => {
        setTimeout(() => {
            milestone.style.opacity = '1';
            milestone.style.transform = 'translateY(0)';
        }, 800 + (index * 100));
    });
    
    // Animate stat items
    const statItems = document.querySelectorAll('.stat-item');
    statItems.forEach((item, index) => {
        setTimeout(() => {
            item.style.opacity = '1';
            item.style.transform = 'translateX(0)';
        }, 1200 + (index * 150));
    });
});

// Copy coupon code to clipboard
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        // Show success message
        const btn = event.target.closest('button');
        const originalIcon = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check text-success"></i>';
        btn.classList.add('btn-success');
        btn.classList.remove('btn-outline-primary');
        
        setTimeout(() => {
            btn.innerHTML = originalIcon;
            btn.classList.remove('btn-success');
            btn.classList.add('btn-outline-primary');
        }, 2000);
        
        // Show toast notification
        showToast('Couponcode gekopieerd naar klembord!', 'success');
    }).catch(function(err) {
        console.error('Could not copy text: ', err);
        showToast('Kon couponcode niet kopiëren', 'error');
    });
}

// Show toast notification
function showToast(message, type) {
    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white bg-${type === 'success' ? 'success' : 'danger'} border-0`;
    toast.setAttribute('role', 'alert');
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
                ${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;
    
    // Add to page
    let toastContainer = document.querySelector('.toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
        document.body.appendChild(toastContainer);
    }
    
    toastContainer.appendChild(toast);
    
    // Show toast
    const bsToast = new bootstrap.Toast(toast);
    bsToast.show();
    
    // Remove from DOM after hiding
    toast.addEventListener('hidden.bs.toast', () => {
        toast.remove();
    });
}
</script>

<?php include 'includes/footer.php'; ?>
