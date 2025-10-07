<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Check if user is admin
requireAdmin();

$page_title = 'Coupon Beheer';
$current_page = 'coupons';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'deactivate_coupon') {
        $coupon_id = $_POST['coupon_id'] ?? '';
        if ($coupon_id) {
            try {
                $stmt = $pdo->prepare("UPDATE loyalty_coupons SET is_active = 0 WHERE id = ?");
                $stmt->execute([$coupon_id]);
                $success_message = 'Coupon succesvol gedeactiveerd.';
            } catch (PDOException $e) {
                error_log("Error deactivating coupon: " . $e->getMessage());
                $error_message = 'Fout bij het deactiveren van de coupon.';
            }
        }
    } elseif ($action === 'generate_test_coupon') {
        $user_id = $_POST['user_id'] ?? '';
        $visits = $_POST['visits'] ?? 5;
        if ($user_id) {
            try {
                $coupon_code = generateLoyaltyCoupon($user_id, $visits);
                if ($coupon_code) {
                    $success_message = "Test coupon gegenereerd: $coupon_code";
                } else {
                    $error_message = 'Fout bij het genereren van de test coupon.';
                }
            } catch (Exception $e) {
                $error_message = 'Fout bij het genereren van de test coupon: ' . $e->getMessage();
            }
        }
    }
}

