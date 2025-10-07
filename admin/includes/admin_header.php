<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/config.php';
require_once '../includes/db.php';
require_once '../includes/functions.php';

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../login.php');
    exit();
}

$page_title = isset($page_title) ? $page_title : 'Admin Panel';
include '../includes/header.php';
?>

<link rel="stylesheet" href="../css/admin.css">

<!-- Modern Sidebar -->
<div class="admin-sidebar">
    <div class="sidebar-header">
        <div class="logo-container">
            <img src="../images/omid.jpeg" alt="KapperOmid Logo" class="logo-img">
        </div>
        <h4>KapperOmid Admin</h4>
        <p class="welcome-text">Welkom, <?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
    </div>
    
    <nav class="nav">
        <div class="nav-item">
            <a href="dashboard.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'dashboard.php' ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </div>
        <div class="nav-item">
            <a href="reservations.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'reservations.php' ? 'active' : ''; ?>">
                <i class="fas fa-calendar-alt"></i> Afspraken
            </a>
        </div>
        <div class="nav-item">
            <a href="customers.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'customers.php' ? 'active' : ''; ?>">
                <i class="fas fa-users"></i> Klanten
            </a>
        </div>
        <div class="nav-item">
            <a href="messages.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'messages.php' ? 'active' : ''; ?>">
                <i class="fas fa-envelope"></i> Berichten
            </a>
        </div>
        <div class="nav-item">
            <a href="services.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'services.php' ? 'active' : ''; ?>">
                <i class="fas fa-cut"></i> Diensten
            </a>
        </div>
        <div class="nav-item">
            <a href="coupons.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'coupons.php' ? 'active' : ''; ?>">
                <i class="fas fa-ticket-alt"></i> Coupons
            </a>
        </div>
        <div class="nav-item">
            <a href="settings.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) === 'settings.php' ? 'active' : ''; ?>">
                <i class="fas fa-cog"></i> Instellingen
            </a>
        </div>
        
        <div class="nav-divider"></div>
    </nav>
</div>

<!-- Main Content -->
<div class="admin-content">
