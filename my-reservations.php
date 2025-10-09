<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$error_message = '';
$success_message = '';


// Get user's reservations
try {
    // For admins, show all reservations; for customers, show only their own
    if ($_SESSION['user_role'] === 'admin') {
        // Check if cancellation_reason column exists
        $check_column = $pdo->query("SHOW COLUMNS FROM reservations LIKE 'cancellation_reason'");
        $column_exists = $check_column->rowCount() > 0;
        
        if ($column_exists) {
            $stmt = $pdo->query("
                SELECT r.*, u.first_name, u.last_name 
                FROM reservations r 
                LEFT JOIN users u ON r.email = u.email 
                ORDER BY r.date DESC, r.time DESC
            ");
        } else {
            // If column doesn't exist, add it first
            $pdo->exec("ALTER TABLE reservations ADD COLUMN cancellation_reason TEXT AFTER status");
            $stmt = $pdo->query("
                SELECT r.*, u.first_name, u.last_name 
                FROM reservations r 
                LEFT JOIN users u ON r.email = u.email 
                ORDER BY r.date DESC, r.time DESC
            ");
        }
        $reservations = $stmt->fetchAll();
    } else {
        // Check if cancellation_reason column exists
        $check_column = $pdo->query("SHOW COLUMNS FROM reservations LIKE 'cancellation_reason'");
        $column_exists = $check_column->rowCount() > 0;
        
        if ($column_exists) {
            $stmt = $pdo->prepare("
                SELECT * FROM reservations 
                WHERE email = ? 
                ORDER BY date DESC, time DESC
            ");
        } else {
            // If column doesn't exist, add it first
            $pdo->exec("ALTER TABLE reservations ADD COLUMN cancellation_reason TEXT AFTER status");
            $stmt = $pdo->prepare("
                SELECT * FROM reservations 
                WHERE email = ? 
                ORDER BY date DESC, time DESC
            ");
        }
        $stmt->execute([$_SESSION['user_email']]);
        $reservations = $stmt->fetchAll();
    }
} catch (PDOException $e) {
    error_log("Reservations fetch error: " . $e->getMessage());
    $reservations = [];
}

$page_title = $_SESSION['user_role'] === 'admin' ? 'Alle Afspraken' : 'Mijn Afspraken';
$current_page = 'my-reservations';
include 'includes/header.php';
?>

<style>
/* Enhanced Gold & Black Merge Theme for My Reservations */
body {
    background: linear-gradient(135deg, #000000 0%, #1a1a1a 20%, #2a2a2a 40%, #4a4a2a 60%, #6a6a2a 80%, #ffd700 100%);
    min-height: 100vh;
}

.container {
    position: relative;
    z-index: 2;
}

/* Page Header Enhancement */
.page-header-enhanced {
    background: linear-gradient(135deg, #000000 0%, #1a1a1a 25%, #2a2a2a 50%, #4a4a2a 75%, #ffd700 100%);
    border: 3px solid #ffd700;
    border-radius: 20px;
    padding: 2rem;
    margin-bottom: 2rem;
    box-shadow: 0 10px 30px rgba(255, 215, 0, 0.3);
    position: relative;
    overflow: hidden;
}

.page-header-enhanced::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: radial-gradient(circle at 30% 20%, rgba(255, 215, 0, 0.1) 0%, transparent 50%);
    pointer-events: none;
}

.page-header-enhanced h1 {
    color: #ffd700;
    text-shadow: 0 0 20px rgba(255, 215, 0, 0.5);
    font-weight: 700;
    position: relative;
    z-index: 2;
}

/* Enhanced Card Styling */
.reservation-card-enhanced {
    background: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 40%, #4a4a2a 70%, #6a6a2a 90%, #ffd700 100%);
    border: 2px solid #ffd700;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(255, 215, 0, 0.2);
    transition: all 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    position: relative;
    overflow: hidden;
}

.reservation-card-enhanced::before {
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

.reservation-card-enhanced:hover {
    transform: translateY(-5px) scale(1.02);
    box-shadow: 0 15px 40px rgba(255, 215, 0, 0.4);
    border-color: #ffed4e;
}

@keyframes shimmer {
    0% { background-position: -200% 0; }
    100% { background-position: 200% 0; }
}

/* Enhanced Button Styling */
.btn-enhanced {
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

.btn-enhanced::before {
    content: '';
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
    transition: left 0.5s;
}

.btn-enhanced:hover::before {
    left: 100%;
}

.btn-enhanced:hover {
    background: linear-gradient(135deg, #ffed4e 0%, #ffd700 50%, #ffed4e 100%);
    transform: translateY(-2px);
    box-shadow: 0 10px 30px rgba(255, 215, 0, 0.6);
    color: #000000;
}

/* Status Badge Enhancement */
.status-badge-enhanced {
    background: linear-gradient(135deg, #ffd700, #ffed4e);
    color: #000000;
    border: 2px solid #ffd700;
    border-radius: 20px;
    padding: 0.5rem 1rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    box-shadow: 0 4px 15px rgba(255, 215, 0, 0.3);
}

.status-badge-pending {
    background: linear-gradient(135deg, #ffc107, #ffed4e);
    color: #000000;
}

.status-badge-cancelled {
    background: linear-gradient(135deg, #dc3545, #ff6b6b);
    color: #ffffff;
}

/* Icon Enhancement */
.icon-enhanced {
    color: #ffd700;
    text-shadow: 0 0 10px rgba(255, 215, 0, 0.5);
    transition: all 0.3s ease;
}

.icon-enhanced:hover {
    color: #ffed4e;
    transform: scale(1.1);
}

/* Empty State Enhancement */
.empty-state-enhanced {
    background: linear-gradient(135deg, #1a1a1a 0%, #2a2a2a 100%);
    border: 3px solid #ffd700;
    border-radius: 20px;
    padding: 3rem;
    text-align: center;
    box-shadow: 0 10px 30px rgba(255, 215, 0, 0.2);
}

.empty-state-enhanced i {
    color: #ffd700;
    text-shadow: 0 0 20px rgba(255, 215, 0, 0.5);
    margin-bottom: 1rem;
}

.empty-state-enhanced h4 {
    color: #ffd700;
    text-shadow: 0 0 10px rgba(255, 215, 0, 0.3);
}

/* Alert Enhancement */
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
    .page-header-enhanced {
        padding: 1.5rem;
        margin-bottom: 1.5rem;
    }
    
    .reservation-card-enhanced {
        margin-bottom: 1rem;
    }
    
    .btn-enhanced {
        width: 100%;
        margin-top: 1rem;
    }
}
</style>

<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="page-header-enhanced">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h3 mb-0">
                        <i class="fas fa-calendar-alt me-2 icon-enhanced"></i>
                        <?php echo $_SESSION['user_role'] === 'admin' ? 'Alle Afspraken' : 'Mijn Afspraken'; ?>
                    </h1>
                    <?php if ($_SESSION['user_role'] !== 'admin'): ?>
                        <a href="reservation.php" class="btn btn-enhanced">
                            <i class="fas fa-plus me-2"></i>Nieuwe Afspraak
                        </a>
                    <?php endif; ?>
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

            <?php if (empty($reservations)): ?>
                <div class="empty-state-enhanced">
                    <i class="fas fa-calendar-times fa-3x mb-3"></i>
                    <h4>Geen afspraken gevonden</h4>
                    <p style="color: #ffd700; opacity: 0.8;">U heeft nog geen afspraken gemaakt.</p>
                    <a href="reservation.php" class="btn btn-enhanced">
                        <i class="fas fa-plus me-2"></i>Maak uw eerste afspraak
                    </a>
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($reservations as $reservation): ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100 reservation-card-enhanced">
                                <div class="card-body" style="color: white;">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <h5 class="card-title mb-0" style="color: #ffd700;"><?php echo htmlspecialchars($reservation['service']); ?></h5>
                                        <span class="badge <?php 
                                            echo $reservation['status'] === 'confirmed' ? 'status-badge-enhanced' : 
                                                ($reservation['status'] === 'pending' ? 'status-badge-pending' : 'status-badge-cancelled'); 
                                        ?>">
                                            <?php echo ucfirst($reservation['status']); ?>
                                        </span>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-calendar-alt me-2 icon-enhanced"></i>
                                            <span style="color: white;"><?php echo date('d-m-Y', strtotime($reservation['date'])); ?></span>
                                        </div>
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-clock me-2 icon-enhanced"></i>
                                            <span style="color: white;"><?php echo date('H:i', strtotime($reservation['time'])); ?></span>
                                        </div>
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-user me-2 icon-enhanced"></i>
                                            <span style="color: white;">
                                                <?php 
                                                if ($_SESSION['user_role'] === 'admin' && $reservation['first_name']) {
                                                    echo htmlspecialchars($reservation['first_name'] . ' ' . $reservation['last_name']);
                                                } else {
                                                    echo htmlspecialchars($reservation['name']);
                                                }
                                                ?>
                                            </span>
                                        </div>
                                        <?php if ($reservation['phone']): ?>
                                            <div class="d-flex align-items-center mb-2">
                                                <i class="fas fa-phone me-2 icon-enhanced"></i>
                                                <span style="color: white;"><?php echo htmlspecialchars($reservation['phone']); ?></span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <?php if ($reservation['notes']): ?>
                                        <div class="mb-3">
                                            <small style="color: #ffd700; opacity: 0.8;">
                                                <strong>Opmerkingen:</strong><br>
                                                <?php echo nl2br(htmlspecialchars($reservation['notes'])); ?>
                                            </small>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($reservation['status'] === 'cancelled' && !empty($reservation['cancellation_reason'])): ?>
                                        <div class="mb-3">
                                            <div class="alert alert-danger alert-sm" style="padding: 8px 12px; margin-bottom: 0; background: rgba(220, 53, 69, 0.2); border: 1px solid #dc3545; color: #ffd700;">
                                                <small>
                                                    <i class="fas fa-info-circle me-1" style="color: #ffd700;"></i>
                                                    <strong style="color: #ffd700;">Reden voor annulering:</strong><br>
                                                    <span style="color: white;"><?php echo htmlspecialchars($reservation['cancellation_reason']); ?></span>
                                                </small>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="small mb-3" style="color: #ffd700; opacity: 0.8;">
                                        <i class="fas fa-calendar-plus me-1"></i>
                                        Aangemaakt: <?php echo date('d-m-Y H:i', strtotime($reservation['created_at'])); ?>
                                    </div>
                                    
                                    <?php if ($reservation['status'] !== 'cancelled'): ?>
                                        <small class="d-block text-center" style="color: #ffd700; opacity: 0.8;">
                                            <i class="fas fa-check-circle me-1"></i>
                                            Afspraak bevestigd
                                        </small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>




<?php include 'includes/footer.php'; ?>
