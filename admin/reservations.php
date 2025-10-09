<?php
$page_title = 'Afspraken Beheer';
include 'includes/admin_header.php';

$error_message = '';
$success_message = '';

// Debug: Check database connection
if (!isset($pdo) || $pdo === null) {
    $error_message = 'Database verbinding niet beschikbaar.';
}

// Handle status updates
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $reservation_id = (int)$_POST['reservation_id'];
    $new_status = $_POST['status'];
    $cancellation_reason = $_POST['cancellation_reason'] ?? null;
    
    try {
        // Check if cancellation_reason column exists
        $check_column = $pdo->query("SHOW COLUMNS FROM reservations LIKE 'cancellation_reason'");
        $column_exists = $check_column->rowCount() > 0;
        
        if ($new_status === 'cancelled' && !empty($cancellation_reason)) {
            $cancellation_detail = $_POST['cancellation_reason_detail'] ?? '';
            $full_reason = $cancellation_reason;
            if (!empty($cancellation_detail)) {
                $full_reason .= ' - ' . $cancellation_detail;
            }
            
            if ($column_exists) {
                $stmt = $pdo->prepare("UPDATE reservations SET status = ?, cancellation_reason = ? WHERE id = ?");
                $stmt->execute([$new_status, $full_reason, $reservation_id]);
            } else {
                // If column doesn't exist, try to add it first
                try {
                    $pdo->exec("ALTER TABLE reservations ADD COLUMN cancellation_reason TEXT AFTER status");
                    $stmt = $pdo->prepare("UPDATE reservations SET status = ?, cancellation_reason = ? WHERE id = ?");
                    $stmt->execute([$new_status, $full_reason, $reservation_id]);
                } catch (PDOException $alter_error) {
                    // If we can't add the column, just update the status without the reason
                    error_log("Could not add cancellation_reason column: " . $alter_error->getMessage());
                    $stmt = $pdo->prepare("UPDATE reservations SET status = ? WHERE id = ?");
                    $stmt->execute([$new_status, $reservation_id]);
                    $success_message = 'Status bijgewerkt naar geannuleerd (reden kon niet worden opgeslagen).';
                }
            }
        } else {
        $stmt = $pdo->prepare("UPDATE reservations SET status = ? WHERE id = ?");
        $stmt->execute([$new_status, $reservation_id]);
        }
        $success_message = 'Status succesvol bijgewerkt.';
    } catch (PDOException $e) {
        error_log("Status update error: " . $e->getMessage());
        $error_message = 'Er is een fout opgetreden bij het bijwerken van de status. Details: ' . $e->getMessage();
    } catch (Exception $e) {
        error_log("General error: " . $e->getMessage());
        $error_message = 'Er is een onverwachte fout opgetreden: ' . $e->getMessage();
    }
}

// Handle reservation deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_reservation'])) {
    $reservation_id = (int)$_POST['reservation_id'];
    
    try {
        // Delete from time_slots first
        $stmt = $pdo->prepare("UPDATE time_slots SET is_booked = 0, reservation_id = NULL WHERE reservation_id = ?");
        $stmt->execute([$reservation_id]);
        
        // Delete the reservation
        $stmt = $pdo->prepare("DELETE FROM reservations WHERE id = ?");
        $stmt->execute([$reservation_id]);
        
        $success_message = 'Afspraak succesvol verwijderd.';
    } catch (PDOException $e) {
        error_log("Reservation deletion error: " . $e->getMessage());
        $error_message = 'Er is een fout opgetreden bij het verwijderen van de afspraak.';
    }
}

