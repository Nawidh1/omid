    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    (function() {
        const main = document.querySelector('main.page-transition');
        if (main) {
            window.addEventListener('pageshow', function() {
                requestAnimationFrame(function(){
                    main.classList.add('is-visible');
                });
            });
        }

        // Fade out on navigation (only for main site, not admin pages)
        if (!window.location.pathname.includes('/admin/')) {
            document.addEventListener('click', function(e) {
                const link = e.target.closest('a');
                if (!link) return;
                const href = link.getAttribute('href');
                if (!href || href.startsWith('#') || link.target === '_blank' || href.startsWith('mailto:') || href.startsWith('tel:')) return;
                if (href.indexOf('javascript:') === 0) return;
                
                // Prevent double clicks
                if (link.dataset.navigating === 'true') {
                    e.preventDefault();
                    return;
                }
                
                // Mark as navigating to prevent double clicks
                link.dataset.navigating = 'true';
                
                e.preventDefault();
                if (main) {
                    main.classList.remove('is-visible');
                    setTimeout(function(){ 
                        window.location.href = href;
                    }, 200);
                } else {
                    window.location.href = href;
                }
            }, true);
        }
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