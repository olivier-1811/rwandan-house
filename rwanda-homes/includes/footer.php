<?php
/**
 * Rwanda Homes - Footer Template
 */
?>
    </div>

    <footer class="bg-dark text-white py-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5>Rwanda Homes</h5>
                    <p>Your trusted platform for finding the perfect home in Rwanda.</p>
                    <div class="social-links">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-linkedin"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo SITE_URL; ?>" class="text-white-50 text-decoration-none">Home</a></li>
                        <li><a href="<?php echo SITE_URL; ?>properties.php" class="text-white-50 text-decoration-none">Browse Properties</a></li>
                        <li><a href="<?php echo SITE_URL; ?>about.php" class="text-white-50 text-decoration-none">About Us</a></li>
                        <li><a href="<?php echo SITE_URL; ?>contact.php" class="text-white-50 text-decoration-none">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Contact Info</h5>
                    <p class="text-white-50">
                        <i class="fas fa-phone"></i> +250 (0) 123 456 789<br>
                        <i class="fas fa-envelope"></i> <?php echo SITE_EMAIL; ?><br>
                        <i class="fas fa-map-marker-alt"></i> Kigali, Rwanda
                    </p>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-12 text-center">
                    <p class="text-white-50 mb-0">&copy; <?php echo date('Y'); ?> Rwanda Homes. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo SITE_URL; ?>assets/js/main.js"></script>
</body>
</html>
