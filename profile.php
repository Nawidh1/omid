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

// Get current user data
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    
    if (!$user) {
        header('Location: logout.php');
        exit();
    }
    
    
} catch (PDOException $e) {
    error_log("Profile error: " . $e->getMessage());
    $error_message = 'Er is een fout opgetreden bij het ophalen van uw gegevens.';
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validation
    if (empty($first_name) || empty($last_name)) {
        $error_message = 'Voornaam en achternaam zijn verplicht.';
    } elseif (!empty($new_password)) {
        // Password change requested
        if (empty($current_password)) {
            $error_message = 'Huidig wachtwoord is verplicht om het wachtwoord te wijzigen.';
        } elseif (!password_verify($current_password, $user['password'])) {
            $error_message = 'Huidig wachtwoord is onjuist.';
        } elseif (strlen($new_password) < 6) {
            $error_message = 'Nieuw wachtwoord moet minimaal 6 karakters bevatten.';
        } elseif ($new_password !== $confirm_password) {
            $error_message = 'Nieuwe wachtwoorden komen niet overeen.';
        } else {
            // Update with new password
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            try {
                $stmt = $pdo->prepare("UPDATE users SET first_name = ?, last_name = ?, phone = ?, password = ? WHERE id = ?");
                $stmt->execute([$first_name, $last_name, $phone, $hashed_password, $_SESSION['user_id']]);
                $success_message = 'Profiel succesvol bijgewerkt!';
                
                // Update session
                $_SESSION['user_name'] = $first_name . ' ' . $last_name;
                
                // Refresh user data
                $user['first_name'] = $first_name;
                $user['last_name'] = $last_name;
                $user['phone'] = $phone;
            } catch (PDOException $e) {
                error_log("Profile update error: " . $e->getMessage());
                $error_message = 'Er is een fout opgetreden bij het bijwerken van uw profiel.';
            }
        }
    } else {
        // Update without password change
        try {
            $stmt = $pdo->prepare("UPDATE users SET first_name = ?, last_name = ?, phone = ? WHERE id = ?");
            $stmt->execute([$first_name, $last_name, $phone, $_SESSION['user_id']]);
            $success_message = 'Profiel succesvol bijgewerkt!';
            
            // Update session
            $_SESSION['user_name'] = $first_name . ' ' . $last_name;
            
            // Refresh user data
            $user['first_name'] = $first_name;
            $user['last_name'] = $last_name;
            $user['phone'] = $phone;
        } catch (PDOException $e) {
            error_log("Profile update error: " . $e->getMessage());
            $error_message = 'Er is een fout opgetreden bij het bijwerken van uw profiel.';
        }
    }
}

$page_title = 'Mijn Profiel';
$current_page = 'profile';
include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-lg border-0">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <div class="logo-container mx-auto mb-3" style="width: 60px; height: 60px;">
                            <img src="images/omid.jpeg" alt="KapperOmid Logo" class="logo-img">
                        </div>
                        <h2 class="fw-bold text-dark">Mijn Profiel</h2>
                        <p class="text-muted">Beheer uw accountgegevens</p>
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

                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="first_name" class="form-label">Voornaam *</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-user"></i>
                                    </span>
                                    <input type="text" class="form-control" id="first_name" name="first_name" 
                                           value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="last_name" class="form-label">Achternaam *</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-user"></i>
                                    </span>
                                    <input type="text" class="form-control" id="last_name" name="last_name" 
                                           value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">E-mailadres</label>
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <input type="email" class="form-control" id="email" 
                                       value="<?php echo htmlspecialchars($user['email']); ?>" readonly>
                            </div>
                            <div class="form-text">E-mailadres kan niet worden gewijzigd</div>
                        </div>

                        <div class="col-12">
                            <label for="phone" class="modern-form-label">Telefoonnummer</label>
                            <input type="tel" class="modern-form-control" id="phone" name="phone" 
                                   value="<?php echo htmlspecialchars($user['phone']); ?>">
                        </div>

                        <div class="col-12">
                            <label for="role" class="modern-form-label">Account Type</label>
                            <input type="text" class="modern-form-control" 
                                   value="<?php echo ucfirst($user['role']); ?>" readonly>
                        </div>

                        <hr class="my-4">
                        <h5 class="mb-3">Wachtwoord wijzigen (optioneel)</h5>

                        <div class="col-12">
                            <label for="current_password" class="modern-form-label">Huidig wachtwoord</label>
                            <input type="password" class="modern-form-control" id="current_password" name="current_password">
                        </div>

                        <div class="col-12">
                            <label for="new_password" class="modern-form-label">Nieuw wachtwoord</label>
                            <input type="password" class="modern-form-control" id="new_password" name="new_password">
                            <div class="form-note">
                                <i class="fas fa-info-circle me-2"></i>
                                Minimaal 6 karakters
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="confirm_password" class="modern-form-label">Nieuw wachtwoord bevestigen</label>
                            <input type="password" class="modern-form-control" id="confirm_password" name="confirm_password">
                        </div>

                        <div class="col-12">
                            <div class="modal-actions">
                                <a href="index.php" class="btn-cancel">
                                    <i class="fas fa-times me-2"></i>Annuleren
                                </a>
                                <button type="submit" class="btn-confirm">
                                    <i class="fas fa-save me-2"></i>Opslaan
                                </button>
                            </div>
                        </div>
                    </form>

                    
                    <hr class="my-4">
                    
                    <div class="text-center">
                        <small class="text-muted">
                            Account aangemaakt op: <?php echo date('d-m-Y H:i', strtotime($user['created_at'])); ?>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