// Get all reservations
try {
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
} catch (PDOException $e) {
    error_log("Reservations fetch error: " . $e->getMessage());
    $reservations = [];
}
?>

    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div class="header-left">
                <h1 class="header-title">
                    <i class="fas fa-calendar-alt"></i>
                    Afspraken Beheer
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

            <?php if (empty($reservations)): ?>
                <div class="modern-card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-calendar-times fa-3x mb-3" style="color: rgba(255, 255, 255, 0.5);"></i>
                        <h4 style="color: rgba(255, 255, 255, 0.8);">Geen afspraken gevonden</h4>
                        <p style="color: rgba(255, 255, 255, 0.6);">Er zijn nog geen afspraken gemaakt.</p>
                    </div>
                </div>
            <?php else: ?>
                <div class="modern-card">
                    <div class="card-body">
                        <div class="modern-table">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th style="width: 50px;">ID</th>
                                        <th style="min-width: 120px;">Naam</th>
                                        <th style="min-width: 150px;">E-mail</th>
                                        <th style="width: 100px;">Telefoon</th>
                                        <th style="min-width: 100px;">Dienst</th>
                                        <th style="width: 90px;">Datum</th>
                                        <th style="width: 70px;">Tijd</th>
                                        <th style="width: 80px;">Status</th>
                                        <th style="min-width: 150px;">Annuleringsreden</th>
                                        <th style="min-width: 200px;">Acties</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($reservations as $reservation): ?>
                                        <tr>
                                            <td><?php echo $reservation['id']; ?></td>
                                            <td>
                                                <?php 
                                                if ($reservation['first_name']) {
                                                    echo htmlspecialchars($reservation['first_name'] . ' ' . $reservation['last_name']);
                                                } else {
                                                    echo htmlspecialchars($reservation['name']);
                                                }
                                                ?>
                                            </td>
                                            <td><?php echo htmlspecialchars($reservation['email']); ?></td>
                                            <td><?php echo htmlspecialchars($reservation['phone']); ?></td>
                                            <td><?php echo htmlspecialchars($reservation['service']); ?></td>
                                            <td><?php echo date('d-m-Y', strtotime($reservation['date'])); ?></td>
                                            <td><?php echo date('H:i', strtotime($reservation['time'])); ?></td>
                                            <td>
                                                <span class="badge bg-<?php 
                                                    echo $reservation['status'] === 'confirmed' ? 'success' : 
                                                        ($reservation['status'] === 'pending' ? 'warning' : 'danger'); 
                                                ?>">
                                                    <?php echo ucfirst($reservation['status']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($reservation['status'] === 'cancelled' && !empty($reservation['cancellation_reason'])): ?>
                                                    <span style="color: white;" title="<?php echo htmlspecialchars($reservation['cancellation_reason']); ?>">
                                                        <?php echo htmlspecialchars(substr($reservation['cancellation_reason'], 0, 50)) . (strlen($reservation['cancellation_reason']) > 50 ? '...' : ''); ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span style="color: #6c757d;">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="d-flex flex-column gap-1" style="min-width: 200px;">
                                                    <!-- Status Buttons -->
                                                    <div class="d-flex gap-1 mb-2">
                                                        <form method="POST" style="display: inline; flex: 1;">
                                                            <input type="hidden" name="reservation_id" value="<?php echo $reservation['id']; ?>">
                                                            <input type="hidden" name="status" value="pending">
                                                            <button type="submit" name="update_status" 
                                                                    class="btn btn-sm w-100"
                                                                    style="font-size: 11px; padding: 4px 8px; color: white; background: <?php echo $reservation['status'] === 'pending' ? '#ffd700' : '#6c757d'; ?>; border: 1px solid <?php echo $reservation['status'] === 'pending' ? '#ffd700' : '#6c757d'; ?>;">
                                                                <i class="fas fa-clock"></i> Wachtend
                                                            </button>
                                                        </form>
                                                        <form method="POST" style="display: inline; flex: 1;">
                                                            <input type="hidden" name="reservation_id" value="<?php echo $reservation['id']; ?>">
                                                            <input type="hidden" name="status" value="confirmed">
                                                            <button type="submit" name="update_status" 
                                                                    class="btn btn-sm w-100"
                                                                    style="font-size: 11px; padding: 4px 8px; color: white; background: <?php echo $reservation['status'] === 'confirmed' ? '#28a745' : '#6c757d'; ?>; border: 1px solid <?php echo $reservation['status'] === 'confirmed' ? '#28a745' : '#6c757d'; ?>;">
                                                                <i class="fas fa-check"></i> Bevestigd
                                                            </button>
                                                        </form>
                                                        <button type="button" onclick="showCancelForm(<?php echo $reservation['id']; ?>)" 
                                                                class="btn btn-sm w-100"
                                                                style="font-size: 11px; padding: 4px 8px; color: white; background: <?php echo $reservation['status'] === 'cancelled' ? '#dc3545' : '#6c757d'; ?>; border: 1px solid <?php echo $reservation['status'] === 'cancelled' ? '#dc3545' : '#6c757d'; ?>;">
                                                            <i class="fas fa-times"></i> Annuleren
                                                        </button>
                                                    </div>
                                                    
                                                    <!-- Delete Button -->
                                                    <form method="POST" style="display: inline;" onsubmit="return confirm('Weet je zeker dat je deze afspraak wilt verwijderen? Deze actie kan niet ongedaan worden gemaakt.');">
                                                        <input type="hidden" name="reservation_id" value="<?php echo $reservation['id']; ?>">
                                                        <button type="submit" name="delete_reservation" 
                                                                class="btn btn-sm w-100"
                                                                style="font-size: 11px; padding: 4px 8px; color: white; background: #dc3545; border: 1px solid #dc3545;">
                                                            <i class="fas fa-trash"></i> Verwijderen
                                                        </button>
                                                    </form>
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
            <?php endif; ?>
    </div>
</div>

<!-- Modern Cancel Modal -->
<div id="cancelPopup" class="modern-modal-overlay" style="display: none;">
    <div class="modern-modal-container">
        <div class="modern-modal-header">
            <div class="modal-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="modal-title">
                <h4>Afspraak Annuleren</h4>
                <p>Voer een reden in voor de annulering</p>
            </div>
            <button type="button" onclick="hideCancelForm()" class="modal-close-btn">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <form method="POST" id="cancelForm" class="modern-modal-form">
                <input type="hidden" name="reservation_id" id="cancelReservationId">
                <input type="hidden" name="status" value="cancelled">
                
            <div class="form-group">
                <label for="cancellation_reason" class="modern-form-label">
                        <i class="fas fa-comment-alt me-2"></i>Reden voor annulering *
                    </label>
                    <input type="text" id="cancellation_reason" name="cancellation_reason" 
                       class="modern-form-control" 
                       placeholder="Voer de reden voor annulering in..." required>
                    </div>
            
            <div class="form-group">
                <label for="cancellation_reason_detail" class="modern-form-label">
                    <i class="fas fa-info-circle me-2"></i>Extra details (optioneel)
                </label>
                <textarea id="cancellation_reason_detail" name="cancellation_reason_detail" 
                          class="modern-form-control" rows="3" 
                          placeholder="Optionele extra details..."></textarea>
                </div>
            
            <div class="form-note">
                <i class="fas fa-info-circle me-2"></i>
                Deze reden wordt opgeslagen en kan later worden bekeken.
            </div>
            
            <div class="modal-actions">
                <button type="button" onclick="hideCancelForm()" class="btn-cancel">
                    <i class="fas fa-times me-2"></i>Annuleren
                </button>
                <button type="submit" name="update_status" class="btn-confirm">
                    <i class="fas fa-check me-2"></i>Afspraak Annuleren
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Simple function to show cancel form
function showCancelForm(reservationId) {
    // Close any open dropdowns first
    const dropdowns = document.querySelectorAll('.dropdown-menu.show');
    dropdowns.forEach(dropdown => {
        dropdown.classList.remove('show');
    });
    
    // Set the reservation ID
    document.getElementById('cancelReservationId').value = reservationId;
    
    // Clear previous values
    document.getElementById('cancellation_reason').value = '';
    document.getElementById('cancellation_reason_detail').value = '';
    
    // Show the popup
    document.getElementById('cancelPopup').style.display = 'block';
    
    // Focus on input after a short delay
    setTimeout(() => {
        document.getElementById('cancellation_reason').focus();
    }, 100);
}

// Simple function to hide cancel form
function hideCancelForm() {
    document.getElementById('cancelPopup').style.display = 'none';
}

// Handle escape key to close popup
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        const popup = document.getElementById('cancelPopup');
        if (popup && popup.style.display === 'block') {
            hideCancelForm();
        }
    }
});

// Handle form submission
document.addEventListener('DOMContentLoaded', function() {
    const cancelForm = document.getElementById('cancelForm');
    const reasonInput = document.getElementById('cancellation_reason');
    
    if (cancelForm) {
        cancelForm.addEventListener('submit', function(event) {
            if (!reasonInput.value.trim()) {
                event.preventDefault();
                reasonInput.focus();
                reasonInput.style.borderColor = '#dc3545';
                reasonInput.style.backgroundColor = '#ffe6e6';
                setTimeout(() => {
                    reasonInput.style.borderColor = '#ddd';
                    reasonInput.style.backgroundColor = 'white';
                }, 3000);
                alert('Voer een reden in voor de annulering.');
            }
        });
    }
    
    // Clean up any existing modal backdrops on page load
    const existingBackdrops = document.querySelectorAll('.modal-backdrop');
    existingBackdrops.forEach(backdrop => backdrop.remove());
    document.body.classList.remove('modal-open');
    document.body.style.overflow = '';
    document.body.style.paddingRight = '';
});
</script>


<?php include 'includes/admin_footer.php'; ?>
