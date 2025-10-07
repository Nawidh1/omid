<?php
$page_title = "Contact";
require_once 'includes/header.php';
?>

<!-- Link page-specific CSS -->
<link rel="stylesheet" href="css/contact.css">

<!-- Modern Contact Hero Section -->
<div class="container py-4">
    <!-- Page header -->
    <div class="styled-header text-center py-5 mb-5">
        <div class="header-icon mb-3">
            <i class="fas fa-envelope"></i>
        </div>
        <h1 class="styled-title mb-3">Contact</h1>
        <p class="styled-subtitle mb-4">Neem contact met ons op</p>
        <div class="header-ornament">
            <div class="ornament-line"></div>
            <div class="ornament-diamond"></div>
            <div class="ornament-line"></div>
        </div>
    </div>
    
    <!-- Floating shapes -->
    <div class="position-absolute top-50 start-50 translate-middle" style="z-index: -1; display: none;">
        <svg width="300" height="300" viewBox="0 0 200 200">
            <path fill="url(#gradient)" fill-opacity="0.1" d="M 0 50 C 50 0, 150 0, 200 50 C 250 100, 250 150, 200 200 C 150 250, 50 250, 0 200 C -50 150, -50 100, 0 50" />
        </svg>
    </div>
    
</div>

<svg width="0" height="0" style="position: absolute;">
    <defs>
        <linearGradient id="gradient" x1="0%" y1="0%" x2="100%" y2="100%">
            <stop offset="0%" style="stop-color: #3b82f6;" />
            <stop offset="100%" style="stop-color: #1e40af;" />
        </linearGradient>
    </defs>
</svg>

<div class="container py-5">
    <div class="row justify-content-center g-4">
        <div class="col-lg-4">
            <div class="modern-form-container">
                <h4 class="modern-section-title mb-4">Contactgegevens</h4>
                
                <div class="contact-info-item d-flex align-items-center mb-4">
                    <div class="modern-icon-circle me-3">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <h6 class="modern-info-title mb-1">Locatie</h6>
                        <p class="modern-info-text mb-0">Van der Peijlstraat 32<br>Terneuzen, Nederland</p>
                    </div>
                </div>


                <div class="contact-info-item d-flex align-items-center mb-4">
                    <div class="modern-icon-circle me-3">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <h6 class="modern-info-title mb-1">E-mail</h6>
                        <p class="modern-info-text mb-0">info@kapperomid.nl</p>
                    </div>
                </div>

                <div class="contact-info-item d-flex align-items-center">
                    <div class="modern-icon-circle me-3">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <h6 class="modern-info-title mb-1">Openingstijden</h6>
                        <p class="modern-info-text mb-0">Ma-Vr: 09:00 - 19:00<br>
                        Za: 09:00 - 18:00<br>
                        Zo: Gesloten</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="modern-form-container">
                <?php if (isset($_SESSION['success_message'])): ?>
                    <div class="modern-alert modern-alert-success" role="alert">
                        <?php 
                        echo $_SESSION['success_message'];
                        unset($_SESSION['success_message']);
                        ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['error_message'])): ?>
                    <div class="modern-alert modern-alert-danger" role="alert">
                        <?php 
                        echo $_SESSION['error_message'];
                        unset($_SESSION['error_message']);
                        ?>
                    </div>
                <?php endif; ?>

                <form action="includes/process_contact.php" method="POST" class="needs-validation" novalidate>
                    <div class="row g-4">
                        <div class="col-12">
                            <label class="modern-form-label" for="name">Naam</label>
                            <input type="text" class="modern-form-control" id="name" name="name" required>
                        </div>

                        <div class="col-12">
                            <label class="modern-form-label" for="email">E-mailadres</label>
                            <input type="email" class="modern-form-control" id="email" name="email" required>
                        </div>

                        <div class="col-12">
                            <label class="modern-form-label" for="subject">Onderwerp</label>
                            <input type="text" class="modern-form-control" id="subject" name="subject" required>
                        </div>

                        <div class="col-12">
                            <label class="modern-form-label" for="message">Bericht</label>
                            <textarea class="modern-form-control" id="message" name="message" rows="3" required></textarea>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="modern-button">
                                <span>Verstuur bericht</span>
                                <i class="fas fa-paper-plane ms-2"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="map-section">
    <div class="container-fluid p-0">
        <a class="map-route-btn" href="https://www.google.com/maps/dir/?api=1&destination=Van+der+Peijlstraat+32,+Terneuzen&travelmode=driving" target="_blank" rel="noopener">
            <i class="fas fa-route me-2"></i> Route naar ons
        </a>
        <iframe 
            src="https://www.google.com/maps?q=Van%20der%20Peijlstraat%2032%2C%20Terneuzen&output=embed" 
            width="100%" 
            height="450" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy">
        </iframe>
    </div>
</div>

<script>
// Form validation
(function () {
    'use strict'
    var forms = document.querySelectorAll('.needs-validation')
    Array.prototype.slice.call(forms).forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }
            form.classList.add('was-validated')
        }, false)
    })
})()
</script>

<?php include 'includes/footer.php'; ?>