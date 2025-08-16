<!-- Footer -->
    <footer class="footer bg-dark text-custom">
        <div class="container py-5">
            <div class="row g-4">
                <!-- Company Info -->
                <div class="col-lg-4 col-md-6">
                    <div class="footer-widget">
                        <a href="index.php" class="footer-logo d-block mb-4">
                            <img src="images/logo.jpg" alt=" Logo" class="img-fluid" style="max-height: 50px;">
                        </a>
                        <p class="mb-4">Dev3 Solutions is a tech-driven freelancing company specializing in website development, digital marketing, and mobile applications. Founded by recent engineering graduates, we're passionate about delivering innovative digital solutions.</p>
                     <div class="social-links d-flex gap-3">
                        <!-- <a href="#" 
                           class="social-icon d-flex align-items-center justify-content-center" 
                           aria-label="Facebook" 
                           target="_blank" 
                           rel="noopener noreferrer">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" 
                           class="social-icon d-flex align-items-center justify-content-center" 
                           aria-label="Twitter" 
                           target="_blank" 
                           rel="noopener noreferrer">
                            <i class="fab fa-twitter"></i>
                        </a> -->
                        <a href="https://www.instagram.com/dev_3solutions" 
                           class="social-icon d-flex align-items-center justify-content-center" 
                           aria-label="Instagram" 
                           target="_blank" 
                           rel="noopener noreferrer">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://www.linkedin.com/in/siva-rama-krishna-mani-varma-p/" 
                           class="social-icon d-flex align-items-center justify-content-center" 
                           aria-label="LinkedIn" 
                           target="_blank" 
                           rel="noopener noreferrer">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div class="col-lg-2 col-md-6">
                    <div class="footer-widget" >
                        <h4 class="widget-title">Quick Links</h4>
                        <ul class="footer-links list-unstyled" >
                            <li><a  href="index.php">Home</a></li>
                            <li><a href="about.php">About Us</a></li>
                            <li><a href="services.php">Our Services</a></li>
                            <li><a href="projects.php">Our Projects</a></li>
                            <!-- <li><a href="blog.php">Our Blog</a></li> -->
                            <li><a href="contact.php">Contact Us</a></li>
                        </ul>
                    </div>
                </div>
                
                <!-- Our Services -->
                <div class="col-lg-3 col-md-6">
                    <div class="footer-widget">
                        <h4 class="widget-title">Our Services</h4>
                        <ul class="footer-links list-unstyled">
                            <li><a href="services.php#web-development">Website Development</a></li>
                            <li><a href="services.php#mobile-apps">Mobile Applications</a></li>
                            <li><a href="services.php#digital-marketing">Digital Marketing</a></li>
                            <li><a href="services.php#ui-ux">UI/UX Design</a></li>
                            <li><a href="services.php#seo">SEO Optimization</a></li>
                        </ul>
                    </div>
                </div>
                
                <!-- Contact Info -->
                <div class="col-lg-3 col-md-6">
                    <div class="footer-widget">
                        <h4 class="widget-title">Contact Info</h4>
                        <div class="contact-info">
                            <!-- <div class="contact-item d-flex mb-3">
                                <i class="fas fa-map-marker-alt me-3 mt-2"></i>
                                <p>Remote</p>
                            </div> -->
                            <div class="contact-item d-flex mb-3">
                                <i class="fas fa-envelope me-3 mt-1"></i>
                                <a href="mailto:21jr1a43c3@gmail.com">21jr1a43b4@gmail.com</a>
                            </div>
                            <div class="contact-item d-flex">
                                <i class="fas fa-phone-alt me-3 mt-1"></i>
                                <a href="tel:+916304201101">+91 6304201101</a>
                            </div>
                            <div class="contact-item d-flex">
                                <i class="fas fa-mobile-alt me-3 mt-1"></i>
                                <a href="tel:+91 7382927666">+91 7382927666</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Copyright -->
        <div class="copyright py-3 border-top border-secondary">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start">
                        <p class="mb-0">&copy; 2025 dev3 solutions. All Rights Reserved.</p>
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <p class="mb-0">Designed & Developed by <a href="#" class="text-primary">dev3 solutions Team</a></p>
                    </div>
                </div>
            </div>
        </div>
        
    <!-- Back to Top Button -->
    <a href="#" class="back-to-top" aria-label="Back to top"><i class="fas fa-arrow-up"></i></a>

    </footer>
    <script>
// Theme Switcher with PERMANENT storage
document.addEventListener('DOMContentLoaded', function() {
    const themeToggle = document.getElementById('themeToggle');
    const htmlElement = document.documentElement;
    
    // Check for saved theme preference or default to 'light'
    const currentTheme = localStorage.getItem('theme') || 'light';  // ← CHANGED
    htmlElement.setAttribute('data-theme', currentTheme);
    
    themeToggle.addEventListener('click', function() {
        const currentTheme = htmlElement.getAttribute('data-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        
        htmlElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);  // ← CHANGED
    });
});
</script>
    <script>
// Enhanced Theme Switcher with LocalStorage + System Preference Detection
document.addEventListener('DOMContentLoaded', function() {
    const themeToggle = document.getElementById('themeToggle');
    const htmlElement = document.documentElement;
    
    // Function to detect system theme preference
    function getSystemTheme() {
        return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }
    
    // Check for saved theme preference, system preference, or default to 'light'
    const savedTheme = localStorage.getItem('theme');
    const currentTheme = savedTheme || getSystemTheme();
    htmlElement.setAttribute('data-theme', currentTheme);
    
    // Theme toggle functionality
    themeToggle.addEventListener('click', function() {
        const currentTheme = htmlElement.getAttribute('data-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        
        htmlElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        
        // Optional: Add haptic feedback for mobile devices
        if (navigator.vibrate) {
            navigator.vibrate(50);
        }
    });
    
    // Listen for system theme changes (advanced feature)
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function(e) {
        // Only auto-switch if user hasn't manually set a preference
        if (!localStorage.getItem('theme')) {
            const newTheme = e.matches ? 'dark' : 'light';
            htmlElement.setAttribute('data-theme', newTheme);
        }
    });
    
    // Optional: Keyboard accessibility
    themeToggle.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            themeToggle.click();
        }
    });
});
</script>
    
    <!-- Bootstrap JS with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery (necessary for some plugins) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    
    <!-- AOS Animation Library -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <!-- Custom JavaScript -->
    <script src="assets/js/script.js"></script>
    <script src="assets/js/animations.js"></script>
    <script src="assets/js/ar-experience.js"></script>
    <script src="assets/js/particles-config.js"></script>
    <script src="assets/js/theme-switcher.js"></script>
    <script src="assets/js/three-scene.js"></script>
        <script src="assets/js/three-special-effects.js"></script>



</body>
</html>