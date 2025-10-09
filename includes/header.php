<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - KapperOmid' : 'KapperOmid'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
    <style>
        /* Enhanced Page Transitions */
        .page-transition {
            opacity: 0;
            transform: translateY(20px) scale(0.98);
            transition: all 600ms cubic-bezier(0.25, 0.46, 0.45, 0.94);
            filter: blur(2px);
        }
        
        .page-transition.is-visible {
            opacity: 1;
            transform: translateY(0) scale(1);
            filter: blur(0);
        }
        
        /* Loading overlay for page transitions */
        .page-loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(0, 0, 0, 0.8), rgba(255, 215, 0, 0.1));
            backdrop-filter: blur(10px);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transition: all 400ms cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        
        .page-loading-overlay.is-active {
            opacity: 1;
            visibility: visible;
        }
        
        /* Modern loading spinner */
        .loading-spinner {
            width: 60px;
            height: 60px;
            border: 4px solid rgba(255, 215, 0, 0.2);
            border-top: 4px solid #ffd700;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            position: relative;
        }
        
        .loading-spinner::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 20px;
            height: 20px;
            background: #ffd700;
            border-radius: 50%;
            transform: translate(-50%, -50%);
            animation: pulse 1.5s ease-in-out infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        @keyframes pulse {
            0%, 100% { transform: translate(-50%, -50%) scale(1); opacity: 1; }
            50% { transform: translate(-50%, -50%) scale(1.2); opacity: 0.7; }
        }
        
        /* Direction-aware transitions */
        .page-transition.slide-left {
            transform: translateX(100px) scale(0.95);
        }
        
        .page-transition.slide-right {
            transform: translateX(-100px) scale(0.95);
        }
        
        .page-transition.slide-up {
            transform: translateY(50px) scale(0.98);
        }
        
        .page-transition.slide-down {
            transform: translateY(-50px) scale(0.98);
        }
        
        /* Smooth entrance animations for content */
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: all 800ms cubic-bezier(0.25, 0.46, 0.45, 0.94);
        }
        
        .animate-on-scroll.is-visible {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Staggered animations for multiple elements */
        .animate-stagger-1 { transition-delay: 100ms; }
        .animate-stagger-2 { transition-delay: 200ms; }
        .animate-stagger-3 { transition-delay: 300ms; }
        .animate-stagger-4 { transition-delay: 400ms; }
        /* Header Styles */
        .navbar {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
            transition: all 0.3s ease;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1030;
        }

        /* Add padding to body to account for fixed header */
        body {
            padding-top: 76px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        /* Remove padding for admin pages */
        body.admin-page {
            padding-top: 0;
        }

        main {
            flex: 1;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .logo-container {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid rgba(59, 130, 246, 0.1);
            transition: all 0.3s ease;
        }

        .logo-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .brand-text {
            font-size: 1.25rem;
            font-weight: 600;
            color: #000000;
            transition: all 0.3s ease;
        }

        .navbar-toggler {
            border: none;
            padding: 0.5rem;
            font-size: 1.25rem;
            color: #000000;
            transition: all 0.3s ease;
            border-radius: 8px;
        }

        .navbar-toggler:hover {
            color: #ffd700;
            background: rgba(255, 107, 53, 0.1);
        }

        .navbar-toggler:focus {
            box-shadow: 0 0 0 3px rgba(255, 107, 53, 0.2);
        }

        .navbar-nav {
            gap: 1rem;
        }

        .nav-link {
            color: #000000;
            font-weight: 600;
            font-size: 1rem;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
            min-width: 100px;
            text-align: center;
            white-space: nowrap;
            display: inline-block;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #ffd700, #ffed4e);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #ffd700;
            font-size: 1rem;
            font-weight: 600;
        }

        /* Responsive Styles */
        @media (max-width: 991.98px) {
            .navbar-collapse {
                background: rgba(255, 255, 255, 0.98);
                padding: 1rem;
                border-radius: 12px;
                margin-top: 1rem;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
                border: 1px solid rgba(0, 0, 0, 0.1);
            }

            .navbar-collapse.show {
                display: block !important;
            }

            .navbar-nav {
                gap: 0.5rem;
            }

            .nav-link {
                padding: 0.75rem 1.5rem;
                border-radius: 8px;
                background: rgba(255, 107, 53, 0.05);
                font-size: 1rem;
                font-weight: 600;
                min-width: 150px;
                width: 100%;
                text-align: center;
                display: block;
                color: #000000 !important;
                transition: all 0.3s ease;
                margin-bottom: 0.5rem;
            }

            .nav-link:hover,
            .nav-link.active {
                background: rgba(255, 107, 53, 0.1);
                color: #ffd700 !important;
                font-size: 1rem;
                font-weight: 500;
            }

            .nav-link::after {
                display: none;
            }
        }

        @media (max-width: 767.98px) {
            body {
                padding-top: 66px;
            }

            .navbar {
                padding: 0.75rem 0;
            }

            .logo-container {
                width: 35px;
                height: 35px;
            }

            .brand-text {
                font-size: 1.1rem;
            }

            .navbar-toggler {
                font-size: 1.1rem;
            }
        }

        @media (max-width: 575.98px) {
            body {
                padding-top: 56px;
            }

            .navbar {
                padding: 0.5rem 0;
            }

            .logo-container {
                width: 30px;
                height: 30px;
            }

            .brand-text {
                font-size: 1rem;
            }

            .navbar-toggler {
                font-size: 1rem;
            }

            .nav-link {
                padding: 0.75rem 1.5rem;
                font-size: 0.9rem;
                font-weight: 500;
                min-width: 120px;
                width: 100%;
                text-align: center;
                display: block;
                background: rgba(255, 107, 53, 0.05);
                color: #1e293b !important;
                margin-bottom: 0.5rem;
            }
            
            .nav-link:hover,
            .nav-link.active {
                font-size: 0.9rem;
                font-weight: 500;
                background: rgba(255, 107, 53, 0.1);
                color: #ffd700 !important;
            }
        }

        /* Dropdown Menu Styling */
        .dropdown-menu {
            border: none;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            padding: 0.5rem 0;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
        }

        .dropdown-item {
            color: #000000;
            padding: 0.5rem 1rem;
            transition: all 0.3s ease;
        }

        .dropdown-item:hover {
            background: rgba(255, 107, 53, 0.1);
            color: #ffd700;
        }

        .dropdown-divider {
            border-color: rgba(255, 107, 53, 0.1);
        }

        /* Mobile dropdown styling */
        @media (max-width: 991.98px) {
            .dropdown-menu {
                position: static !important;
                transform: none !important;
                box-shadow: none;
                background: rgba(255, 107, 53, 0.05);
                border: 1px solid rgba(255, 107, 53, 0.1);
                margin-top: 0.5rem;
                border-radius: 8px;
            }

            .dropdown-item {
                padding: 0.75rem 1.5rem;
                color: #000000;
                border-radius: 0;
            }

            .dropdown-item:hover {
                background: rgba(255, 107, 53, 0.1);
                color: #ffd700;
            }

            .dropdown-item:first-child {
                border-top-left-radius: 8px;
                border-top-right-radius: 8px;
            }

            .dropdown-item:last-child {
                border-bottom-left-radius: 8px;
                border-bottom-right-radius: 8px;
            }
        }
    </style>
    <script>
        // Prevent burger menu from closing when clicking on links
        document.addEventListener('DOMContentLoaded', function() {
            const navbarToggler = document.querySelector('.navbar-toggler');
            const navbarCollapse = document.querySelector('.navbar-collapse');
            const navLinks = document.querySelectorAll('.navbar-nav .nav-link:not(.dropdown-toggle)');
            const dropdownItems = document.querySelectorAll('.dropdown-item');
            
            // Close menu when clicking on regular nav links (not dropdown toggles)
            navLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (navbarCollapse.classList.contains('show')) {
                        navbarToggler.click();
                    }
                });
            });
            
            // Close menu when clicking on dropdown items
            dropdownItems.forEach(item => {
                item.addEventListener('click', function() {
                    if (navbarCollapse.classList.contains('show')) {
                        navbarToggler.click();
                    }
                });
            });
        });
    </script>
