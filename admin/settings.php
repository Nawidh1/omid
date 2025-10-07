<?php
$page_title = 'Instellingen';
include 'includes/admin_header.php';

$error_message = '';
$success_message = '';

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    try {
        // Get current user
        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($current_password, $user['password'])) {
            if ($new_password === $confirm_password && strlen($new_password) >= 6) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt->execute([$hashed_password, $_SESSION['user_id']]);
                $success_message = 'Wachtwoord succesvol gewijzigd.';
            } else {
                $error_message = 'Nieuwe wachtwoorden komen niet overeen of zijn te kort (minimaal 6 karakters).';
            }
        } else {
            $error_message = 'Huidige wachtwoord is onjuist.';
        }
    } catch (PDOException $e) {
        error_log("Password change error: " . $e->getMessage());
        $error_message = 'Er is een fout opgetreden bij het wijzigen van het wachtwoord.';
    }
}

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    
    if (!empty($first_name) && !empty($last_name) && !empty($email)) {
        try {
            $stmt = $pdo->prepare("UPDATE users SET first_name = ?, last_name = ?, email = ?, phone = ? WHERE id = ?");
            $stmt->execute([$first_name, $last_name, $email, $phone, $_SESSION['user_id']]);
            $_SESSION['user_name'] = $first_name . ' ' . $last_name;
            $success_message = 'Profiel succesvol bijgewerkt.';
        } catch (PDOException $e) {
            error_log("Profile update error: " . $e->getMessage());
            $error_message = 'Er is een fout opgetreden bij het bijwerken van het profiel.';
        }
    } else {
        $error_message = 'Vul alle verplichte velden in.';
    }
}

// Get current user data
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
} catch (PDOException $e) {
    error_log("User fetch error: " . $e->getMessage());
    $user = null;
}
?>

    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div class="header-left">
                <h1 class="header-title">
                    <i class="fas fa-cog"></i>
                    Instellingen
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

            <div class="row">
            <!-- Profile Settings -->
            <div class="col-lg-6 mb-4">
                <div class="modern-card">
                        <div class="card-header">
                        <h5>Profiel Instellingen</h5>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                            <div class="mb-3">
                                <label for="first_name" class="form-label">Voornaam *</label>
                                <input type="text" class="form-control" id="first_name" name="first_name" value="<?php echo htmlspecialchars($user['first_name'] ?? ''); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="last_name" class="form-label">Achternaam *</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" value="<?php echo htmlspecialchars($user['last_name'] ?? ''); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">E-mail *</label>
                                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Telefoon</label>
                                <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                            </div>
                            <button type="submit" name="update_profile" class="btn btn-outline-primary">
                                <i class="fas fa-save me-2"></i>Profiel Bijwerken
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            <!-- Password Change -->
            <div class="col-lg-6 mb-4">
                <div class="modern-card">
                        <div class="card-header">
                        <h5>Wachtwoord Wijzigen</h5>
                        </div>
                        <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label for="current_password" class="form-label">Huidige Wachtwoord *</label>
                                <input type="password" class="form-control" id="current_password" name="current_password" required>
                            </div>
                            <div class="mb-3">
                                <label for="new_password" class="form-label">Nieuw Wachtwoord *</label>
                                <input type="password" class="form-control" id="new_password" name="new_password" required>
                            </div>
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Bevestig Nieuw Wachtwoord *</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            </div>
                            <button type="submit" name="change_password" class="btn btn-outline-primary">
                                <i class="fas fa-key me-2"></i>Wachtwoord Wijzigen
                            </button>
                        </form>
                    </div>
                    </div>
                </div>
            </div>

        <!-- System Info -->
        <div class="modern-card">
                        <div class="card-header">
                <h5>Systeem Informatie</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                    <div class="col-md-6">
                        <p style="color: rgba(255, 255, 255, 0.8);"><strong>PHP Versie:</strong> <?php echo PHP_VERSION; ?></p>
                        <p style="color: rgba(255, 255, 255, 0.8);"><strong>Server:</strong> <?php echo $_SERVER['SERVER_SOFTWARE'] ?? 'Onbekend'; ?></p>
                                </div>
                    <div class="col-md-6">
                        <p style="color: rgba(255, 255, 255, 0.8);"><strong>Database:</strong> MySQL</p>
                        <p style="color: rgba(255, 255, 255, 0.8);"><strong>Laatste Update:</strong> <?php echo date('d-m-Y H:i:s'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<?php include 'includes/admin_footer.php'; ?>