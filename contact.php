<?php
$page_title = "Contact Us";
require_once 'includes/header.php';
?>

<!-- Link page-specific CSS -->
<link rel="stylesheet" href="css/contact.css">

<!-- Modern Contact Hero Section -->
<div class="contact-hero position-relative overflow-hidden py-4">
    <!-- Modern layered background -->
    <div class="position-absolute top-0 start-0 w-100 h-100" style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); opacity: 0.08;"></div>
    
    <!-- Modern geometric patterns -->
    <div class="position-absolute w-100 h-100" style="background-image: radial-gradient(circle at 1px 1px, rgba(59, 130, 246, 0.15) 1px, transparent 0); background-size: 40px 40px;"></div>
    
    <!-- Blurred circles -->
    <div class="position-absolute" style="top: 10%; left: 5%; width: 300px; height: 300px; background: radial-gradient(circle, rgba(59, 130, 246, 0.1) 0%, transparent 70%); filter: blur(40px);"></div>
    <div class="position-absolute" style="bottom: 10%; right: 5%; width: 250px; height: 250px; background: radial-gradient(circle, rgba(29, 78, 216, 0.1) 0%, transparent 70%); filter: blur(40px);"></div>
    
    <!-- Floating shapes -->
    <div class="position-absolute top-50 start-50 translate-middle" style="z-index: -1;">
        <svg width="300" height="300" viewBox="0 0 200 200">
            <path fill="url(#gradient)" fill-opacity="0.1" d="M 0 50 C 50 0, 150 0, 200 50 C 250 100, 250 150, 200 200 C 150 250, 50 250, 0 200 C -50 150, -50 100, 0 50" />
        </svg>
    </div>
    
    <div class="container position-relative">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <!-- Modern badge -->
                <div class="d-inline-block px-3 py-1 rounded-pill mb-3" style="background: rgba(59, 130, 246, 0.1); backdrop-filter: blur(10px); border: 1px solid rgba(59, 130, 246, 0.2);">
                    <span class="fw-semibold" style="background: linear-gradient(135deg, #60a5fa, #3b82f6); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Get in Touch</span>
                </div>
                
                <!-- Enhanced title -->
                <h1 class="display-5 fw-bold mb-3">
                    <span class="text-gradient" style="background: linear-gradient(135deg, #1e40af, #3b82f6); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                        Let's Connect
                    </span>
                </h1>
                
                <!-- Enhanced subtitle -->
                <p class="lead mb-4" style="color: #64748b; font-size: 1rem; font-weight: 400;">
                    Have questions? We're here to help and would love to hear from you
                </p>
                
                <!-- Contact highlights -->
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="p-3 rounded-4 bg-white shadow-sm contact-card">
                            <i class="fas fa-phone mb-2" style="color: #3b82f6; font-size: 20px;"></i>
                            <h5 class="fw-semibold fs-6">Call Us</h5>
                            <p class="text-muted small mb-0">Mon-Sat: 9AM to 6PM</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded-4 bg-white shadow-sm contact-card">
                            <i class="fas fa-envelope mb-2" style="color: #3b82f6; font-size: 20px;"></i>
                            <h5 class="fw-semibold fs-6">Email Us</h5>
                            <p class="text-muted small mb-0">24/7 online support</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 rounded-4 bg-white shadow-sm contact-card">
                            <i class="fas fa-map-marker-alt mb-2" style="color: #3b82f6; font-size: 20px;"></i>
                            <h5 class="fw-semibold fs-6">Visit Us</h5>
                            <p class="text-muted small mb-0">Find our location</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
        <div class="col-lg-5">
            <div class="contact-info-container backdrop-blur p-4 rounded-4">
                <h4 class="fs-5 mb-4">Contact Information</h4>
                
                <div class="contact-info-item d-flex align-items-center mb-4">
                    <div class="icon-circle me-3">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <h6 class="mb-1 fs-6">Location</h6>
                        <p class="mb-0 text-muted small">123 Salon Street<br>Amsterdam, Netherlands</p>
                    </div>
                </div>

                <div class="contact-info-item d-flex align-items-center mb-4">
                    <div class="icon-circle me-3">
                        <i class="fas fa-phone"></i>
                    </div>
                    <div>
                        <h6 class="mb-1 fs-6">Phone</h6>
                        <p class="mb-0 text-muted small">+31 (0)20 123 4567</p>
                    </div>
                </div>

                <div class="contact-info-item d-flex align-items-center mb-4">
                    <div class="icon-circle me-3">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <h6 class="mb-1 fs-6">Email</h6>
                        <p class="mb-0 text-muted small">info@kapsalon.nl</p>
                    </div>
                </div>

                <div class="contact-info-item d-flex align-items-center">
                    <div class="icon-circle me-3">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <h6 class="mb-1 fs-6">Hours</h6>
                        <p class="mb-0 text-muted small">Mon-Fri: 9:00 AM - 7:00 PM<br>
                        Sat: 9:00 AM - 6:00 PM<br>
                        Sun: Closed</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="contact-form-container backdrop-blur p-4 rounded-4">
                <h4 class="fs-5 mb-4">Send a Message</h4>
                
                <?php if (isset($_SESSION['success_message'])): ?>
                    <div class="alert alert-success-modern alert-dismissible fade show py-2" role="alert">
                        <?php 
                        echo $_SESSION['success_message'];
                        unset($_SESSION['success_message']);
                        ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['error_message'])): ?>
                    <div class="alert alert-danger-modern alert-dismissible fade show py-2" role="alert">
                        <?php 
                        echo $_SESSION['error_message'];
                        unset($_SESSION['error_message']);
                        ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form action="includes/process_contact.php" method="POST" class="needs-validation" novalidate>
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="modern-form-group">
                                <input type="text" class="modern-form-control" id="name" name="name" required>
                                <label for="name" class="modern-form-label">Your Name</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="modern-form-group">
                                <input type="email" class="modern-form-control" id="email" name="email" required>
                                <label for="email" class="modern-form-label">Email Address</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="modern-form-group">
                                <input type="text" class="modern-form-control" id="subject" name="subject" required>
                                <label for="subject" class="modern-form-label">Subject</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="modern-form-group">
                                <textarea class="modern-form-control" id="message" name="message" rows="3" required></textarea>
                                <label for="message" class="modern-form-label">Message</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="modern-button w-100">
                                <span>Send Message</span>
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
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2436.538439416456!2d4.891156315801805!3d52.37326197978931!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x47c609c70ddb087b%3A0x1c0c0c0c0c0c0c0!2sDam%20Square!5e0!3m2!1sen!2snl!4v1625761234567!5m2!1sen!2snl" 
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