    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    (function() {
        const main = document.querySelector('main.page-transition');
        const loadingOverlay = document.getElementById('pageLoadingOverlay');
        let isNavigating = false;
        
        // Enhanced page transition system
        function showLoadingOverlay() {
            if (loadingOverlay) {
                loadingOverlay.classList.add('is-active');
            }
        }
        
        function hideLoadingOverlay() {
            if (loadingOverlay) {
                loadingOverlay.classList.remove('is-active');
            }
        }
        
        function getTransitionDirection(currentPath, targetPath) {
            // Simple logic to determine transition direction based on navigation
            const currentPage = currentPath.split('/').pop().split('.')[0];
            const targetPage = targetPath.split('/').pop().split('.')[0];
            
            // Define page hierarchy for direction-aware transitions
            const pageOrder = ['index', 'galerij', 'webshop', 'services', 'reservation', 'contact'];
            const currentIndex = pageOrder.indexOf(currentPage);
            const targetIndex = pageOrder.indexOf(targetPage);
            
            if (currentIndex === -1 || targetIndex === -1) return 'slide-up';
            
            if (targetIndex > currentIndex) return 'slide-left';
            if (targetIndex < currentIndex) return 'slide-right';
            return 'slide-up';
        }
        
        function animatePageExit(direction) {
            if (!main) return Promise.resolve();
            
            return new Promise((resolve) => {
                // Add direction class for exit animation
                main.classList.add(direction);
                main.classList.remove('is-visible');
                
                // Show loading overlay
                showLoadingOverlay();
                
                setTimeout(resolve, 300);
            });
        }
        
        function animatePageEnter() {
            if (!main) return;
            
            // Remove all direction classes
            main.classList.remove('slide-left', 'slide-right', 'slide-up', 'slide-down');
            
            // Trigger entrance animation
            requestAnimationFrame(() => {
                main.classList.add('is-visible');
                hideLoadingOverlay();
            });
        }
        
        // Initialize page on load
        if (main) {
            window.addEventListener('pageshow', function() {
                animatePageEnter();
                initializeScrollAnimations();
            });
        }
        
        // Enhanced navigation handling (only for main site, not admin pages)
        if (!window.location.pathname.includes('/admin/')) {
            document.addEventListener('click', function(e) {
                if (isNavigating) {
                    e.preventDefault();
                    return;
                }
                
                const link = e.target.closest('a');
                if (!link) return;
                
                const href = link.getAttribute('href');
                if (!href || href.startsWith('#') || link.target === '_blank' || 
                    href.startsWith('mailto:') || href.startsWith('tel:') || 
                    href.indexOf('javascript:') === 0) return;
                
                // Don't animate for same page
                if (href === window.location.pathname) return;
                
                e.preventDefault();
                isNavigating = true;
                
                // Get transition direction
                const direction = getTransitionDirection(window.location.pathname, href);
                
                // Animate exit
                animatePageExit(direction).then(() => {
                    window.location.href = href;
                });
            }, true);
        }
        
        // Scroll-triggered animations
        function initializeScrollAnimations() {
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                    }
                });
            }, observerOptions);
            
            // Observe all elements with animate-on-scroll class
            document.querySelectorAll('.animate-on-scroll').forEach(el => {
                observer.observe(el);
            });
        }
        
        // Smooth scroll for anchor links
        document.addEventListener('click', function(e) {
            const link = e.target.closest('a[href^="#"]');
            if (!link) return;
            
            const targetId = link.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);
            
            if (targetElement) {
                e.preventDefault();
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
        
        // Add loading state to forms
        document.addEventListener('submit', function(e) {
            const form = e.target;
            if (form.tagName === 'FORM' && !form.classList.contains('no-loading')) {
                const submitBtn = form.querySelector('button[type="submit"], input[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Bezig...';
                }
            }
        });
        
    })();
    </script>

<footer class="footer">
    <div class="container">
        <div class="row g-4">
            <!-- Salon Info -->
            <div class="col-lg-4 col-md-6">
                <div class="footer-info">
                    <h3><i class="fas fa-cut me-2"></i>KapperOmid</h3>
                    <p class="mt-3">KapperOmid Zit Je Altijd Goed</p>
                    <div class="social-links mt-4">
                        <a href="#" class="social-link" aria-label="Snapchat"><i class="fab fa-snapchat-ghost"></i></a>
                        <a href="#" class="social-link" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link" aria-label="TikTok"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6">
                <div class="footer-links">
                    <h4><?php echo t('foot_quick'); ?></h4>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="services.php"><?php echo t('nav_services'); ?></a></li>
                        <li><a href="reservation.php"><?php echo t('nav_reservation'); ?></a></li>
                        <li><a href="contact.php"><?php echo t('nav_contact'); ?></a></li>
                    </ul>
                </div>
            </div>

            <!-- Services -->
            <div class="col-lg-2 col-md-6">
                <div class="footer-links">
                    <h4><?php echo t('foot_services'); ?></h4>
                    <ul>
                        <li><a href="services.php#haircut">Knippen</a></li>
                        <li><a href="services.php#coloring">Kleuren</a></li>
                        <li><a href="services.php#styling">Styling</a></li>
                        <li><a href="services.php#treatment">Behandeling</a></li>
                    </ul>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="col-lg-4 col-md-6">
                <div class="footer-contact">
                    <h4><?php echo t('foot_contact'); ?></h4>
                    <p><i class="fas fa-map-marker-alt me-2"></i>Van der Peijlstraat 32, Terneuzen, Nederland</p>
                    <p><i class="fas fa-envelope me-2"></i>info@kapperomid.nl</p>
                    <p><i class="fas fa-clock me-2"></i>Ma - Za: 9:00 - 19:00</p>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom mt-5">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <p class="mb-0">&copy; <?php echo date('Y'); ?> KapperOmid. Alle rechten voorbehouden.</p>
                </div>
            </div>
        </div>
    </div>
</footer>
</main>
</body>
</html> 