</head>
<?php 
// Check if we're in admin directory
$is_admin_page = strpos($_SERVER['REQUEST_URI'], '/admin/') !== false;
?>
<body<?php echo $is_admin_page ? ' class="admin-page"' : ''; ?>>
    <?php 
    // Only show navbar if NOT in admin pages
    if (!$is_admin_page): 
    ?>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <div class="logo-container">
                    <img src="images/omid.jpeg" alt="KapperOmid Logo" class="logo-img">
                </div>
                <span class="brand-text">KapperOmid</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page === 'home' ? 'active' : ''; ?>" href="index.php"><?php echo t('nav_home'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page === 'gallery' ? 'active' : ''; ?>" href="galerij.php"><?php echo t('nav_gallery'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page === 'webshop' ? 'active' : ''; ?>" href="webshop.php"><?php echo t('nav_webshop'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page === 'services' ? 'active' : ''; ?>" href="services.php"><?php echo t('nav_services'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page === 'reservation' ? 'active' : ''; ?>" href="reservation.php"><?php echo t('nav_reservation'); ?></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page === 'contact' ? 'active' : ''; ?>" href="contact.php"><?php echo t('nav_contact'); ?></a>
                    </li>
                    
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <?php if ($_SESSION['user_role'] === 'admin'): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="admin/dashboard.php">
                                    <i class="fas fa-tachometer-alt me-1"></i>Dashboard
                                </a>
                            </li>
                        <?php endif; ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($_SESSION['user_name']); ?>
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="userDropdown">
                                <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user-edit me-2"></i>Profiel</a></li>
                                <?php if ($_SESSION['user_role'] !== 'admin'): ?>
                                    <li><a class="dropdown-item" href="my-reservations.php"><i class="fas fa-calendar-alt me-2"></i>Mijn Afspraken</a></li>
                                    <li><a class="dropdown-item" href="my-coupons.php"><i class="fas fa-ticket-alt me-2"></i>Mijn Coupons</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Uitloggen</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="auth.php">
                                <i class="fas fa-sign-in-alt me-1"></i>Inloggen
                            </a>
                        </li>
                    <?php endif; ?>
                    
                </ul>
            </div>
        </div>
    </nav>
    <?php endif; ?>
    
    <!-- Page Loading Overlay -->
    <div class="page-loading-overlay" id="pageLoadingOverlay">
        <div class="loading-spinner"></div>
    </div>
    
    <main class="page-transition is-visible"> 