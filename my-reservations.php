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

<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0"><?php echo $_SESSION['user_role'] === 'admin' ? 'Alle Afspraken' : 'Mijn Afspraken'; ?></h1>
                <?php if ($_SESSION['user_role'] !== 'admin'): ?>
                    <a href="reservation.php" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Nieuwe Afspraak
                    </a>
                <?php endif; ?>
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

            <?php if (empty($reservations)): ?>
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">Geen afspraken gevonden</h4>
                        <p class="text-muted">U heeft nog geen afspraken gemaakt.</p>
                        <a href="reservation.php" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Maak uw eerste afspraak
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="row">
                    <?php foreach ($reservations as $reservation): ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <h5 class="card-title mb-0"><?php echo htmlspecialchars($reservation['service']); ?></h5>
                                        <span class="badge bg-<?php 
                                            echo $reservation['status'] === 'confirmed' ? 'success' : 
                                                ($reservation['status'] === 'pending' ? 'warning' : 'danger'); 
                                        ?>">
                                            <?php echo ucfirst($reservation['status']); ?>
                                        </span>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-calendar-alt text-primary me-2"></i>
                                            <span><?php echo date('d-m-Y', strtotime($reservation['date'])); ?></span>
                                        </div>
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-clock text-primary me-2"></i>
                                            <span><?php echo date('H:i', strtotime($reservation['time'])); ?></span>
                                        </div>
                                        <div class="d-flex align-items-center mb-2">
                                            <i class="fas fa-user text-primary me-2"></i>
                                            <span>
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
                                                <i class="fas fa-phone text-primary me-2"></i>
                                                <span><?php echo htmlspecialchars($reservation['phone']); ?></span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <?php if ($reservation['notes']): ?>
                                        <div class="mb-3">
                                            <small class="text-muted">
                                                <strong>Opmerkingen:</strong><br>
                                                <?php echo nl2br(htmlspecialchars($reservation['notes'])); ?>
                                            </small>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($reservation['status'] === 'cancelled' && !empty($reservation['cancellation_reason'])): ?>
                                        <div class="mb-3">
                                            <div class="alert alert-danger alert-sm" style="padding: 8px 12px; margin-bottom: 0;">
                                                <small>
                                                    <i class="fas fa-info-circle me-1"></i>
                                                    <strong>Reden voor annulering:</strong><br>
                                                    <?php echo htmlspecialchars($reservation['cancellation_reason']); ?>
                                                </small>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="text-muted small mb-3">
                                        Aangemaakt: <?php echo date('d-m-Y H:i', strtotime($reservation['created_at'])); ?>
                                    </div>
                                    
                                    <?php if ($reservation['status'] !== 'cancelled'): ?>
                                        
                                        <small class="text-muted d-block text-center">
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
