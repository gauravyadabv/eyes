<?php require_once 'includes/header.php'; ?>
<!-- PAGE BANNER -->
    <section class="page-banner">
        <div class="container page-banner-inner">
            <h1>Contact Us</h1>
            <div class="breadcrumb">
                <a href="index.html">Home</a>
                <span class="separator"><i class="fas fa-chevron-right"></i></span>
                <span class="current">Contact Us</span>
            </div>
        </div>
    </section>

    <!-- CONTACT FORM & INFO SECTION -->
    <section class="inner-form-section">
        <div class="container">
            <div class="form-grid-layout">
                <!-- Left: Contact Form -->
                <div class="form-card">
                    <h2>Get In Touch</h2>
                    <p class="form-subtitle">Have a query? Message us directly and our team will get back to you shortly.</p>
                    <form action="#" method="POST">
                        <div class="form-row-2">
                            <div class="form-group">
                                <label for="contactName">Full Name <span class="required">*</span></label>
                                <input type="text" id="contactName" name="contactName" class="form-control" placeholder="Enter your full name" required>
                            </div>
                            <div class="form-group">
                                <label for="contactPhone">Phone Number <span class="required">*</span></label>
                                <input type="tel" id="contactPhone" name="contactPhone" class="form-control" placeholder="Enter your phone number" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="contactEmail">Email Address <span class="required">*</span></label>
                            <input type="email" id="contactEmail" name="contactEmail" class="form-control" placeholder="Enter your email address" required>
                        </div>

                        <div class="form-group">
                            <label for="contactSubject">Subject <span class="required">*</span></label>
                            <input type="text" id="contactSubject" name="contactSubject" class="form-control" placeholder="Enter subject of your message" required>
                        </div>

                        <div class="form-group">
                            <label for="contactMessage">Message <span class="required">*</span></label>
                            <textarea id="contactMessage" name="contactMessage" class="form-control" placeholder="Type your message here..." required></textarea>
                        </div>

                        <button type="submit" class="submit-btn-premium">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>

                <!-- Right: Branch Locations Info -->
                <div class="contact-info-sidebar">
                    <!-- Branch 1 -->
                    <div class="info-card-premium">
                        <div class="info-icon">
                            <i class="fas fa-hospital"></i>
                        </div>
                        <div class="info-content">
                            <h4>Asarwa Branch (Main)</h4>
                            <p>Opp. Civil Hospital, Asarwa, Ahmedabad - 380016</p>
                            <span style="font-size: 13px; font-weight: 500; display: block; margin-top: 5px; color: var(--primary);"><i class="fas fa-phone-alt"></i> +91 94273 2225</span>
                        </div>
                    </div>

                    <!-- Branch 2 -->
                    <div class="info-card-premium">
                        <div class="info-icon">
                            <i class="fas fa-hospital"></i>
                        </div>
                        <div class="info-content">
                            <h4>Odhav Branch</h4>
                            <p>Opp. Odhav Fire Station, Odhav, Ahmedabad - 382415</p>
                            <span style="font-size: 13px; font-weight: 500; display: block; margin-top: 5px; color: var(--primary);"><i class="fas fa-phone-alt"></i> +91 94273 2225</span>
                        </div>
                    </div>

                    <!-- Branch 3 -->
                    <div class="info-card-premium">
                        <div class="info-icon">
                            <i class="fas fa-hospital"></i>
                        </div>
                        <div class="info-content">
                            <h4>Naroda Branch</h4>
                            <p>Near Naroda Canal, Naroda, Ahmedabad - 382330</p>
                            <span style="font-size: 13px; font-weight: 500; display: block; margin-top: 5px; color: var(--primary);"><i class="fas fa-phone-alt"></i> +91 94273 2225</span>
                        </div>
                    </div>

                    <!-- Hotline -->
                    <div class="info-card-premium emergency-card">
                        <div class="info-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <div class="info-content">
                            <h4>Emergency Contacts</h4>
                            <p><strong>Hotline:</strong> +91 94273 2225</p>
                            <p><strong>Email:</strong> psmareyehospital@gmail.com</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
<?php require_once 'includes/footer.php'; ?>
