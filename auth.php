<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

$error_message = '';
$success_message = '';
$mode = $_GET['mode'] ?? 'login'; // 'login' or 'register'

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_role'] === 'admin') {
        header('Location: admin/dashboard.php');
    } else {
        header('Location: index.php');
    }
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'login') {
        // Login logic
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        if (empty($email) || empty($password)) {
            $error_message = 'Vul alle velden in.';
        } else {
            try {
                $stmt = $pdo->prepare("SELECT id, email, password, first_name, last_name, role, is_active FROM users WHERE email = ?");
                $stmt->execute([$email]);
                $user = $stmt->fetch();
                
                if ($user && password_verify($password, $user['password'])) {
                    if (!$user['is_active']) {
                        $error_message = 'Uw account is gedeactiveerd. Neem contact op met de beheerder.';
                    } else {
                        // Login successful
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['user_email'] = $user['email'];
                        $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
                        $_SESSION['user_role'] = $user['role'];
                        
                        // Redirect based on role
                        if ($user['role'] === 'admin') {
                            header('Location: admin/dashboard.php');
                        } else {
                            header('Location: index.php');
                        }
                        exit();
                    }
                } else {
                    $error_message = 'Ongeldige inloggegevens.';
                }
            } catch (PDOException $e) {
                error_log("Login error: " . $e->getMessage());
                $error_message = 'Er is een fout opgetreden. Probeer het later opnieuw.';
            }
        }
    } elseif ($action === 'register') {
        // Registration logic
        $first_name = trim($_POST['first_name'] ?? '');
        $last_name = trim($_POST['last_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        
        // Validation
        if (empty($first_name) || empty($last_name) || empty($email) || empty($password) || empty($confirm_password)) {
            $error_message = 'Vul alle verplichte velden in.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error_message = 'Voer een geldig e-mailadres in.';
        } elseif (strlen($password) < 6) {
            $error_message = 'Wachtwoord moet minimaal 6 karakters bevatten.';
        } elseif ($password !== $confirm_password) {
            $error_message = 'Wachtwoorden komen niet overeen.';
        } else {
            try {
                // Check if email already exists
                $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
                $stmt->execute([$email]);
                
                if ($stmt->fetch()) {
                    $error_message = 'Dit e-mailadres is al geregistreerd.';
                } else {
                    // Hash password
                    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                    
                    // Insert new user
                    $stmt = $pdo->prepare("INSERT INTO users (first_name, last_name, email, phone, password, role) VALUES (?, ?, ?, ?, ?, 'customer')");
                    $stmt->execute([$first_name, $last_name, $email, $phone, $hashed_password]);
                    
                    $success_message = 'Account succesvol aangemaakt! U kunt nu inloggen.';
                    $mode = 'login'; // Switch to login mode after successful registration
                    
                    // Clear form data
                    $first_name = $last_name = $email = $phone = '';
                }
            } catch (PDOException $e) {
                error_log("Registration error: " . $e->getMessage());
                $error_message = 'Er is een fout opgetreden. Probeer het later opnieuw.';
            }
        }
    }
}

$page_title = $mode === 'login' ? 'Inloggen' : 'Registreren';
$current_page = 'auth';
include 'includes/header.php';
?>

<style>
/* Hide only sidebar elements, keep navbar */
.admin-sidebar,
.sidebar,
.sidebar-nav,
.sidebar-menu {
    display: none !important;
}

/* Modern animated background design */
body {
    background: linear-gradient(135deg, #000000 0%, #1a1a1a 50%, #000000 100%);
    position: relative;
    overflow-x: hidden;
}

/* Animated gradient waves */
body::before {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: 
        radial-gradient(ellipse at 20% 20%, rgba(255, 215, 0, 0.15) 0%, transparent 50%),
        radial-gradient(ellipse at 80% 80%, rgba(255, 215, 0, 0.1) 0%, transparent 50%),
        radial-gradient(ellipse at 40% 60%, rgba(255, 215, 0, 0.08) 0%, transparent 50%);
    animation: waveMove 12s ease-in-out infinite;
    z-index: -2;
}

/* Floating particles */
body::after {
    content: '';
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: 
        radial-gradient(2px 2px at 20px 30px, rgba(255, 215, 0, 0.8), transparent),
        radial-gradient(2px 2px at 40px 70px, rgba(255, 215, 0, 0.6), transparent),
        radial-gradient(1px 1px at 90px 40px, rgba(255, 215, 0, 0.9), transparent),
        radial-gradient(1px 1px at 130px 80px, rgba(255, 215, 0, 0.7), transparent),
        radial-gradient(2px 2px at 160px 30px, rgba(255, 215, 0, 0.5), transparent),
        radial-gradient(1px 1px at 200px 60px, rgba(255, 215, 0, 0.8), transparent),
        radial-gradient(2px 2px at 250px 20px, rgba(255, 215, 0, 0.6), transparent),
        radial-gradient(1px 1px at 300px 90px, rgba(255, 215, 0, 0.9), transparent);
    background-repeat: repeat;
    background-size: 350px 350px;
    animation: particleFloat 20s linear infinite;
    z-index: -1;
}

/* Additional floating elements */
.auth-container::before {
    content: '';
    position: absolute;
    top: 10%;
    left: 10%;
    width: 100px;
    height: 100px;
    background: radial-gradient(circle, rgba(255, 215, 0, 0.1) 0%, transparent 70%);
    border-radius: 50%;
    animation: float1 8s ease-in-out infinite;
    z-index: 0;
}

.auth-container::after {
    content: '';
    position: absolute;
    top: 60%;
    right: 15%;
    width: 150px;
    height: 150px;
    background: radial-gradient(circle, rgba(255, 215, 0, 0.08) 0%, transparent 70%);
    border-radius: 50%;
    animation: float2 10s ease-in-out infinite;
    z-index: 0;
}

@keyframes waveMove {
    0%, 100% { 
        transform: translateX(0) translateY(0) rotate(0deg);
        opacity: 0.8;
    }
    25% { 
        transform: translateX(-20px) translateY(-10px) rotate(1deg);
        opacity: 0.6;
    }
    50% { 
        transform: translateX(20px) translateY(-20px) rotate(-1deg);
        opacity: 0.9;
    }
    75% { 
        transform: translateX(-10px) translateY(10px) rotate(0.5deg);
        opacity: 0.7;
    }
}

@keyframes particleFloat {
    0% { 
        transform: translateY(0) translateX(0);
    }
    25% { 
        transform: translateY(-20px) translateX(10px);
    }
    50% { 
        transform: translateY(-40px) translateX(-10px);
    }
    75% { 
        transform: translateY(-20px) translateX(5px);
    }
    100% { 
        transform: translateY(0) translateX(0);
    }
}

@keyframes float1 {
    0%, 100% { 
        transform: translateY(0) scale(1);
        opacity: 0.3;
    }
    50% { 
        transform: translateY(-30px) scale(1.2);
        opacity: 0.6;
    }
}

@keyframes float2 {
    0%, 100% { 
        transform: translateY(0) scale(1);
        opacity: 0.2;
    }
    50% { 
        transform: translateY(40px) scale(0.8);
        opacity: 0.5;
    }
}

/* Ensure proper scrolling on auth page */
html, body {
    height: auto !important;
    overflow-x: hidden;
    overflow-y: auto;
}

.auth-container {
    min-height: calc(100vh - 76px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem 0;
    overflow-y: auto;
    position: relative;
    z-index: 1;
}

.auth-card {
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(25px);
    -webkit-backdrop-filter: blur(25px);
    border: 1px solid rgba(255, 215, 0, 0.4);
    border-radius: 24px;
    box-shadow: 
        0 32px 64px rgba(0, 0, 0, 0.5),
        0 0 0 1px rgba(255, 215, 0, 0.3),
        inset 0 2px 0 rgba(255, 255, 255, 0.3),
        0 0 40px rgba(255, 215, 0, 0.15),
        0 8px 32px rgba(0, 0, 0, 0.2);
    overflow: hidden;
    position: relative;
    z-index: 2;
    transform: perspective(1000px) rotateX(2deg);
    transition: all 0.3s ease;
}

.auth-card:hover {
    transform: perspective(1000px) rotateX(0deg) translateY(-5px);
    box-shadow: 
        0 40px 80px rgba(0, 0, 0, 0.6),
        0 0 0 1px rgba(255, 215, 0, 0.4),
        inset 0 2px 0 rgba(255, 255, 255, 0.3),
        0 0 50px rgba(255, 215, 0, 0.2),
        0 12px 40px rgba(0, 0, 0, 0.3);
}

.auth-header {
    background: linear-gradient(135deg, #ffd700 0%, #b8860b 100%);
    color: white;
    padding: 1rem;
    text-align: center;
}

.auth-header h2 {
    margin: 0;
    font-weight: 700;
    font-size: 1.25rem;
}

.auth-header p {
    margin: 0.25rem 0 0 0;
    opacity: 0.9;
    font-size: 0.9rem;
}

.auth-tabs {
    display: flex;
    background: #f8fafc;
    border-bottom: 1px solid #e5e7eb;
}

.auth-tab {
    flex: 1;
    padding: 0.75rem;
    text-align: center;
    background: none;
    border: none;
    color: #6b7280;
    font-weight: 500;
    transition: all 0.3s ease;
    cursor: pointer;
    font-size: 0.9rem;
}

.auth-tab.active {
    background: white;
    color: #ffd700;
    border-bottom: 3px solid #ffd700;
}

.auth-tab:hover {
    background: #f1f5f9;
    color: #ffd700;
}

.auth-content {
    padding: 1rem;
}

.auth-form {
    display: none;
}

.auth-form.active {
    display: block;
}

.form-floating {
    margin-bottom: 0.5rem;
}

.form-floating input {
    border-radius: 8px;
    border: 2px solid #e5e7eb;
    transition: all 0.3s ease;
    padding: 0.75rem 1rem;
    font-size: 0.9rem;
}

.form-floating input:focus {
    border-color: #ffd700;
    box-shadow: 0 0 0 0.2rem rgba(255, 215, 0, 0.25);
}

.btn-auth {
    background: linear-gradient(135deg, #ffd700 0%, #b8860b 100%);
    border: none;
    border-radius: 8px;
    padding: 0.5rem 1.5rem;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(255, 215, 0, 0.3);
    font-size: 0.9rem;
}

.btn-auth:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(255, 215, 0, 0.4);
}

</style>

<div class="auth-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6 col-xl-5">
            <div class="card auth-card">
                <div class="auth-header">
                    <div class="logo-container mx-auto mb-1" style="width: 40px; height: 40px;">
                        <img src="images/omid.jpeg" alt="KapperOmid Logo" class="logo-img" style="border-radius: 50%;">
                    </div>
                    <h2>Welkom bij KapperOmid</h2>
                    <p>Log in of maak een account aan</p>
                </div>

                <div class="auth-tabs">
                    <button class="auth-tab <?php echo $mode === 'login' ? 'active' : ''; ?>" onclick="switchMode('login')">
                        <i class="fas fa-sign-in-alt me-2"></i>Inloggen
                    </button>
                    <button class="auth-tab <?php echo $mode === 'register' ? 'active' : ''; ?>" onclick="switchMode('register')">
                        <i class="fas fa-user-plus me-2"></i>Registreren
                    </button>
                </div>

                <div class="auth-content">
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

                    <!-- Login Form -->
                    <form method="POST" action="" class="auth-form <?php echo $mode === 'login' ? 'active' : ''; ?>" id="loginForm">
                        <input type="hidden" name="action" value="login">
                        
                        <div class="form-floating">
                            <input type="email" class="form-control" id="loginEmail" name="email" 
                                   value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
                            <label for="loginEmail">E-mailadres</label>
                        </div>

                        <div class="form-floating">
                            <input type="password" class="form-control" id="loginPassword" name="password" required>
                            <label for="loginPassword">Wachtwoord</label>
                        </div>

                        <button type="submit" class="btn btn-auth w-100">
                            <i class="fas fa-sign-in-alt me-2"></i>Inloggen
                        </button>
                    </form>

                    <!-- Register Form -->
                    <form method="POST" action="" class="auth-form <?php echo $mode === 'register' ? 'active' : ''; ?>" id="registerForm">
                        <input type="hidden" name="action" value="register">
                        
                        <div class="row g-2">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="firstName" name="first_name" 
                                           value="<?php echo htmlspecialchars($first_name ?? ''); ?>" required>
                                    <label for="firstName">Voornaam</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="lastName" name="last_name" 
                                           value="<?php echo htmlspecialchars($last_name ?? ''); ?>" required>
                                    <label for="lastName">Achternaam</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-floating">
                            <input type="email" class="form-control" id="registerEmail" name="email" 
                                   value="<?php echo htmlspecialchars($email ?? ''); ?>" required>
                            <label for="registerEmail">E-mailadres</label>
                        </div>

                        <div class="form-floating">
                            <input type="tel" class="form-control" id="phone" name="phone" 
                                   value="<?php echo htmlspecialchars($phone ?? ''); ?>">
                            <label for="phone">Telefoonnummer (optioneel)</label>
                        </div>

                        <div class="form-floating">
                            <input type="password" class="form-control" id="registerPassword" name="password" required>
                            <label for="registerPassword">Wachtwoord</label>
                        </div>

                        <div class="form-floating">
                            <input type="password" class="form-control" id="confirmPassword" name="confirm_password" required>
                            <label for="confirmPassword">Wachtwoord bevestigen</label>
                        </div>

                        <button type="submit" class="btn btn-auth w-100">
                            <i class="fas fa-user-plus me-2"></i>Account aanmaken
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
function switchMode(mode) {
    // Update URL
    const url = new URL(window.location);
    url.searchParams.set('mode', mode);
    window.history.pushState({}, '', url);
    
    // Update tabs
    document.querySelectorAll('.auth-tab').forEach(tab => {
        tab.classList.remove('active');
    });
    document.querySelector(`[onclick="switchMode('${mode}')"]`).classList.add('active');
    
    // Update forms
    document.querySelectorAll('.auth-form').forEach(form => {
        form.classList.remove('active');
    });
    document.getElementById(mode + 'Form').classList.add('active');
    
    // Clear messages
    document.querySelectorAll('.alert').forEach(alert => {
        alert.remove();
    });
}

// Password confirmation validation
document.getElementById('confirmPassword').addEventListener('input', function() {
    const password = document.getElementById('registerPassword').value;
    const confirmPassword = this.value;
    
    if (confirmPassword && password !== confirmPassword) {
        this.setCustomValidity('Wachtwoorden komen niet overeen');
    } else {
        this.setCustomValidity('');
    }
});

// Auto-focus on active form
document.addEventListener('DOMContentLoaded', function() {
    const activeForm = document.querySelector('.auth-form.active');
    if (activeForm) {
        const firstInput = activeForm.querySelector('input');
        if (firstInput) {
            firstInput.focus();
        }
    }
});
</script>

<!-- Footer removed from auth page -->
</body>
</html>
