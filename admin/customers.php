<?php
$page_title = 'Klanten Beheer';
include 'includes/admin_header.php';

$error_message = '';
$success_message = '';

// Handle customer deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_customer'])) {
    $customer_email = $_POST['customer_email'];
    $customer_id = $_POST['customer_id'] ?? null;
    
    try {
        // First, get all reservation IDs for this customer
        $stmt = $pdo->prepare("SELECT id FROM reservations WHERE email = ?");
        $stmt->execute([$customer_email]);
        $reservation_ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        // Update time_slots to free them up
        if (!empty($reservation_ids)) {
            $placeholders = str_repeat('?,', count($reservation_ids) - 1) . '?';
            $stmt = $pdo->prepare("UPDATE time_slots SET is_booked = 0, reservation_id = NULL WHERE reservation_id IN ($placeholders)");
            $stmt->execute($reservation_ids);
        }
        
        // Delete all reservations for this customer
        $stmt = $pdo->prepare("DELETE FROM reservations WHERE email = ?");
        $stmt->execute([$customer_email]);
        
        // Delete the customer from users table if they have an account
        if ($customer_id && $customer_id !== 'N/A') {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ? AND role = 'customer'");
            $stmt->execute([$customer_id]);
        }
        
        $success_message = 'Klant succesvol verwijderd.';
    } catch (PDOException $e) {
        error_log("Customer deletion error: " . $e->getMessage());
        $error_message = 'Er is een fout opgetreden bij het verwijderen van de klant: ' . $e->getMessage();
    }
}

// Get all customers (both registered users and customers with reservations)
try {
    // Get registered customers
    $stmt = $pdo->query("SELECT * FROM users WHERE role = 'customer' ORDER BY created_at DESC");
    $registered_customers = $stmt->fetchAll();
    
    // Get customers who made reservations but don't have accounts
    $stmt = $pdo->query("
        SELECT DISTINCT 
            r.email,
            r.name as first_name,
            '' as last_name,
            r.phone,
            r.created_at,
            'reservation_only' as account_type
        FROM reservations r 
        WHERE r.email NOT IN (SELECT email FROM users WHERE role = 'customer')
        ORDER BY r.created_at DESC
    ");
    $reservation_customers = $stmt->fetchAll();
    
    // Combine both lists
    $customers = array_merge($registered_customers, $reservation_customers);
    
    // Sort by created_at
    usort($customers, function($a, $b) {
        return strtotime($b['created_at']) - strtotime($a['created_at']);
    });
    
} catch (PDOException $e) {
    error_log("Customers fetch error: " . $e->getMessage());
    $customers = [];
}
?>

    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div class="header-left">
                <h1 class="header-title">
                    <i class="fas fa-users"></i>
                    Klanten Beheer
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

        <?php if ($error_message): ?>
            <div class="alert alert-danger alert-dismissible fade show modern-card" role="alert" style="background: linear-gradient(135deg, #dc2626, #b91c1c); color: white; border: 1px solid #ef4444;">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?php echo htmlspecialchars($error_message); ?>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($success_message): ?>
            <div class="alert alert-success alert-dismissible fade show modern-card" role="alert" style="background: linear-gradient(135deg, #059669, #047857); color: white; border: 1px solid #10b981;">
                <i class="fas fa-check-circle me-2"></i>
                <?php echo htmlspecialchars($success_message); ?>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (empty($customers)): ?>
            <div class="modern-card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-users fa-3x mb-3" style="color: rgba(255, 255, 255, 0.5);"></i>
                    <h4 style="color: rgba(255, 255, 255, 0.8);">Geen klanten gevonden</h4>
                    <p style="color: rgba(255, 255, 255, 0.6);">Er zijn nog geen klanten geregistreerd.</p>
                </div>
            </div>
        <?php else: ?>
            <div class="modern-card">
                <div class="card-body">
                    <div class="modern-table">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Naam</th>
                                    <th>E-mail</th>
                                    <th>Telefoon</th>
                                    <th>Registratie Datum</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Acties</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($customers as $customer): ?>
                                    <tr>
                                        <td><?php echo $customer['id'] ?? 'N/A'; ?></td>
                                        <td><?php echo htmlspecialchars($customer['first_name'] . ' ' . $customer['last_name']); ?></td>
                                        <td><?php echo htmlspecialchars($customer['email']); ?></td>
                                        <td><?php echo htmlspecialchars($customer['phone'] ?? 'N/A'); ?></td>
                                        <td><?php echo date('d-m-Y H:i', strtotime($customer['created_at'])); ?></td>
                                        <td>
                                            <?php if (isset($customer['account_type']) && $customer['account_type'] === 'reservation_only'): ?>
                                                <span class="badge bg-warning">Alleen Afspraak</span>
                                            <?php else: ?>
                                                <span class="badge bg-success">Account</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge bg-success">Actief</span>
                                        </td>
                                        <td>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Weet je zeker dat je deze klant wilt verwijderen? Alle afspraken van deze klant worden ook verwijderd. Deze actie kan niet ongedaan worden gemaakt.');">
                                                <input type="hidden" name="customer_id" value="<?php echo $customer['id'] ?? 'N/A'; ?>">
                                                <input type="hidden" name="customer_email" value="<?php echo htmlspecialchars($customer['email']); ?>">
                                                <button type="submit" name="delete_customer" class="btn btn-sm btn-outline-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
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


<?php include 'includes/admin_footer.php'; ?>