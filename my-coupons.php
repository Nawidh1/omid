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

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Page Header -->
            <div class="text-center mb-5">
                <h1 class="display-4 mb-3">
                    <i class="fas fa-ticket-alt text-primary me-3"></i>
                    Mijn Coupons
                </h1>
                <p class="lead text-muted">Bekijk uw verdiende couponcodes en loyaliteitsvoortgang</p>
            </div>

            <?php if ($error_message): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?php echo htmlspecialchars($error_message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($success_message): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <?php echo htmlspecialchars($success_message); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Loyalty Progress Section -->
            <div class="card shadow-lg border-0 mb-4">
                <div class="card-header bg-gradient text-white" style="background: linear-gradient(135deg, #007bff, #0056b3);">
                    <h5 class="mb-0">
                        <i class="fas fa-star me-2"></i>
                        Loyaliteitsvoortgang
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h6 class="text-muted mb-3">Gratis Knipbeurt Voortgang</h6>
                            
                            <div class="progress mb-3" style="height: 30px; border-radius: 15px; box-shadow: inset 0 2px 4px rgba(0,0,0,0.1);">
                                <div class="progress-bar bg-warning progress-bar-striped progress-bar-animated" 
                                     role="progressbar" 
                                     style="width: <?php echo $loyalty_progress['progress_percentage']; ?>%; border-radius: 15px; font-weight: bold; font-size: 14px;"
                                     aria-valuenow="<?php echo $loyalty_progress['progress_percentage']; ?>" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100">
                                    <?php echo $loyalty_progress['current_cycle']; ?>/5 bezoeken
                                </div>
                            </div>
                            
                            <div class="row text-center">
                                <div class="col-4">
                                    <h4 class="text-primary mb-1"><?php echo $visit_count; ?></h4>
                                    <small class="text-muted">Totaal Bezoeken</small>
                                </div>
                                <div class="col-4">
                                    <h4 class="text-warning mb-1"><?php echo $loyalty_progress['visits_needed']; ?></h4>
                                    <small class="text-muted">Nog Nodig</small>
                                </div>
                                <div class="col-4">
                                    <h4 class="text-success mb-1"><?php echo count($loyalty_coupons); ?></h4>
                                    <small class="text-muted">Coupons Verdiend</small>
                                </div>
                            </div>
                            
                            <?php if ($loyalty_progress['visits_needed'] > 0): ?>
                                <div class="alert alert-info mt-3 mb-0">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong><?php echo $loyalty_progress['visits_needed']; ?> bezoek<?php echo $loyalty_progress['visits_needed'] > 1 ? 'en' : ''; ?></strong> 
                                    tot uw volgende gratis knipbeurt!
                                </div>
                            <?php else: ?>
                                <div class="alert alert-success mt-3 mb-0">
                                    <i class="fas fa-gift me-2"></i>
                                    <strong>Gefeliciteerd!</strong> U heeft een gratis knipbeurt verdiend!
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="loyalty-icon">
                                <i class="fas fa-trophy fa-5x text-warning mb-3"></i>
                                <h3 class="text-primary"><?php echo count($loyalty_coupons); ?></h3>
                                <p class="text-muted mb-0">Actieve Coupons</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- My Coupons Section -->
            <div class="card shadow-lg border-0 mb-4">
                <div class="card-header bg-gradient text-white" style="background: linear-gradient(135deg, #28a745, #1e7e34);">
                    <h5 class="mb-0">
                        <i class="fas fa-ticket-alt me-2"></i>
                        Mijn Couponcodes
                    </h5>
                </div>
                <div class="card-body p-4">
                    <?php if (!empty($loyalty_coupons)): ?>
                        <div class="row">
                            <?php foreach ($loyalty_coupons as $coupon): ?>
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="coupon-card h-100">
                                    <div class="card border-0 shadow-sm h-100">
                                        <div class="card-body text-center">
                                            <div class="coupon-code mb-3">
                                                <code class="fs-4 fw-bold text-primary"><?php echo htmlspecialchars($coupon['code']); ?></code>
                                                <button class="btn btn-sm btn-outline-primary ms-2" 
                                                        onclick="copyToClipboard('<?php echo htmlspecialchars($coupon['code']); ?>')"
                                                        title="Kopieer code">
                                                    <i class="fas fa-copy"></i>
                                                </button>
                                            </div>
                                            
                                            <div class="coupon-discount mb-3">
                                                <span class="badge bg-success fs-5 px-3 py-2">
                                                    <i class="fas fa-gift me-2"></i>
                                                    Gratis Knipbeurt
                                                </span>
                                            </div>
                                            
                                            <div class="coupon-details mb-3">
                                                <p class="text-muted mb-1">
                                                    <i class="fas fa-cut me-1"></i>
                                                    Geldig voor: Knipbeurt
                                                </p>
                                                <p class="text-muted mb-1">
                                                    <i class="fas fa-calendar-check me-1"></i>
                                                    Verkregen na <?php echo $coupon['visits_required']; ?> bezoeken
                                                </p>
                                                <?php if ($coupon['expires_at']): ?>
                                                <p class="text-muted mb-1">
                                                    <i class="fas fa-clock me-1"></i>
                                                    Geldig tot: <?php echo date('d-m-Y', strtotime($coupon['expires_at'])); ?>
                                                </p>
                                                <?php endif; ?>
                                            </div>
                                            
                                            <div class="coupon-status">
                                                <?php if ($coupon['redeemed_at']): ?>
                                                    <span class="badge bg-secondary fs-6">Gebruikt</span>
                                                <?php elseif ($coupon['expires_at'] && strtotime($coupon['expires_at']) < time()): ?>
                                                    <span class="badge bg-danger fs-6">Verlopen</span>
                                                <?php else: ?>
                                                    <span class="badge bg-success fs-6">Actief</span>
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
                            <i class="fas fa-ticket-alt fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted">Nog geen couponcodes</h5>
                            <p class="text-muted">
                                Maak <?php echo 5 - ($visit_count % 5); ?> meer afspraken om uw eerste coupon te verdienen!
                            </p>
                            <a href="reservation.php" class="btn btn-primary">
                                <i class="fas fa-calendar-plus me-2"></i>
                                Maak een Afspraak
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- How it Works Section -->
            <div class="card shadow-lg border-0 mb-4">
                <div class="card-header bg-gradient text-white" style="background: linear-gradient(135deg, #17a2b8, #138496);">
                    <h5 class="mb-0">
                        <i class="fas fa-question-circle me-2"></i>
                        Hoe werkt het loyaliteitsysteem?
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="text-center">
                                <div class="step-icon mb-3">
                                    <i class="fas fa-calendar-check fa-3x text-primary"></i>
                                </div>
                                <h6 class="fw-bold">1. Maak Afspraken</h6>
                                <p class="text-muted">Elke afspraak telt als 1 bezoek</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="text-center">
                                <div class="step-icon mb-3">
                                    <i class="fas fa-chart-line fa-3x text-warning"></i>
                                </div>
                                <h6 class="fw-bold">2. Verzamel Bezoeken</h6>
                                <p class="text-muted">Na 5 bezoeken krijgt u een coupon</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="text-center">
                                <div class="step-icon mb-3">
                                    <i class="fas fa-gift fa-3x text-success"></i>
                                </div>
                                <h6 class="fw-bold">3. Krijg Gratis Knipbeurt</h6>
                                <p class="text-muted">Na 5 bezoeken krijgt u 1 gratis knipbeurt</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Visit History Section -->
            <?php if (!empty($visit_history)): ?>
            <div class="card shadow-lg border-0">
                <div class="card-header bg-gradient text-white" style="background: linear-gradient(135deg, #6c757d, #495057);">
                    <h5 class="mb-0">
                        <i class="fas fa-history me-2"></i>
                        Bezoekgeschiedenis
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Datum</th>
                                    <th>Dienst</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_slice($visit_history, 0, 10) as $visit): ?>
                                <tr>
                                    <td>
                                        <i class="fas fa-calendar text-primary me-2"></i>
                                        <?php echo date('d-m-Y', strtotime($visit['visit_date'])); ?>
                                    </td>
                                    <td>
                                        <i class="fas fa-cut text-secondary me-2"></i>
                                        <?php echo htmlspecialchars($visit['service_name'] ?? 'N/A'); ?>
                                    </td>
                                    <td>
                                        <?php if ($visit['reservation_status']): ?>
                                            <span class="badge bg-<?php echo $visit['reservation_status'] === 'confirmed' ? 'success' : ($visit['reservation_status'] === 'cancelled' ? 'danger' : 'warning'); ?>">
                                                <?php echo ucfirst($visit['reservation_status']); ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Voltooid</span>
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
.coupon-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.coupon-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.coupon-code code {
    background: rgba(0, 123, 255, 0.1);
    color: #007bff;
    padding: 8px 12px;
    border-radius: 8px;
    border: 2px solid rgba(0, 123, 255, 0.2);
    font-family: 'Courier New', monospace;
}

.step-icon {
    transition: transform 0.3s ease;
}

.step-icon:hover {
    transform: scale(1.1);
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
    border-radius: 15px 15px 0 0 !important;
}

.card {
    border-radius: 15px !important;
}

.btn {
    border-radius: 8px;
}

.badge {
    border-radius: 6px;
}
</style>

<script>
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
