<?php require_once 'includes/header.php'; ?>
<!-- PAGE BANNER -->
    <section class="page-banner">
        <div class="container page-banner-inner">
            <h1>Book An Appointment</h1>
            <div class="breadcrumb">
                <a href="index.html">Home</a>
                <span class="separator"><i class="fas fa-chevron-right"></i></span>
                <span class="current">Book Appointment</span>
            </div>
        </div>
    </section>

    <!-- FORM SECTION -->
    <section class="inner-form-section">
        <div class="container">
            <div class="form-grid-layout">
                <!-- Appointment Form Card -->
                <div class="form-card">
                    <h2>Schedule Your Visit</h2>
                    <p class="form-subtitle">Fill out the form below to request an eye check-up or expert consultation.</p>
                    <form action="#" method="POST">
                        <div class="form-row-2">
                            <div class="form-group">
                                <label for="fullName">Full Name <span class="required">*</span></label>
                                <input type="text" id="fullName" name="fullName" class="form-control" placeholder="Enter your full name" required>
                            </div>
                            <div class="form-group">
                                <label for="phoneNumber">Phone Number <span class="required">*</span></label>
                                <input type="tel" id="phoneNumber" name="phoneNumber" class="form-control" placeholder="Enter your phone number" required>
                            </div>
                        </div>

                        <div class="form-row-2">
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email address">
                            </div>
                            <div class="form-group">
                                <label for="prefDate">Preferred Date <span class="required">*</span></label>
                                <input type="date" id="prefDate" name="prefDate" class="form-control" required>
                            </div>
                        </div>

                        <div class="form-row-2">
                            <div class="form-group">
                                <label for="prefTime">Preferred Time Slot</label>
                                <select id="prefTime" name="prefTime" class="form-control">
                                    <option value="Morning">Morning Slot (09:00 AM - 12:00 PM)</option>
                                    <option value="Afternoon">Afternoon Slot (12:00 PM - 04:00 PM)</option>
                                    <option value="Evening">Evening Slot (04:00 PM - 08:00 PM)</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="service">Select Service</label>
                                <select id="service" name="service" class="form-control">
                                    <option value="General Checkup">General Eye Check-up</option>
                                    <option value="Cataract">Cataract Services</option>
                                    <option value="Retina">Retina Services</option>
                                    <option value="Glaucoma">Glaucoma Services</option>
                                    <option value="Pediatric">Pediatric Ophthalmology</option>
                                    <option value="Cornea">Cornea Services</option>
                                    <option value="Oculoplasty">Oculoplasty</option>
                                    <option value="Lasik">Lasik & Refractive</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="doctor">Preferred Doctor (Optional)</label>
                            <select id="doctor" name="doctor" class="form-control">
                                <option value="any">Any Available Doctor</option>
                                <option value="Dr Hasmukh Patel">Dr. Hasmukh Patel (M.S. Ophth)</option>
                                <option value="Dr Snehal Patel">Dr. Snehal Patel (M.S. Ophth)</option>
                                <option value="Dr J K Patel">Dr. J. K. Patel (M.S. Ophth)</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="message">Symptoms or Additional Notes</label>
                            <textarea id="message" name="message" class="form-control" placeholder="Tell us briefly about your eye problem..."></textarea>
                        </div>

                        <button type="submit" class="submit-btn-premium">
                            <i class="far fa-calendar-check"></i> Book Appointment Now
                        </button>
                    </form>
                </div>

                <!-- Info Sidebar -->
                <div class="contact-info-sidebar">
                    <!-- Card 1: Emergency -->
                    <div class="info-card-premium emergency-card">
                        <div class="info-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div class="info-content">
                            <h4>24/7 Emergency Hotline</h4>
                            <p>For urgent eye trauma, chemical burns, or sudden loss of vision.</p>
                            <span style="font-size: 18px; font-weight: 700; color: var(--red); display: block; margin-top: 8px;">+91 94273 2225</span>
                        </div>
                    </div>

                    <!-- Card 2: Hours -->
                    <div class="info-card-premium">
                        <div class="info-icon">
                            <i class="far fa-clock"></i>
                        </div>
                        <div class="info-content">
                            <h4>Opening Hours</h4>
                            <p><strong>Monday - Saturday:</strong> 09:00 AM - 08:00 PM</p>
                            <p><strong>Sunday:</strong> 09:00 AM - 01:00 PM</p>
                            <p style="margin-top: 5px; font-size: 13px; color: var(--text-muted);"><i class="fas fa-info-circle"></i> Emergency department open 24/7</p>
                        </div>
                    </div>

                    <!-- Card 3: Address -->
                    <div class="info-card-premium">
                        <div class="info-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="info-content">
                            <h4>Main Clinic Address</h4>
                            <p>Opp. Civil Hospital, Asarwa, Ahmedabad - 380016</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
<?php require_once 'includes/footer.php'; ?>
