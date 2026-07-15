<?php
require_once 'includes/header.php';

$stats_patients = getSetting($pdo, 'stats_patients', '64,000+');
$stats_success = getSetting($pdo, 'stats_success', '97%');
$stats_doctors = getSetting($pdo, 'stats_doctors', '120+');
$stats_awards = getSetting($pdo, 'stats_awards', '45+');

$blogs = $pdo->query("SELECT * FROM blogs ORDER BY created_at DESC LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);
?>

    <!-- HERO SLIDER -->
    <section class="hero">
        <div class="hero-image">
            <img src="https://images.unsplash.com/photo-1587351021759-3e566d6af7e0?q=80&w=2072&auto=format&fit=crop" alt="Hospital Building">
        </div>
        <button class="slider-arrow prev-arrow"><i class="fas fa-chevron-left"></i></button>
        <button class="slider-arrow next-arrow"><i class="fas fa-chevron-right"></i></button>
    </section>

    <!-- WELCOME SECTION -->
    <section class="welcome-section section-bg-light">
        <div class="container welcome-inner">
            <div class="welcome-content">
                <h2>Welcome to Ramlal Gholcha Eyes Hospital</h2>
                <p>It is with great pleasure that we introduce you to Ramlal Gholcha Eyes Hospital, a dedicated center for comprehensive eye care. Established in 2012, Ramlal Gholcha Eyes Hospital is equipped with the latest state-of-the-art technology and a team of highly experienced ophthalmologists.</p>
                <p>We are committed to providing the highest quality of eye care services with compassion and dedication. Your vision is our mission.</p>
                <a href="about.php" class="read-more">Read More</a>
            </div>
            <div class="welcome-image">
                <img src="https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?q=80&w=2053&auto=format&fit=crop" alt="Hospital Building Exterior">
            </div>
        </div>
    </section>

    <!-- OPD & EMERGENCY CARE -->
    <section class="opd-emergency-section section-bg-light">
        <div class="container">
            <div class="section-heading">
                <h2>OPD & Emergency Care</h2>
                <div class="heading-line"></div>
                <p>Comprehensive care available for scheduled visits and urgent needs.</p>
            </div>
            
            <div class="services-dual-grid">
                <!-- OPD Card -->
                <div class="service-feature-card">
                    <div class="service-image">
                        <img src="https://images.unsplash.com/photo-1579684385127-1ef15d508118?q=80&w=2000&auto=format&fit=crop" alt="OPD Services">
                        <div class="service-badge bg-primary">OPD Services</div>
                    </div>
                    <div class="service-content">
                        <h3>Outpatient Department (OPD)</h3>
                        <p>Our OPD is equipped with advanced diagnostic tools to provide thorough eye examinations, consultations, and routine check-ups with expert ophthalmologists.</p>
                        <ul class="service-list">
                            <li><i class="fas fa-check-circle"></i> Routine Eye Check-ups</li>
                            <li><i class="fas fa-check-circle"></i> Expert Consultations</li>
                            <li><i class="fas fa-check-circle"></i> Advanced Diagnostics</li>
                        </ul>
                        <div class="card-actions">
                            <a href="appointment.php" class="btn-primary"><i class="far fa-calendar-check"></i> Book Appointment</a>
                        </div>
                    </div>
                </div>

                <!-- Emergency Card -->
                <div class="service-feature-card emergency">
                    <div class="service-image">
                        <img src="https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?q=80&w=2000&auto=format&fit=crop" alt="Emergency Services">
                        <div class="service-badge bg-red">24/7 Emergency</div>
                    </div>
                    <div class="service-content">
                        <h3>24/7 Eye Emergency Care</h3>
                        <p>Eye emergencies require immediate attention. Our dedicated emergency team is available round the clock to treat trauma, sudden vision loss, and severe infections.</p>
                        <ul class="service-list">
                            <li><i class="fas fa-check-circle"></i> Immediate Trauma Care</li>
                            <li><i class="fas fa-check-circle"></i> Chemical Burns & Injuries</li>
                            <li><i class="fas fa-check-circle"></i> Sudden Vision Changes</li>
                        </ul>
                        <div class="card-actions">
                            <a href="#" class="btn-danger"><i class="fas fa-phone-alt"></i> Call Emergency</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- STATS -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-box bg-green">
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                    <div class="stat-info">
                        <h3><?php echo htmlspecialchars($stats_patients); ?></h3>
                        <p>Happy Patients</p>
                    </div>
                </div>
                <div class="stat-box bg-red">
                    <div class="stat-icon"><i class="fas fa-chart-line"></i></div>
                    <div class="stat-info">
                        <h3><?php echo htmlspecialchars($stats_success); ?></h3>
                        <p>Success Rate</p>
                    </div>
                </div>
                <div class="stat-box bg-blue">
                    <div class="stat-icon"><i class="fas fa-user-md"></i></div>
                    <div class="stat-info">
                        <h3><?php echo htmlspecialchars($stats_doctors); ?></h3>
                        <p>Expert Doctors</p>
                    </div>
                </div>
                <div class="stat-box bg-purple">
                    <div class="stat-icon"><i class="fas fa-procedures"></i></div>
                    <div class="stat-info">
                        <h3><?php echo htmlspecialchars($stats_awards); ?></h3>
                        <p>Awards</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- WHY CHOOSE US -->
    <section class="why-choose-us">
        <div class="container">
            <div class="section-heading">
                <h2>Why Choose Us</h2>
                <div class="heading-line"></div>
            </div>
            <div class="why-grid">
                <div class="why-item">
                    <div class="why-icon-box"><i class="fas fa-hospital"></i></div>
                    <span>State-of-the-art facility</span>
                </div>
                <div class="why-item">
                    <div class="why-icon-box"><i class="fas fa-user-md"></i></div>
                    <span>Expert doctors</span>
                </div>
                <div class="why-item">
                    <div class="why-icon-box"><i class="fas fa-microscope"></i></div>
                    <span>Advanced Technology</span>
                </div>
                <div class="why-item">
                    <div class="why-icon-box"><i class="fas fa-hand-holding-medical"></i></div>
                    <span>Comprehensive Care</span>
                </div>
                <div class="why-item">
                    <div class="why-icon-box"><i class="fas fa-rupee-sign"></i></div>
                    <span>Affordable Price</span>
                </div>
                <div class="why-item">
                    <div class="why-icon-box"><i class="far fa-calendar-check"></i></div>
                    <span>Easy Appointment</span>
                </div>
            </div>
        </div>
    </section>

    <!-- OUR SPECIALTIES -->
    <section class="specialties-section section-bg-light">
        <div class="container">
            <div class="section-heading">
                <h2>Our Specialties</h2>
                <div class="heading-line"></div>
                <p>We offer a wide range of specialized eye care services.</p>
            </div>
            <div class="specialties-grid">
                <!-- Item 1 -->
                <div class="specialty-card">
                    <img src="https://images.unsplash.com/photo-1579684385127-1ef15d508118?q=80&w=800&auto=format&fit=crop" alt="Cataract">
                    <div class="specialty-title">
                        <h4>Cataract Services</h4>
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
                <!-- Item 2 -->
                <div class="specialty-card">
                    <img src="https://images.unsplash.com/photo-1581594693702-fbdc51b2763b?q=80&w=800&auto=format&fit=crop" alt="Retina">
                    <div class="specialty-title">
                        <h4>Retina Services</h4>
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
                <!-- Item 3 -->
                <div class="specialty-card">
                    <img src="https://images.unsplash.com/photo-1576091160550-2173ff9e5eb2?q=80&w=800&auto=format&fit=crop" alt="Glaucoma">
                    <div class="specialty-title">
                        <h4>Glaucoma Services</h4>
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
                <!-- Item 4 -->
                <div class="specialty-card">
                    <img src="https://images.unsplash.com/photo-1582719508461-905c673771fd?q=80&w=800&auto=format&fit=crop" alt="Pediatric">
                    <div class="specialty-title">
                        <h4>Pediatric Ophthalmology</h4>
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
                <!-- Item 5 -->
                <div class="specialty-card">
                    <img src="https://images.unsplash.com/photo-1629909613654-28e377c37b09?q=80&w=800&auto=format&fit=crop" alt="Cornea">
                    <div class="specialty-title">
                        <h4>Cornea Services</h4>
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
                <!-- Item 6 -->
                <div class="specialty-card">
                    <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?q=80&w=800&auto=format&fit=crop" alt="Oculoplasty">
                    <div class="specialty-title">
                        <h4>Oculoplasty</h4>
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
                <!-- Item 7 -->
                <div class="specialty-card">
                    <img src="https://images.unsplash.com/photo-1530497610245-94d3c16cda28?q=80&w=800&auto=format&fit=crop" alt="Lasik">
                    <div class="specialty-title">
                        <h4>Lasik & Refractive</h4>
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
                <!-- Item 8 -->
                <div class="specialty-card">
                    <img src="https://images.unsplash.com/photo-1509822929063-6b6cfc2b429e?q=80&w=800&auto=format&fit=crop" alt="Optical">
                    <div class="specialty-title">
                        <h4>Optical Services</h4>
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
            </div>
            <div class="view-all-center">
                <a href="services.php" class="view-all-btn">View All</a>
            </div>
        </div>
    </section>

    <!-- OUR DOCTORS -->
    <section class="doctors-section">
        <div class="container">
            <div class="section-heading">
                <h2>Our Doctors</h2>
                <div class="heading-line"></div>
            </div>
            <div class="doctors-grid">
                <!-- Doc 1 -->
                <div class="doctor-profile">
                    <div class="doc-image">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Doctor 1">
                    </div>
                    <div class="doc-info">
                        <h4>Dr. Hasmukhbhai Patel</h4>
                        <p>M.S. (Ophthal)</p>
                    </div>
                </div>
                <!-- Doc 2 -->
                <div class="doctor-profile">
                    <div class="doc-image">
                        <img src="https://randomuser.me/api/portraits/men/45.jpg" alt="Doctor 2">
                    </div>
                    <div class="doc-info">
                        <h4>Dr. Alpeshbhai Patel</h4>
                        <p>M.S. (Ophthal)</p>
                    </div>
                </div>
                <!-- Doc 3 -->
                <div class="doctor-profile">
                    <div class="doc-image">
                        <img src="https://randomuser.me/api/portraits/men/60.jpg" alt="Doctor 3">
                    </div>
                    <div class="doc-info">
                        <h4>Dr. J. K. Patel</h4>
                        <p>M.S. (Ophthal)</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- BLOG & NEWS -->
    <section class="blog-section">
        <div class="container">
            <div class="section-heading">
                <h2>Blog & News</h2>
                <div class="heading-line"></div>
            </div>
            <div class="blog-grid">
                <?php if(count($blogs) > 0): ?>
                    <?php foreach($blogs as $blog): ?>
                    <div class="blog-card">
                        <img src="<?php echo htmlspecialchars($blog['image']); ?>" alt="Blog">
                        <div class="blog-content">
                            <div class="blog-meta">
                                <span><i class="far fa-calendar-alt"></i> <?php echo htmlspecialchars($blog['date']); ?></span>
                                <span><i class="far fa-user"></i> <?php echo htmlspecialchars($blog['author']); ?></span>
                            </div>
                            <h3><?php echo htmlspecialchars($blog['title']); ?></h3>
                            <a href="blogs.php" class="read-more-btn">Read More <i class="fas fa-long-arrow-alt-right"></i></a>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="text-align:center; grid-column: 1 / -1;">No blogs found. Add some from the admin panel!</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS -->
    <section class="testimonial-section section-bg-light">
        <div class="container">
            <div class="section-heading">
                <h2>What Our Patients Say</h2>
                <div class="heading-line"></div>
            </div>
            
            <div class="google-rating">
                <div class="g-score">
                    <h3>4.9</h3>
                    <div class="stars">
                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                    </div>
                </div>
                <p>Based on 1,500+ reviews</p>
                <img src="https://upload.wikimedia.org/wikipedia/commons/5/53/Google_%22G%22_Logo.svg" alt="Google" width="30">
            </div>

            <div class="testimonial-grid">
                <!-- Review 1 -->
                <div class="review-card">
                    <div class="reviewer-info">
                        <img src="https://randomuser.me/api/portraits/men/76.jpg" alt="User">
                        <div>
                            <h4>Ramesh Patel</h4>
                            <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        </div>
                    </div>
                    <p class="review-text">"The doctors and staff are very cooperative. Best eye hospital in Ahmedabad. Got my mother's cataract surgery done here and the experience was flawless."</p>
                    <div class="review-footer">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/5/53/Google_%22G%22_Logo.svg" alt="Google" width="16">
                        <span>Posted on Google</span>
                    </div>
                </div>
                <!-- Review 2 -->
                <div class="review-card">
                    <div class="reviewer-info">
                        <img src="https://randomuser.me/api/portraits/women/65.jpg" alt="User">
                        <div>
                            <h4>Sneha Desai</h4>
                            <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        </div>
                    </div>
                    <p class="review-text">"State of the art facility with very clean environment. Dr. Hasmukhbhai is very experienced and explains everything nicely. Highly recommended."</p>
                    <div class="review-footer">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/5/53/Google_%22G%22_Logo.svg" alt="Google" width="16">
                        <span>Posted on Google</span>
                    </div>
                </div>
                <!-- Review 3 -->
                <div class="review-card">
                    <div class="reviewer-info">
                        <img src="https://randomuser.me/api/portraits/men/22.jpg" alt="User">
                        <div>
                            <h4>Ketan Shah</h4>
                            <div class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                        </div>
                    </div>
                    <p class="review-text">"Very affordable and best quality treatment. I visited for my Lasik surgery and I am very happy with the results. Thank you team Ramlal Gholcha."</p>
                    <div class="review-footer">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/5/53/Google_%22G%22_Logo.svg" alt="Google" width="16">
                        <span>Posted on Google</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php require_once 'includes/footer.php'; ?>
