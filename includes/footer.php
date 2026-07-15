<?php
// includes/footer.php
?>
    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <!-- Column 1 -->
                <div class="footer-col brand-col">
                    <img src="https://placehold.co/60x60/1b6dbb/FFF?text=Logo" alt="Logo" class="footer-logo">
                    <h3>Ramlal Gholcha Eyes Hospital</h3>
                    <p>Providing vision for all with advanced technology and expert care.</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <!-- Column 2 -->
                <div class="footer-col links-col">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.php"><i class="fas fa-angle-right"></i> Home</a></li>
                        <li><a href="about.php"><i class="fas fa-angle-right"></i> About Us</a></li>
                        <li><a href="services.php"><i class="fas fa-angle-right"></i> Services</a></li>
                        <li><a href="blogs.php"><i class="fas fa-angle-right"></i> Blogs</a></li>
                        <li><a href="career.php"><i class="fas fa-angle-right"></i> Career</a></li>
                        <li><a href="contact.php"><i class="fas fa-angle-right"></i> Contact Us</a></li>
                    </ul>
                </div>

                <!-- Column 3 -->
                <div class="footer-col contact-col">
                    <h4>Contact Us</h4>
                    <ul>
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <strong>Main Branch</strong>
                                <p><?php echo nl2br(htmlspecialchars(getSetting($pdo, 'branch_asarwa'))); ?></p>
                            </div>
                        </li>
                        <li>
                            <i class="fas fa-phone-alt"></i>
                            <p><?php echo htmlspecialchars(getSetting($pdo, 'contact_phone')); ?></p>
                        </li>
                        <li>
                            <i class="fas fa-envelope"></i>
                            <p><?php echo htmlspecialchars(getSetting($pdo, 'contact_email')); ?></p>
                        </li>
                    </ul>
                </div>

                <!-- Column 4 -->
                <div class="footer-col map-col">
                    <h4>Location</h4>
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3671.309489569202!2d72.60416991496813!3d23.049117684939767!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395e84457e5e04df%3A0xc6cba342e4310d65!2sCivil%20Hospital%20Ahmedabad!5e0!3m2!1sen!2sin!4v1652345678901!5m2!1sen!2sin" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="container">
                <p>&copy; <?php echo date('Y'); ?> Ramlal Gholcha Eyes Hospital. All Rights Reserved. Designed by You.</p>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>