// Get all coupons with user information
try {
    $stmt = $pdo->prepare("
        SELECT v.*, u.first_name, u.last_name, u.email,
               v.discount_percentage as discount_value,
               v.issued_for_count as visits_required,
               CASE 
                   WHEN v.redeemed_at IS NOT NULL THEN 'used'
                   WHEN v.expires_at IS NOT NULL AND v.expires_at < NOW() THEN 'expired'
                   WHEN v.is_active = 0 THEN 'inactive'
                   ELSE 'active'
               END as status
        FROM vouchers v
        LEFT JOIN users u ON v.user_id = u.id
        ORDER BY v.issued_at DESC
    ");
    $stmt->execute();
    $coupons = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching coupons: " . $e->getMessage());
    $coupons = [];
}

// Get all users for test coupon generation
try {
    $stmt = $pdo->prepare("SELECT id, first_name, last_name, email FROM users WHERE role = 'customer' ORDER BY first_name, last_name");
    $stmt->execute();
    $users = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error fetching users: " . $e->getMessage());
    $users = [];
}

// Get statistics
try {
    $stats = [];
    
    // Total coupons issued
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM vouchers");
    $stmt->execute();
    $stats['total_coupons'] = $stmt->fetchColumn();
    
    // Active coupons
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM vouchers WHERE is_active = 1 AND (expires_at IS NULL OR expires_at > NOW()) AND redeemed_at IS NULL");
    $stmt->execute();
    $stats['active_coupons'] = $stmt->fetchColumn();
    
    // Used coupons
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM vouchers WHERE redeemed_at IS NOT NULL");
    $stmt->execute();
    $stats['used_coupons'] = $stmt->fetchColumn();
    
    // Total visits recorded (based on reservations)
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM reservations WHERE user_id IS NOT NULL");
    $stmt->execute();
    $stats['total_visits'] = $stmt->fetchColumn();
    
} catch (PDOException $e) {
    error_log("Error fetching statistics: " . $e->getMessage());
    $stats = ['total_coupons' => 0, 'active_coupons' => 0, 'used_coupons' => 0, 'total_visits' => 0];
}

include 'includes/admin_header.php';
?>

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div class="header-left">
            <h1 class="header-title">
                <i class="fas fa-ticket-alt"></i>
                Coupon Beheer
            </h1>
        </div>
        <div class="header-center">
            <div class="header-links">
                <a href="../index.php" class="modern-header-btn btn-website">
                    <i class="fas fa-external-link-alt"></i>
                    Website Bekijken
                </a>
                <a href="../logout.php" class="modern-header-btn btn-logout">
                    <i class="fas fa-sign-out-alt"></i>
                    Uitloggen
                </a>
            </div>
        </div>
        <div class="header-right">
            <div class="header-date">
                <i class="fas fa-calendar"></i>
                <?php echo date('d-m-Y H:i'); ?>
            </div>
        </div>
    </div>
</div>

<div class="content-body">
    <?php if (isset($error_message)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            <?php echo htmlspecialchars($error_message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($success_message)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <?php echo htmlspecialchars($success_message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Modern Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card primary animate-fade-in-up">
            <div class="stat-icon">
                <i class="fas fa-ticket-alt"></i>
            </div>
            <div class="stat-number"><?php echo $stats['total_coupons']; ?></div>
            <div class="stat-label">Totaal Coupons</div>
        </div>
        
        <div class="stat-card success animate-fade-in-up" style="animation-delay: 0.1s;">
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-number"><?php echo $stats['active_coupons']; ?></div>
            <div class="stat-label">Actieve Coupons</div>
        </div>
        
        <div class="stat-card warning animate-fade-in-up" style="animation-delay: 0.2s;">
            <div class="stat-icon">
                <i class="fas fa-history"></i>
            </div>
            <div class="stat-number"><?php echo $stats['used_coupons']; ?></div>
            <div class="stat-label">Gebruikte Coupons</div>
        </div>
        
        <div class="stat-card info animate-fade-in-up" style="animation-delay: 0.3s;">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-number"><?php echo $stats['total_visits']; ?></div>
            <div class="stat-label">Totaal Bezoeken</div>
        </div>
    </div>

    <!-- Recent Data Section -->
    <div class="row">
        <!-- Coupon Distribution Overview -->
        <div class="col-lg-8 mb-4">
            <div class="modern-card animate-slide-in-left">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5>Coupon Distributie</h5>
                        <div class="filter-buttons">
                            <button type="button" class="filter-btn active" onclick="filterCoupons('all')" data-filter="all">
                                <span class="filter-icon">📊</span>
                                <span class="filter-text">Alle</span>
                            </button>
                            <button type="button" class="filter-btn" onclick="filterCoupons('active')" data-filter="active">
                                <span class="filter-icon">✅</span>
                                <span class="filter-text">Actief</span>
                            </button>
                            <button type="button" class="filter-btn" onclick="filterCoupons('used')" data-filter="used">
                                <span class="filter-icon">🎯</span>
                                <span class="filter-text">Gebruikt</span>
                            </button>
                            <button type="button" class="filter-btn" onclick="filterCoupons('expired')" data-filter="expired">
                                <span class="filter-icon">⏰</span>
                                <span class="filter-text">Verlopen</span>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="text-white mb-3">Coupons per Klant</h6>
                    <?php
                    // Group coupons by customer
                    $customer_coupons = [];
                    foreach ($coupons as $coupon) {
                        if ($coupon['user_id']) {
                            $customer_key = $coupon['user_id'];
                            if (!isset($customer_coupons[$customer_key])) {
                                $customer_coupons[$customer_key] = [
                                    'name' => $coupon['first_name'] . ' ' . $coupon['last_name'],
                                    'email' => $coupon['email'],
                                    'total_coupons' => 0,
                                    'active_coupons' => 0,
                                    'used_coupons' => 0
                                ];
                            }
                            $customer_coupons[$customer_key]['total_coupons']++;
                            if ($coupon['status'] === 'active') {
                                $customer_coupons[$customer_key]['active_coupons']++;
                            } elseif ($coupon['status'] === 'used') {
                                $customer_coupons[$customer_key]['used_coupons']++;
                            }
                        }
                    }
                    ?>
                    <div class="table-responsive">
                         <table class="table table-sm">
                             <thead class="table-dark">
                                 <tr>
                                     <th class="text-white">Klant</th>
                                     <th class="text-white">Totaal</th>
                                     <th class="text-white">Actief</th>
                                     <th class="text-white">Gebruikt</th>
                                 </tr>
                             </thead>
                            <tbody>
                                <?php foreach ($customer_coupons as $customer): ?>
                                <tr>
                                    <td>
                                        <div>
                                            <strong class="text-white"><?php echo htmlspecialchars($customer['name']); ?></strong>
                                            <br><small class="text-light"><?php echo htmlspecialchars($customer['email']); ?></small>
                                        </div>
                                    </td>
                                    <td><span class="badge bg-primary"><?php echo $customer['total_coupons']; ?></span></td>
                                    <td><span class="badge bg-success"><?php echo $customer['active_coupons']; ?></span></td>
                                    <td><span class="badge bg-secondary"><?php echo $customer['used_coupons']; ?></span></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                 <div class="col-md-6">
                     <h6 class="text-white mb-3">Recent Uitgegeven Coupons</h6>
                    <?php
                    $recent_coupons = array_slice($coupons, 0, 5);
                    ?>
                    <div class="list-group">
                        <?php foreach ($recent_coupons as $coupon): ?>
                        <div class="list-group-item">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">
                                    <code class="text-primary"><?php echo htmlspecialchars($coupon['code']); ?></code>
                                </h6>
                                <small class="text-light"><?php echo date('d-m-Y', strtotime($coupon['issued_at'])); ?></small>
                            </div>
                             <p class="mb-1 text-white">
                                 <?php if ($coupon['first_name'] && $coupon['last_name']): ?>
                                     <?php echo htmlspecialchars($coupon['first_name'] . ' ' . $coupon['last_name']); ?>
                                 <?php else: ?>
                                     <?php echo htmlspecialchars($coupon['email']); ?>
                                 <?php endif; ?>
                             </p>
                            <small>
                                <span class="badge bg-success"><?php echo $coupon['discount_value']; ?>%</span>
                                <span class="badge bg-info"><?php echo $coupon['visits_required']; ?> bezoeken</span>
                                <?php
                                $status_class = '';
                                switch ($coupon['status']) {
                                    case 'active': $status_class = 'bg-success'; break;
                                    case 'used': $status_class = 'bg-secondary'; break;
                                    case 'expired': $status_class = 'bg-danger'; break;
                                    case 'inactive': $status_class = 'bg-warning'; break;
                                }
                                ?>
                                <span class="badge <?php echo $status_class; ?>"><?php echo ucfirst($coupon['status']); ?></span>
                            </small>
                        </div>
                        <?php endforeach; ?>
                    </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Coupons -->
        <div class="col-lg-4 mb-4">
            <div class="modern-card animate-slide-in-right">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5>Recente Coupons</h5>
                        <button class="btn btn-outline-primary btn-sm" onclick="showAllCoupons()">Alle bekijken</button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="coupon-list">
                        <?php
                        $recent_coupons = array_slice($coupons, 0, 5);
                        foreach ($recent_coupons as $coupon): 
                        ?>
                        <div class="coupon-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="coupon-code"><?php echo htmlspecialchars($coupon['code']); ?></h6>
                                    <p class="coupon-customer">
                                        <?php if ($coupon['first_name'] && $coupon['last_name']): ?>
                                            <?php echo htmlspecialchars($coupon['first_name'] . ' ' . $coupon['last_name']); ?>
                                        <?php else: ?>
                                            <?php echo htmlspecialchars($coupon['email']); ?>
                                        <?php endif; ?>
                                    </p>
                                    <div class="coupon-badges">
                                        <span class="badge bg-success">Gratis Knipbeurt</span>
                                        <span class="badge bg-info"><?php echo $coupon['visits_required']; ?> bezoeken</span>
                                        <?php
                                        $status_class = '';
                                        switch ($coupon['status']) {
                                            case 'active': $status_class = 'bg-success'; break;
                                            case 'used': $status_class = 'bg-secondary'; break;
                                            case 'expired': $status_class = 'bg-danger'; break;
                                            case 'inactive': $status_class = 'bg-warning'; break;
                                        }
                                        ?>
                                        <span class="badge <?php echo $status_class; ?>"><?php echo ucfirst($coupon['status']); ?></span>
                                    </div>
                                </div>
                                <small class="text-light"><?php echo date('d-m-Y', strtotime($coupon['issued_at'])); ?></small>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detailed Coupons Table -->
    <div class="modern-card animate-fade-in-up">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h5>Alle Coupons - Gedetailleerd Overzicht</h5>
                <button class="btn btn-outline-primary btn-sm" onclick="exportCoupons()">
                    <i class="fas fa-download me-1"></i>Exporteren
                </button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover" id="couponsTable">
                    <thead class="table-dark">
                        <tr>
                            <th>Coupon Code</th>
                            <th>Klant Details</th>
                            <th>Korting & Voorwaarden</th>
                            <th>Bezoeken Vereist</th>
                            <th>Status</th>
                            <th>Uitgegeven</th>
                            <th>Verloopt</th>
                            <th>Gebruikt</th>
                            <th>Acties</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($coupons as $coupon): ?>
                        <tr data-status="<?php echo $coupon['status']; ?>">
                            <td>
                                <div class="d-flex align-items-center">
                                    <code class="text-primary fs-6"><?php echo htmlspecialchars($coupon['code']); ?></code>
                                    <button class="btn btn-sm btn-outline-secondary ms-2" 
                                            onclick="copyToClipboard('<?php echo htmlspecialchars($coupon['code']); ?>')"
                                            title="Kopieer code">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                            </td>
                            <td>
                                <div>
                                    <?php if ($coupon['first_name'] && $coupon['last_name']): ?>
                                        <strong class="text-white"><?php echo htmlspecialchars($coupon['first_name'] . ' ' . $coupon['last_name']); ?></strong>
                                        <br><small class="text-light"><?php echo htmlspecialchars($coupon['email']); ?></small>
                                    <?php else: ?>
                                        <strong class="text-white"><?php echo htmlspecialchars($coupon['email']); ?></strong>
                                    <?php endif; ?>
                                    <?php if ($coupon['user_id']): ?>
                                        <br><small class="text-info">ID: <?php echo $coupon['user_id']; ?></small>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div>
                                        <span class="badge bg-success fs-6">
                                            <i class="fas fa-gift me-1"></i>
                                            Gratis Knipbeurt
                                        </span>
                                    <br><small class="text-light">Geldig voor: Knipbeurt</small>
                                    <?php if ($coupon['expires_at']): ?>
                                        <br><small class="text-warning">
                                            <i class="fas fa-clock"></i> 
                                            <?php 
                                            $days_left = ceil((strtotime($coupon['expires_at']) - time()) / (60 * 60 * 24));
                                            if ($days_left > 0) {
                                                echo $days_left . ' dagen geldig';
                                            } else {
                                                echo 'Verlopen';
                                            }
                                            ?>
                                        </small>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <div class="text-center">
                                    <span class="badge bg-info fs-6"><?php echo $coupon['visits_required']; ?></span>
                                    <br><small class="text-light">bezoeken</small>
                                </div>
                            </td>
                            <td>
                                <?php
                                $status_class = '';
                                $status_text = '';
                                $status_icon = '';
                                switch ($coupon['status']) {
                                    case 'active':
                                        $status_class = 'bg-success';
                                        $status_text = 'Actief';
                                        $status_icon = 'fa-check-circle';
                                        break;
                                    case 'used':
                                        $status_class = 'bg-secondary';
                                        $status_text = 'Gebruikt';
                                        $status_icon = 'fa-check';
                                        break;
                                    case 'expired':
                                        $status_class = 'bg-danger';
                                        $status_text = 'Verlopen';
                                        $status_icon = 'fa-times-circle';
                                        break;
                                    case 'inactive':
                                        $status_class = 'bg-warning';
                                        $status_text = 'Inactief';
                                        $status_icon = 'fa-ban';
                                        break;
                                }
                                ?>
                                <span class="badge <?php echo $status_class; ?> fs-6">
                                    <i class="fas <?php echo $status_icon; ?> me-1"></i>
                                    <?php echo $status_text; ?>
                                </span>
                            </td>
                            <td>
                                <div>
                                    <strong class="text-white"><?php echo date('d-m-Y', strtotime($coupon['issued_at'])); ?></strong>
                                    <br><small class="text-light"><?php echo date('H:i', strtotime($coupon['issued_at'])); ?></small>
                                </div>
                            </td>
                            <td>
                                <?php if ($coupon['expires_at']): ?>
                                    <div>
                                        <strong class="text-white"><?php echo date('d-m-Y', strtotime($coupon['expires_at'])); ?></strong>
                                        <br><small class="text-light"><?php echo date('H:i', strtotime($coupon['expires_at'])); ?></small>
                                    </div>
                                <?php else: ?>
                                    <span class="text-light">Nooit</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($coupon['redeemed_at']): ?>
                                    <div>
                                        <strong class="text-white"><?php echo date('d-m-Y', strtotime($coupon['redeemed_at'])); ?></strong>
                                        <br><small class="text-light"><?php echo date('H:i', strtotime($coupon['redeemed_at'])); ?></small>
                                    </div>
                                <?php else: ?>
                                    <span class="text-light">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="btn-group-vertical" role="group">
                                    <?php if ($coupon['status'] === 'active'): ?>
                                        <form method="POST" action="" style="display: inline;">
                                            <input type="hidden" name="action" value="deactivate_coupon">
                                            <input type="hidden" name="coupon_id" value="<?php echo $coupon['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                    onclick="return confirm('Weet u zeker dat u deze coupon wilt deactiveren?')"
                                                    title="Deactiveer coupon">
                                                <i class="fas fa-ban"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <button class="btn btn-sm btn-outline-info" 
                                            onclick="showCouponDetails(<?php echo htmlspecialchars(json_encode($coupon)); ?>)"
                                            title="Bekijk details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Coupon Details Modal -->
<div class="modal fade" id="couponDetailsModal" tabindex="-1" aria-labelledby="couponDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="couponDetailsModalLabel">
                    <i class="fas fa-ticket-alt me-2"></i>Coupon Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="couponDetailsContent">
                <!-- Content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Sluiten</button>
            </div>
        </div>
    </div>
</div>

<style>
/* Custom filter buttons styling */
.filter-buttons {
    display: flex;
    gap: 8px;
    align-items: center;
}

.filter-btn {
    background: rgba(255, 255, 255, 0.1);
    border: 2px solid rgba(255, 255, 255, 0.2);
    border-radius: 12px;
    padding: 10px 16px;
    color: rgba(255, 255, 255, 0.8);
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 500;
    min-width: 80px;
    justify-content: center;
}

.filter-btn:hover {
    background: rgba(255, 255, 255, 0.15);
    border-color: rgba(255, 255, 255, 0.4);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}

.filter-btn.active {
    background: linear-gradient(135deg, #007bff, #0056b3) !important;
    border-color: #007bff !important;
    color: white !important;
    box-shadow: 0 4px 16px rgba(0, 123, 255, 0.4) !important;
    transform: translateY(-2px);
}

.filter-btn[data-filter="active"]:hover {
    background: linear-gradient(135deg, #28a745, #1e7e34);
    border-color: #28a745;
    box-shadow: 0 4px 16px rgba(40, 167, 69, 0.4);
}

.filter-btn[data-filter="used"]:hover {
    background: linear-gradient(135deg, #6c757d, #495057);
    border-color: #6c757d;
    box-shadow: 0 4px 16px rgba(108, 117, 125, 0.4);
}

.filter-btn[data-filter="expired"]:hover {
    background: linear-gradient(135deg, #dc3545, #c82333);
    border-color: #dc3545;
    box-shadow: 0 4px 16px rgba(220, 53, 69, 0.4);
}


.filter-icon {
    font-size: 16px;
    line-height: 1;
}

.filter-text {
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Enhanced table styling */
.table-dark th {
    background: rgba(255, 255, 255, 0.1);
    border-color: rgba(255, 255, 255, 0.2);
    color: white;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-size: 12px;
}

.table tbody tr {
    border-color: rgba(255, 255, 255, 0.1);
}

.table tbody tr:hover {
    background: rgba(255, 255, 255, 0.05);
}

/* Enhanced badge styling */
.badge {
    font-weight: 600;
    font-size: 11px;
    padding: 6px 10px;
    border-radius: 8px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.badge.bg-primary {
    background: linear-gradient(135deg, #007bff, #0056b3) !important;
    box-shadow: 0 2px 8px rgba(0, 123, 255, 0.3);
}

.badge.bg-success {
    background: linear-gradient(135deg, #28a745, #1e7e34) !important;
    box-shadow: 0 2px 8px rgba(40, 167, 69, 0.3);
}

.badge.bg-secondary {
    background: linear-gradient(135deg, #6c757d, #495057) !important;
    box-shadow: 0 2px 8px rgba(108, 117, 125, 0.3);
}

.badge.bg-info {
    background: linear-gradient(135deg, #17a2b8, #138496) !important;
    box-shadow: 0 2px 8px rgba(23, 162, 184, 0.3);
}

.badge.bg-warning {
    background: linear-gradient(135deg, #ffc107, #e0a800) !important;
    box-shadow: 0 2px 8px rgba(255, 193, 7, 0.3);
    color: #212529 !important;
}

.badge.bg-danger {
    background: linear-gradient(135deg, #dc3545, #c82333) !important;
    box-shadow: 0 2px 8px rgba(220, 53, 69, 0.3);
}

/* Enhanced list group styling */
.list-group-item {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 8px;
    margin-bottom: 8px;
    transition: all 0.3s ease;
}

.list-group-item:hover {
    background: rgba(255, 255, 255, 0.08);
    border-color: rgba(255, 255, 255, 0.2);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}

/* Enhanced code styling */
code {
    background: rgba(0, 123, 255, 0.15);
    color: #007bff;
    padding: 4px 8px;
    border-radius: 6px;
    font-weight: 600;
    border: 1px solid rgba(0, 123, 255, 0.2);
}

/* Filter status indicator */
.filter-status {
    background: rgba(23, 162, 184, 0.1) !important;
    border: 1px solid rgba(23, 162, 184, 0.3) !important;
    color: #17a2b8 !important;
    border-radius: 8px;
    padding: 12px 16px;
    margin-top: 16px;
    font-size: 14px;
    font-weight: 500;
    animation: slideInDown 0.3s ease;
}

@keyframes slideInDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Enhanced filter button animations */
.filter-btn {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.filter-btn:active {
    transform: scale(0.95);
}

.filter-btn.active {
    animation: pulse 0.6s ease;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}
</style>

<script>
// Filter coupons by status
function filterCoupons(status) {
    const rows = document.querySelectorAll('#couponsTable tbody tr');
    const buttons = document.querySelectorAll('.filter-btn');
    const customerRows = document.querySelectorAll('.customer-coupons-table tbody tr');
    const recentCoupons = document.querySelectorAll('.recent-coupons-list .list-group-item');
    
    // Update button states
    buttons.forEach(btn => btn.classList.remove('active'));
    
    // Find the clicked button and make it active
    const clickedButton = event.target.closest('.filter-btn');
    if (clickedButton) {
        clickedButton.classList.add('active');
    }
    
    // Filter main coupons table
    rows.forEach(row => {
        if (status === 'all' || row.dataset.status === status) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
    
    // Filter customer coupons table
    customerRows.forEach(row => {
        const activeBadge = row.querySelector('.badge.bg-success');
        const usedBadge = row.querySelector('.badge.bg-secondary');
        
        let shouldShow = false;
        
        if (status === 'all') {
            shouldShow = true;
        } else if (status === 'active') {
            shouldShow = activeBadge && parseInt(activeBadge.textContent) > 0;
        } else if (status === 'used') {
            shouldShow = usedBadge && parseInt(usedBadge.textContent) > 0;
        } else if (status === 'expired') {
            // For expired, we'll show customers who have coupons but no active ones
            const totalBadge = row.querySelector('.badge.bg-primary');
            const activeCount = activeBadge ? parseInt(activeBadge.textContent) : 0;
            const usedCount = usedBadge ? parseInt(usedBadge.textContent) : 0;
            const totalCount = totalBadge ? parseInt(totalBadge.textContent) : 0;
            shouldShow = totalCount > 0 && activeCount === 0 && usedCount > 0;
        }
        
        row.style.display = shouldShow ? '' : 'none';
    });
    
    // Filter recent coupons list
    recentCoupons.forEach(item => {
        const statusBadge = item.querySelector('.badge:last-child');
        let shouldShow = false;
        
        if (status === 'all') {
            shouldShow = true;
        } else if (status === 'active') {
            shouldShow = statusBadge && statusBadge.textContent.trim().toLowerCase() === 'actief';
        } else if (status === 'used') {
            shouldShow = statusBadge && statusBadge.textContent.trim().toLowerCase() === 'gebruikt';
        } else if (status === 'expired') {
            shouldShow = statusBadge && statusBadge.textContent.trim().toLowerCase() === 'verlopen';
        }
        
        item.style.display = shouldShow ? '' : 'none';
    });
    
    // Update statistics display
    updateFilteredStats(status);
}

// Update filtered statistics
function updateFilteredStats(status) {
    const visibleRows = document.querySelectorAll('#couponsTable tbody tr[style=""]');
    const visibleCustomerRows = document.querySelectorAll('.customer-coupons-table tbody tr[style=""]');
    const visibleRecentCoupons = document.querySelectorAll('.recent-coupons-list .list-group-item[style=""]');
    
    // Update stat cards with filtered counts
    const statCards = document.querySelectorAll('.stat-card');
    if (statCards.length >= 4) {
        // Total coupons (filtered)
        statCards[0].querySelector('.stat-number').textContent = visibleRows.length;
        
        // Active coupons (filtered)
        const activeCount = Array.from(visibleRows).filter(row => 
            row.dataset.status === 'active'
        ).length;
        statCards[1].querySelector('.stat-number').textContent = activeCount;
        
        // Used coupons (filtered)
        const usedCount = Array.from(visibleRows).filter(row => 
            row.dataset.status === 'used'
        ).length;
        statCards[2].querySelector('.stat-number').textContent = usedCount;
        
        // Total visits (this stays the same as it's not filtered)
        // statCards[3] remains unchanged
    }
    
    // Add visual feedback
    const filterStatus = document.querySelector('.filter-status');
    if (!filterStatus) {
        const statusDiv = document.createElement('div');
        statusDiv.className = 'filter-status alert alert-info mt-3';
        statusDiv.innerHTML = `<i class="fas fa-filter me-2"></i>Filtering by: <strong>${getStatusText(status)}</strong>`;
        document.querySelector('.card-body').appendChild(statusDiv);
    } else {
        filterStatus.innerHTML = `<i class="fas fa-filter me-2"></i>Filtering by: <strong>${getStatusText(status)}</strong>`;
    }
}

// Get status text in Dutch
function getStatusText(status) {
    const statusMap = {
        'all': 'Alle Coupons',
        'active': 'Actieve Coupons',
        'used': 'Gebruikte Coupons',
        'expired': 'Verlopen Coupons'
    };
    return statusMap[status] || status;
}


// Copy coupon code to clipboard
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        // Show success message
        const btn = event.target.closest('button');
        const originalIcon = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check text-success"></i>';
        btn.classList.add('btn-success');
        btn.classList.remove('btn-outline-secondary');
        
        setTimeout(() => {
            btn.innerHTML = originalIcon;
            btn.classList.remove('btn-success');
            btn.classList.add('btn-outline-secondary');
        }, 2000);
    }).catch(function(err) {
        console.error('Could not copy text: ', err);
        alert('Kon coupon code niet kopiëren');
    });
}

// Show coupon details in modal
function showCouponDetails(coupon) {
    const modal = new bootstrap.Modal(document.getElementById('couponDetailsModal'));
    const content = document.getElementById('couponDetailsContent');
    
    const statusClass = {
        'active': 'success',
        'used': 'secondary', 
        'expired': 'danger',
        'inactive': 'warning'
    }[coupon.status] || 'secondary';
    
    const statusText = {
        'active': 'Actief',
        'used': 'Gebruikt',
        'expired': 'Verlopen', 
        'inactive': 'Inactief'
    }[coupon.status] || 'Onbekend';
    
    content.innerHTML = `
        <div class="row">
            <div class="col-md-6">
                <h6 class="text-white">Coupon Informatie</h6>
                <table class="table table-sm">
                    <tr>
                        <td class="text-white"><strong>Code:</strong></td>
                        <td><code class="text-primary">${coupon.code}</code></td>
                    </tr>
                    <tr>
                        <td class="text-white"><strong>Status:</strong></td>
                        <td><span class="badge bg-${statusClass}">${statusText}</span></td>
                    </tr>
                    <tr>
                        <td class="text-white"><strong>Korting:</strong></td>
                        <td><span class="badge bg-success">${coupon.discount_value}%</span></td>
                    </tr>
                    <tr>
                        <td class="text-white"><strong>Min. Bestelling:</strong></td>
                        <td class="text-white">€${parseFloat(coupon.minimum_amount).toFixed(2)}</td>
                    </tr>
                    <tr>
                        <td class="text-white"><strong>Bezoeken Vereist:</strong></td>
                        <td><span class="badge bg-info">${coupon.visits_required}</span></td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <h6 class="text-white">Klant Informatie</h6>
                <table class="table table-sm">
                    <tr>
                        <td class="text-white"><strong>Naam:</strong></td>
                        <td class="text-white">${coupon.first_name ? coupon.first_name + ' ' + coupon.last_name : 'N/A'}</td>
                    </tr>
                    <tr>
                        <td class="text-white"><strong>Email:</strong></td>
                        <td class="text-white">${coupon.email}</td>
                    </tr>
                    <tr>
                        <td class="text-white"><strong>User ID:</strong></td>
                        <td class="text-white">${coupon.user_id || 'N/A'}</td>
                    </tr>
                </table>
            </div>
        </div>
        <hr>
        <div class="row">
            <div class="col-md-4">
                <h6 class="text-white">Uitgegeven</h6>
                <p class="text-white"><strong>${new Date(coupon.issued_at).toLocaleDateString('nl-NL')}</strong><br>
                <small class="text-light">${new Date(coupon.issued_at).toLocaleTimeString('nl-NL')}</small></p>
            </div>
            <div class="col-md-4">
                <h6 class="text-white">Verloopt</h6>
                <p class="text-white">${coupon.expires_at ? 
                    '<strong>' + new Date(coupon.expires_at).toLocaleDateString('nl-NL') + '</strong><br><small class="text-light">' + new Date(coupon.expires_at).toLocaleTimeString('nl-NL') + '</small>' : 
                    '<span class="text-light">Nooit</span>'
                }</p>
            </div>
            <div class="col-md-4">
                <h6 class="text-white">Gebruikt</h6>
                <p class="text-white">${coupon.redeemed_at ? 
                    '<strong>' + new Date(coupon.redeemed_at).toLocaleDateString('nl-NL') + '</strong><br><small class="text-light">' + new Date(coupon.redeemed_at).toLocaleTimeString('nl-NL') + '</small>' : 
                    '<span class="text-light">Nog niet gebruikt</span>'
                }</p>
            </div>
        </div>
    `;
    
    modal.show();
}

// Show all coupons (scroll to table)
function showAllCoupons() {
    document.querySelector('.modern-card.animate-fade-in-up').scrollIntoView({ 
        behavior: 'smooth' 
    });
}

// Export coupons functionality
function exportCoupons() {
    // Simple CSV export
    const table = document.getElementById('couponsTable');
    const rows = table.querySelectorAll('tbody tr');
    let csv = 'Coupon Code,Klant,Korting,Bezoeken,Status,Uitgegeven,Verloopt,Gebruikt\n';
    
    rows.forEach(row => {
        const cells = row.querySelectorAll('td');
        if (cells.length > 0) {
            const code = cells[0].textContent.trim();
            const customer = cells[1].textContent.trim().replace(/\n/g, ' ');
            const discount = cells[2].textContent.trim();
            const visits = cells[3].textContent.trim();
            const status = cells[4].textContent.trim();
            const issued = cells[5].textContent.trim();
            const expires = cells[6].textContent.trim();
            const used = cells[7].textContent.trim();
            
            csv += `"${code}","${customer}","${discount}","${visits}","${status}","${issued}","${expires}","${used}"\n`;
        }
    });
    
    // Download CSV
    const blob = new Blob([csv], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'coupons_' + new Date().toISOString().split('T')[0] + '.csv';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    window.URL.revokeObjectURL(url);
}

// Initialize page
document.addEventListener('DOMContentLoaded', function() {
    // Set default filter button as active
    const filterButtons = document.querySelectorAll('.filter-btn');
    if (filterButtons.length > 0) {
        filterButtons[0].classList.add('active');
    }
    
    // Add smooth animations
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observe all animated elements
    document.querySelectorAll('.animate-fade-in-up, .animate-slide-in-left, .animate-slide-in-right').forEach(el => {
        observer.observe(el);
    });
});
</script>


<?php include 'includes/admin_footer.php'; ?>
