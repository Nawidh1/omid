<?php
$page_title = 'Admin Dashboard';
include 'includes/admin_header.php';

// Get dashboard statistics
try {
    // Total reservations
    $stmt = $pdo->query("SELECT COUNT(*) FROM reservations");
    $total_reservations = $stmt->fetchColumn();
    
    // Pending reservations
    $stmt = $pdo->query("SELECT COUNT(*) FROM reservations WHERE status = 'pending'");
    $pending_reservations = $stmt->fetchColumn();
    
    // Today's reservations
    $stmt = $pdo->query("SELECT COUNT(*) FROM reservations WHERE date = CURDATE()");
    $today_reservations = $stmt->fetchColumn();
    
    // Total customers
    $stmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'customer'");
    $total_customers = $stmt->fetchColumn();
    
    // Recent reservations
    $stmt = $pdo->query("
        SELECT r.*, u.first_name, u.last_name 
        FROM reservations r 
        LEFT JOIN users u ON r.email = u.email 
        ORDER BY r.created_at DESC 
        LIMIT 10
    ");
    $recent_reservations = $stmt->fetchAll();
    
    // Recent contact messages
    $stmt = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5");
    $recent_messages = $stmt->fetchAll();
    
} catch (PDOException $e) {
    error_log("Dashboard error: " . $e->getMessage());
    $total_reservations = $pending_reservations = $today_reservations = $total_customers = 0;
    $recent_reservations = $recent_messages = [];
}
?>
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div class="header-left">
                <h1 class="header-title">
                    <i class="fas fa-tachometer-alt"></i>
                    Dashboard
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
        <!-- Modern Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card primary animate-fade-in-up">
                <div class="stat-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="stat-number"><?php echo $total_reservations; ?></div>
                <div class="stat-label">Totaal Afspraken</div>
            </div>
            
            <div class="stat-card warning animate-fade-in-up" style="animation-delay: 0.1s;">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-number"><?php echo $pending_reservations; ?></div>
                <div class="stat-label">Wachtend</div>
                        </div>
            
            <div class="stat-card success animate-fade-in-up" style="animation-delay: 0.2s;">
                <div class="stat-icon">
                    <i class="fas fa-calendar-day"></i>
                </div>
                <div class="stat-number"><?php echo $today_reservations; ?></div>
                <div class="stat-label">Vandaag</div>
                        </div>
            
            <div class="stat-card info animate-fade-in-up" style="animation-delay: 0.3s;">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number"><?php echo $total_customers; ?></div>
                <div class="stat-label">Klanten</div>
                </div>
            </div>
            
        <!-- Recent Data Section -->
            <div class="row">
                <!-- Recent Reservations -->
                <div class="col-lg-8 mb-4">
                <div class="modern-card animate-slide-in-left">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5>Recente Afspraken</h5>
                            <a href="reservations.php" class="btn btn-outline-primary btn-sm">Alle bekijken</a>
                        </div>
                        </div>
                        <div class="card-body">
                            <?php if (empty($recent_reservations)): ?>
                            <div class="text-center py-4">
                                <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Geen afspraken gevonden</p>
                            </div>
                            <?php else: ?>
                            <div class="modern-table">
                                <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Naam</th>
                                                <th>Dienst</th>
                                                <th>Datum</th>
                                                <th>Tijd</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($recent_reservations as $reservation): ?>
                                                <tr>
                                                    <td>
                                                        <?php 
                                                        if ($reservation['first_name']) {
                                                            echo htmlspecialchars($reservation['first_name'] . ' ' . $reservation['last_name']);
                                                        } else {
                                                            echo htmlspecialchars($reservation['name']);
                                                        }
                                                        ?>
                                                    </td>
                                                    <td><?php echo htmlspecialchars($reservation['service']); ?></td>
                                                    <td><?php echo date('d-m-Y', strtotime($reservation['date'])); ?></td>
                                                    <td><?php echo date('H:i', strtotime($reservation['time'])); ?></td>
                                                    <td>
                                                        <span class="badge bg-<?php echo $reservation['status'] === 'confirmed' ? 'success' : ($reservation['status'] === 'pending' ? 'warning' : 'danger'); ?>">
                                                            <?php echo ucfirst($reservation['status']); ?>
                                                        </span>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Messages -->
                <div class="col-lg-4 mb-4">
                <div class="modern-card animate-slide-in-left" style="animation-delay: 0.2s;">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5>Recente Berichten</h5>
                            <a href="messages.php" class="btn btn-outline-primary btn-sm">Alle bekijken</a>
                        </div>
                        </div>
                        <div class="card-body">
                            <?php if (empty($recent_messages)): ?>
                            <div class="text-center py-4">
                                <i class="fas fa-envelope-open fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Geen berichten gevonden</p>
                            </div>
                            <?php else: ?>
                                <?php foreach ($recent_messages as $message): ?>
                                <div class="border-bottom pb-3 mb-3 last:border-bottom-0">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <strong class="text-gray-900"><?php echo htmlspecialchars($message['name']); ?></strong>
                                            <small class="text-muted"><?php echo date('d-m H:i', strtotime($message['created_at'])); ?></small>
                                        </div>
                                    <p class="mb-2 text-sm text-gray-600" title="<?php echo htmlspecialchars($message['subject']); ?>">
                                            <?php echo htmlspecialchars($message['subject']); ?>
                                        </p>
                                        <span class="badge bg-<?php echo $message['status'] === 'unread' ? 'danger' : ($message['status'] === 'read' ? 'success' : 'info'); ?>">
                                            <?php echo ucfirst($message['status']); ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>


<?php include 'includes/admin_footer.php'; ?>
