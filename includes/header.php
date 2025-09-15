<?php
session_start();
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - Kapsalon' : 'Kapsalon'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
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
            color: #1e293b;
            transition: all 0.3s ease;
        }

        .navbar-toggler {
            border: none;
            padding: 0.5rem;
            font-size: 1.25rem;
            color: #1e293b;
            transition: all 0.3s ease;
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        .navbar-nav {
            gap: 1rem;
        }

        .nav-link {
            color: #1e293b;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #3b82f6, #60a5fa);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }

        .nav-link:hover,
        .nav-link.active {
            color: #3b82f6;
        }

        /* Responsive Styles */
        @media (max-width: 991.98px) {
            .navbar-collapse {
                background: rgba(255, 255, 255, 0.98);
                padding: 1rem;
                border-radius: 12px;
                margin-top: 1rem;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            }

            .navbar-nav {
                gap: 0.5rem;
            }

            .nav-link {
                padding: 0.75rem 1rem;
                border-radius: 8px;
                background: rgba(59, 130, 246, 0.05);
            }

            .nav-link:hover,
            .nav-link.active {
                background: rgba(59, 130, 246, 0.1);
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
                padding: 0.5rem 0.75rem;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <div class="logo-container">
                    <img src="images/omid.jpeg" alt="Kapsalon Logo" class="logo-img">
                </div>
                <span class="brand-text">Kapsalon</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <i class="fas fa-bars"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page === 'home' ? 'active' : ''; ?>" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page === 'services' ? 'active' : ''; ?>" href="services.php">Diensten</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page === 'reservation' ? 'active' : ''; ?>" href="reservation.php">Afspraak Maken</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo $current_page === 'contact' ? 'active' : ''; ?>" href="contact.php">Contact</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <main> 