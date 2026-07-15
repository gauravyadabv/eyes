# Ramlal Gholcha Eyes Hospital

A fully responsive, dynamic web application designed for Ramlal Gholcha Eyes Hospital. The project provides an interactive user interface for patients to explore hospital facilities, book appointments, read blogs, and apply for careers. It also features a complete custom administrative dashboard to manage content and site settings seamlessly.

## Features

- **Dynamic User-Facing Pages:**
  - **Home:** Overview of statistics, recent blogs, and services.
  - **About Us & Services:** Detailed insights into hospital infrastructure, OPD, Emergency Care, and Specialties.
  - **Blogs & Careers:** Dynamic rendering of articles and job openings directly from the database.
  - **Booking & Contact:** User-friendly forms for appointment scheduling and general inquiries.
- **Custom Admin Panel:**
  - Secure plain-text authentication.
  - **Dashboard:** At-a-glance overview of appointments, jobs, and site metrics.
  - **Global Settings Manager:** Edit statistics and branch contact details across the site instantly.
  - **Content Management:** Fully functioning CRUD operations for Blogs, Careers, Appointments, and Inquiries.
- **Responsive Aesthetics:**
  - Modern UI with glassmorphism, vibrant gradients, micro-animations, and smooth transitions.
  - Fully mobile, tablet, and desktop responsive using a unified `style.css`.

## Tech Stack

- **Frontend:** HTML5, Vanilla CSS3, Vanilla JavaScript (ES6+).
- **Backend:** PHP 8+ (PDO for secure database interactions).
- **Database:** MySQL / MariaDB.

## Installation & Setup

1. **Clone the repository:**
   ```bash
   git clone https://github.com/gauravyadabv/eyes.git
   cd eyes
   ```
2. **Move to Local Server:**
   Place the project directory into your local web server's root folder (e.g., `htdocs` for XAMPP or `www` for WAMP).
3. **Database Import:**
   - Open phpMyAdmin (usually `http://localhost/phpmyadmin`).
   - Create a new database named `hospital_db`.
   - Import the included `database.sql` file into this new database.
4. **Configuration:**
   - Verify `config.php` has the correct database credentials.
     ```php
     $dbHost = 'localhost';
     $dbName = 'hospital_db';
     $dbUser = 'root';
     $dbPass = '';
     ```
5. **Launch the App:**
   - Navigate to `http://localhost/eyes` in your web browser.
   - Access the admin panel at `http://localhost/eyes/admin` using the default credentials:
     - **Username:** `admin`
     - **Password:** `admin123`

## Development Tasks Completed

- Built responsive multi-page UI architecture.
- Modularized global layouts (`includes/header.php`, `includes/footer.php`).
- Replaced static HTML mockups with dynamic PHP templates.
- Initialized SQL schemas (`users`, `settings`, `jobs`, `blogs`, `appointments`, `inquiries`).
- Implemented comprehensive Admin control dashboard.
