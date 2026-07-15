<?php require_once 'includes/header.php'; ?>
<!-- PAGE BANNER -->
    <section class="page-banner">
        <div class="container page-banner-inner">
            <h1>Career Opportunities</h1>
            <div class="breadcrumb">
                <a href="index.html">Home</a>
                <span class="separator"><i class="fas fa-chevron-right"></i></span>
                <span class="current">Career</span>
            </div>
        </div>
    </section>

    <!-- CAREER INTRO -->
    <section class="career-intro">
        <div class="container">
            <h2>Join Our Dedicated Team</h2>
            <p>At PSMAR HIV/AIDS Eye Hospital, we are on a mission to deliver exceptional, compassionate care to restore and protect sight. We offer a collaborative, innovative work environment where your skills make a difference every day.</p>
        </div>
    </section>

    <!-- OPEN POSITIONS -->
    <section class="jobs-section">
        <div class="container">
            <div class="section-heading">
                <h2>Open Positions</h2>
                <div class="heading-line"></div>
            </div>
            
            <div class="jobs-grid">
                <!-- Job 1 -->
                <div class="job-card">
                    <div class="job-details">
                        <h3>Consultant Ophthalmologist</h3>
                        <div class="job-meta-badges">
                            <span class="job-badge type-full">Full-time</span>
                            <span class="job-badge loc"><i class="fas fa-map-marker-alt"></i> Asarwa Branch</span>
                            <span class="job-badge dept"><i class="fas fa-stethoscope"></i> Medical Dept</span>
                        </div>
                        <p style="color: var(--text-muted); font-size: 14px;">Seeking an experienced Ophthalmologist with M.S. Ophthalmology. Minimum 3 years experience.</p>
                    </div>
                    <a href="#applyForm" class="btn-apply">Apply Now</a>
                </div>

                <!-- Job 2 -->
                <div class="job-card">
                    <div class="job-details">
                        <h3>Clinical Optometrist</h3>
                        <div class="job-meta-badges">
                            <span class="job-badge type-full">Full-time</span>
                            <span class="job-badge loc"><i class="fas fa-map-marker-alt"></i> Odhav Branch</span>
                            <span class="job-badge dept"><i class="fas fa-eye"></i> Clinical Dept</span>
                        </div>
                        <p style="color: var(--text-muted); font-size: 14px;">Seeking qualified Optometrist with B.Optom degree. Experienced in refractive diagnostics.</p>
                    </div>
                    <a href="#applyForm" class="btn-apply">Apply Now</a>
                </div>

                <!-- Job 3 -->
                <div class="job-card">
                    <div class="job-details">
                        <h3>Ophthalmic Resident Nurse</h3>
                        <div class="job-meta-badges">
                            <span class="job-badge type-full">Full-time</span>
                            <span class="job-badge loc"><i class="fas fa-map-marker-alt"></i> Naroda Branch</span>
                            <span class="job-badge dept"><i class="fas fa-user-nurse"></i> Nursing Dept</span>
                        </div>
                        <p style="color: var(--text-muted); font-size: 14px;">Looking for registered nurses with experience in assisting in eye operations and ward care.</p>
                    </div>
                    <a href="#applyForm" class="btn-apply">Apply Now</a>
                </div>

                <!-- Job 4 -->
                <div class="job-card">
                    <div class="job-details">
                        <h3>Clinic Coordinator</h3>
                        <div class="job-meta-badges">
                            <span class="job-badge type-part">Part-time</span>
                            <span class="job-badge loc"><i class="fas fa-map-marker-alt"></i> Asarwa Branch</span>
                            <span class="job-badge dept"><i class="fas fa-user-tie"></i> Admin Dept</span>
                        </div>
                        <p style="color: var(--text-muted); font-size: 14px;">Responsible for managing patient schedules, documentation, and coordination.</p>
                    </div>
                    <a href="#applyForm" class="btn-apply">Apply Now</a>
                </div>
            </div>
        </div>
    </section>

    <!-- APPLICATION FORM -->
    <section class="inner-form-section section-bg-light" id="applyForm">
        <div class="container" style="max-width: 800px;">
            <div class="form-card">
                <h2 style="text-align: center;">Apply for a Position</h2>
                <p class="form-subtitle" style="text-align: center;">Submit your details and upload your CV/Resume to apply.</p>
                <form action="#" method="POST" enctype="multipart/form-data">
                    <div class="form-row-2">
                        <div class="form-group">
                            <label for="appName">Full Name <span class="required">*</span></label>
                            <input type="text" id="appName" name="appName" class="form-control" placeholder="Enter your full name" required>
                        </div>
                        <div class="form-group">
                            <label for="appPhone">Phone Number <span class="required">*</span></label>
                            <input type="tel" id="appPhone" name="appPhone" class="form-control" placeholder="Enter your phone number" required>
                        </div>
                    </div>

                    <div class="form-row-2">
                        <div class="form-group">
                            <label for="appEmail">Email Address <span class="required">*</span></label>
                            <input type="email" id="appEmail" name="appEmail" class="form-control" placeholder="Enter your email" required>
                        </div>
                        <div class="form-group">
                            <label for="appPosition">Position Applied For <span class="required">*</span></label>
                            <select id="appPosition" name="appPosition" class="form-control" required>
                                <option value="Ophthalmologist">Consultant Ophthalmologist</option>
                                <option value="Optometrist">Clinical Optometrist</option>
                                <option value="Nurse">Ophthalmic Resident Nurse</option>
                                <option value="Coordinator">Clinic Coordinator</option>
                                <option value="Other">Other / General Application</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="cvFile">Upload CV / Resume (PDF, DOCX) <span class="required">*</span></label>
                        <input type="file" id="cvFile" name="cvFile" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="appLetter">Short Cover Letter / Message</label>
                        <textarea id="appLetter" name="appLetter" class="form-control" placeholder="Tell us briefly why you want to join our team..."></textarea>
                    </div>

                    <div style="text-align: center; margin-top: 20px;">
                        <button type="submit" class="submit-btn-premium">
                            <i class="fas fa-paper-plane"></i> Submit Application
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    
<?php require_once 'includes/footer.php'; ?>
