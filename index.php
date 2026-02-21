<?php
// index.php - Homepage for MediCore HMS
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCore | Hospital Management System</title>
    <!-- Font Awesome 6 (free) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }

        body {
            background-color: #f4f7fc;
            color: #1e2a41;
            line-height: 1.5;
        }

        /* container */
        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 32px;
        }

        /* header / navbar */
        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 0;
            flex-wrap: wrap;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo i {
            font-size: 2rem;
            color: #0066b4;
            background: white;
            padding: 8px;
            border-radius: 14px;
            box-shadow: 0 10px 20px -8px rgba(0,102,180,0.2);
        }

        .logo span {
            font-weight: 700;
            font-size: 1.7rem;
            letter-spacing: -0.5px;
            color: #0b2b4a;
        }

        .nav-links {
            display: flex;
            gap: 36px;
            font-weight: 500;
            color: #2c3e5c;
        }

        .nav-links a {
            text-decoration: none;
            color: inherit;
            transition: color 0.2s;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: #0066b4;
        }

        .auth-buttons {
            display: flex;
            gap: 12px;
        }

        .btn-outline {
            background: transparent;
            border: 1.5px solid #cbd5e1;
            padding: 10px 22px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 0.95rem;
            color: #1e2a41;
            cursor: pointer;
            transition: 0.2s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-outline:hover {
            border-color: #0066b4;
            color: #0066b4;
        }

        .btn-primary {
            background: #0066b4;
            border: none;
            padding: 10px 26px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 0.95rem;
            color: white;
            cursor: pointer;
            box-shadow: 0 8px 16px -6px rgba(0,102,180,0.4);
            transition: background 0.2s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary:hover {
            background: #004b8f;
            color: white;
        }

        /* HERO SECTION */
        .hero {
            display: flex;
            align-items: center;
            gap: 40px;
            margin: 30px 0 70px 0;
            flex-wrap: wrap;
        }

        .hero-content {
            flex: 1 1 400px;
        }

        .hero-content .badge {
            background: #d9ebff;
            color: #0066b4;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 6px 16px;
            border-radius: 40px;
            display: inline-block;
            margin-bottom: 20px;
            letter-spacing: 0.3px;
        }

        .hero-content h1 {
            font-size: 3.2rem;
            font-weight: 800;
            line-height: 1.2;
            color: #0a1c32;
            margin-bottom: 20px;
        }

        .hero-content h1 span {
            color: #0066b4;
            border-bottom: 4px solid rgba(0,102,180,0.15);
        }

        .hero-content p {
            font-size: 1.2rem;
            color: #364d6b;
            max-width: 550px;
            margin-bottom: 30px;
        }

        .hero-stats {
            display: flex;
            gap: 40px;
            margin-top: 30px;
        }

        .stat-item h3 {
            font-size: 2rem;
            font-weight: 700;
            color: #0b2b4a;
        }

        .stat-item p {
            font-size: 1rem;
            color: #5f6f8a;
            margin: 0;
        }

        .hero-image {
            flex: 1 1 400px;
            background: linear-gradient(145deg, #e5f0fc, #ffffff);
            border-radius: 40px;
            padding: 30px 30px 0 30px;
            box-shadow: 0 30px 40px -20px rgba(0,40,80,0.25);
            text-align: center;
        }

        .hero-image img {
            max-width: 100%;
            height: auto;
            border-radius: 20px 20px 0 0;
            box-shadow: 0 -10px 25px rgba(0,0,0,0.03);
        }

        .image-placeholder {
            background: #b6d6ff;
            border-radius: 24px;
            height: 280px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #0066b4;
            font-size: 6rem;
            background-image: radial-gradient(circle at 20px 20px, #ffffff20 2px, transparent 2px), 
            linear-gradient(to right, #f0f7ff, #d4e8ff);
            background-size: 40px 40px, 100%;
            border: 2px dashed #a0c6f0;
        }

        /* features section */
        .section-title {
            text-align: center;
            margin: 70px 0 40px;
        }

        .section-title h2 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #0b2b4a;
        }

        .section-title p {
            color: #546e8a;
            font-size: 1.2rem;
            max-width: 650px;
            margin: 12px auto 0;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 30px;
            margin: 40px 0 20px;
        }

        .feature-card {
            background: white;
            border-radius: 28px;
            padding: 32px 22px;
            box-shadow: 0 15px 30px -12px rgba(0,0,0,0.05);
            transition: transform 0.2s, box-shadow 0.2s;
            border: 1px solid rgba(0,102,180,0.08);
        }

        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 30px 35px -14px rgba(0,102,180,0.15);
        }

        .feature-icon {
            background: #e8f1fd;
            width: 60px;
            height: 60px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            color: #0066b4;
            margin-bottom: 24px;
        }

        .feature-card h3 {
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .feature-card p {
            color: #4b5e7a;
        }

        /* services / management cards */
        .services-row {
            display: flex;
            flex-wrap: wrap;
            gap: 24px;
            margin: 60px 0;
        }

        .service-card {
            background: white;
            flex: 1 1 260px;
            border-radius: 30px;
            padding: 26px;
            box-shadow: 0 12px 24px -12px rgba(0,44,88,0.08);
            border: 1px solid #eef4fa;
            transition: all 0.2s;
        }

        .service-card:hover {
            background: #f6faff;
            border-color: #b5d2f0;
        }

        .service-card i {
            font-size: 2.4rem;
            color: #0066b4;
            margin-bottom: 18px;
        }

        .service-card h4 {
            font-size: 1.5rem;
            font-weight: 650;
            margin-bottom: 10px;
        }

        .service-card p {
            color: #476183;
            margin-bottom: 20px;
        }

        .service-link {
            text-decoration: none;
            font-weight: 600;
            color: #0066b4;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .service-link i {
            font-size: 0.9rem;
            margin: 0;
        }

        /* CTA banner */
        .cta-banner {
            background: #0a1f33;
            color: white;
            border-radius: 48px;
            padding: 60px 48px;
            margin: 70px 0;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            background-image: radial-gradient(circle at 100% 0%, #2b4e73 0%, #0a1f33 60%);
        }

        .cta-text h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .cta-text p {
            font-size: 1.2rem;
            color: #bbd6f5;
            max-width: 500px;
        }

        .cta-btn {
            background: white;
            color: #0a1f33;
            border: none;
            padding: 16px 48px;
            border-radius: 60px;
            font-weight: 700;
            font-size: 1.2rem;
            cursor: pointer;
            transition: 0.2s;
            box-shadow: 0 15px 25px -8px rgba(0,0,0,0.3);
            text-decoration: none;
            display: inline-block;
        }

        .cta-btn:hover {
            background: #e3f0ff;
            transform: scale(1.02);
            color: #0a1f33;
        }

        /* footer */
        .footer {
            background: white;
            border-radius: 40px 40px 0 0;
            padding: 48px 0 24px;
            margin-top: 50px;
            box-shadow: 0 -10px 30px -10px rgba(0,0,0,0.02);
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1.5fr;
            gap: 30px;
            margin-bottom: 48px;
        }

        .footer-col p {
            color: #456184;
            margin: 20px 0 20px;
            max-width: 260px;
        }

        .social-icons i {
            font-size: 1.4rem;
            margin-right: 18px;
            color: #2f5275;
            transition: color 0.2s;
            cursor: pointer;
        }

        .social-icons i:hover {
            color: #0066b4;
        }

        .footer-col h5 {
            font-size: 1.2rem;
            margin-bottom: 24px;
            color: #0b2b4a;
        }

        .footer-col ul {
            list-style: none;
        }

        .footer-col li {
            margin-bottom: 14px;
        }

        .footer-col a {
            text-decoration: none;
            color: #456184;
            transition: color 0.2s;
        }

        .footer-col a:hover {
            color: #0066b4;
        }

        .newsletter-input {
            display: flex;
            background: #f1f6fd;
            border-radius: 60px;
            padding: 6px 6px 6px 20px;
            margin-top: 16px;
        }

        .newsletter-input input {
            border: none;
            background: transparent;
            padding: 12px 0;
            flex: 1;
            outline: none;
            font-size: 1rem;
        }

        .newsletter-input button {
            background: #0066b4;
            border: none;
            border-radius: 50px;
            padding: 12px 24px;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .newsletter-input button:hover {
            background: #004b8f;
        }

        .copyright {
            text-align: center;
            padding-top: 32px;
            color: #6b84a2;
            border-top: 1px solid #dde7f2;
        }

        /* responsive touches */
        @media (max-width: 800px) {
            .navbar {
                flex-direction: column;
                gap: 20px;
            }
            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
                gap: 22px;
            }
            .hero {
                flex-direction: column-reverse;
            }
            .footer-grid {
                grid-template-columns: 1fr 1fr;
            }
        }

        @media (max-width: 500px) {
            .footer-grid {
                grid-template-columns: 1fr;
            }
        }
        /* small tweaks */
        .hero-image .image-placeholder i {
            opacity: 0.9;
            background: white;
            padding: 22px;
            border-radius: 60px;
            box-shadow: 0 20px 30px -10px #a0c0e8;
        }
        .user-name {
            color: #0066b4;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- header -->
        <nav class="navbar">
            <div class="logo">
                <i class="fas fa-hospital-user"></i>
                <span>MediCore</span>
            </div>
            <div class="nav-links">
                <a href="index.php" class="active">Home</a>
                <a href="departments.php">Departments</a>
                <a href="services.php">Services</a>
                <a href="doctors.php">Doctors</a>
                <a href="appointments.php">Appointments</a>
                <a href="contact.php">Contact</a>
            </div>
            <div class="auth-buttons">
                <?php if(isLoggedIn()): ?>
                    <span class="user-name me-3"><i class="fas fa-user-circle"></i> <?php echo $_SESSION['user_name']; ?></span>
                    <a href="dashboard.php" class="btn-outline">Dashboard</a>
                    <a href="logout.php" class="btn-primary">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn-outline">Log in</a>
                    <a href="register.php" class="btn-primary">Get started</a>
                <?php endif; ?>
            </div>
        </nav>

        <!-- hero -->
        <section class="hero">
            <div class="hero-content">
                <span class="badge"><i class="fas fa-shield-heart" style="margin-right: 6px;"></i>TRUSTED BY 200+ HOSPITALS</span>
                <h1>Integrated <span>hospital</span> management, elevated care</h1>
                <p>Streamline patient records, appointments, staff, and billing — all in one intelligent platform built for modern healthcare.</p>
                <div class="hero-stats">
                    <div class="stat-item">
                        <h3>45k+</h3>
                        <p>patients</p>
                    </div>
                    <div class="stat-item">
                        <h3>98%</h3>
                        <p>faster scheduling</p>
                    </div>
                    <div class="stat-item">
                        <h3>24/7</h3>
                        <p>support</p>
                    </div>
                </div>
            </div>
            <div class="hero-image">
                <div class="image-placeholder">
                    <i class="fas fa-notes-medical"></i>  
                </div>
                <p style="margin: 15px 0 10px; font-weight: 500; color:#1e3c5a;"><i class="fas fa-chart-line" style="color:#0066b4;"></i> live dashboard · integrated modules</p>
            </div>
        </section>

        <!-- featured capabilities -->
        <div class="section-title">
            <h2>Complete control, zero chaos</h2>
            <p>Everything you need to run a hospital efficiently — from admission to discharge and beyond.</p>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-calendar-check"></i></div>
                <h3>Smart scheduling</h3>
                <p>Appointments, operation theatre, staff shifts — all synchronized in real time.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-file-invoice"></i></div>
                <h3>EHR & records</h3>
                <p>Secure, searchable electronic health records with instant access for authorized staff.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-capsules"></i></div>
                <h3>Pharmacy & inventory</h3>
                <p>Track stock, expiry, and automate reordering across departments.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="fas fa-coins"></i></div>
                <h3>Billing & insurance</h3>
                <p>Integrated claims, transparent invoices, and multiple payment gateways.</p>
            </div>
        </div>

        <!-- management modules (more specific) -->
        <div class="services-row">
            <div class="service-card">
                <i class="fas fa-user-doctor"></i>
                <h4>Doctor portal</h4>
                <p>View schedules, e-prescribe, access patient history, and collaborate.</p>
                <a href="doctors.php" class="service-link">learn more <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="service-card">
                <i class="fas fa-bed-pulse"></i>
                <h4>Ward management</h4>
                <p>Bed occupancy, transfers, discharge planning with real-time updates.</p>
                <a href="departments.php" class="service-link">learn more <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="service-card">
                <i class="fas fa-flask"></i>
                <h4>Lab integration</h4>
                <p>Automated orders, results pushed to records, abnormal flag alerts.</p>
                <a href="services.php" class="service-link">learn more <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="service-card">
                <i class="fas fa-credit-card"></i>
                <h4>Finance suite</h4>
                <p>Revenue cycle, payroll, insurance claims in one compliance-ready module.</p>
                <a href="billing.php" class="service-link">learn more <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>

        <!-- call to action -->
        <div class="cta-banner">
            <div class="cta-text">
                <h2>See MediCore in action</h2>
                <p>Join a live demo with our team — ask questions, see real use cases, and get a tailored walkthrough.</p>
            </div>
            <a href="contact.php" class="cta-btn">Book a demo →</a>
        </div>

        <!-- footer -->
        <footer class="footer">
            <div class="footer-grid">
                <div class="footer-col">
                    <div class="logo" style="margin-bottom: 0;">
                        <i class="fas fa-hospital-user" style="font-size: 1.8rem;"></i>
                        <span style="font-size: 1.5rem;">MediCore</span>
                    </div>
                    <p>Modern, secure, and intuitive hospital management system used by leading healthcare institutions.</p>
                    <div class="social-icons">
                        <i class="fab fa-linkedin"></i>
                        <i class="fab fa-x-twitter"></i>
                        <i class="fab fa-facebook"></i>
                        <i class="fab fa-instagram"></i>
                    </div>
                </div>
                <div class="footer-col">
                    <h5>Platform</h5>
                    <ul>
                        <li><a href="departments.php">Departments</a></li>
                        <li><a href="services.php">Services</a></li>
                        <li><a href="doctors.php">Doctors</a></li>
                        <li><a href="appointments.php">Appointments</a></li>
                        <li><a href="billing.php">Billing</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h5>Company</h5>
                    <ul>
                        <li><a href="about.php">About</a></li>
                        <li><a href="careers.php">Careers</a></li>
                        <li><a href="contact.php">Contact</a></li>
                        <li><a href="partners.php">Partners</a></li>
                        <li><a href="compliance.php">Compliance</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h5>Subscribe for updates</h5>
                    <p>Product news, healthcare trends, and resources.</p>
                    <div class="newsletter-input">
                        <input type="email" placeholder="Email address">
                        <button>Subscribe</button>
                    </div>
                </div>
            </div>
            <div class="copyright">
                © 2025 MediCore Health Systems. All rights reserved. | HIPAA ready · GDPR compliant
            </div>
        </footer>
    </div>
    <!-- small spacer -->
    <div style="height: 20px;"></div>
</body>
</html>