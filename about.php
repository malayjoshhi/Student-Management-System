<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us | EduManage</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header class="header">
    <nav class="navbar">
        <div class="logo">
            <i class='bx bxs-graduation'></i>
            EduManage
        </div>

        <ul class="nav-links" id="navLinks">
            <li><a href="index.php">Home</a></li>
            <li><a href="about.php">About</a></li>
            <li><a href="index.php#features">Features</a></li>
            <li><a href="contact.php">Contact</a></li>
            <li><a href="#" class="login-btn">Login</a></li>
        </ul>

        <div class="menu-icon" id="menuIcon">
            <i class='bx bx-menu'></i>
        </div>
    </nav>
</header>

<section class="hero">
    <div class="hero-content">
        <span class="tagline">About EduManage</span>
        <h1>Making Student Management Simple, Smart and Reliable</h1>
        <p>
            EduManage is a modern Student Management System designed for schools,
            colleges, coaching centres and training institutes. It helps manage
            student records, courses, attendance, performance reports and daily
            academic activities in one organized platform.
        </p>

        <div class="hero-buttons">
            <a href="contact.php" class="btn primary-btn">Contact Us</a>
            <a href="index.php#features" class="btn secondary-btn">View Features</a>
        </div>
    </div>

    <div class="hero-image">
        <img src="https://images.unsplash.com/photo-1523580846011-d3a5bc25702b?auto=format&fit=crop&w=900&q=80" alt="About student management">
    </div>
</section>

<section class="features">
    <div class="section-title">
        <span>Our Purpose</span>
        <h2>Why We Built This System</h2>
    </div>

    <div class="feature-grid">
        <div class="feature-card">
            <i class='bx bx-time-five'></i>
            <h3>Save Time</h3>
            <p>
                Reduce manual paperwork and manage student records quickly through
                a simple digital system.
            </p>
        </div>

        <div class="feature-card">
            <i class='bx bx-data'></i>
            <h3>Organize Data</h3>
            <p>
                Keep student, course, attendance and academic records stored safely
                in a structured MySQL database.
            </p>
        </div>

        <div class="feature-card">
            <i class='bx bx-line-chart'></i>
            <h3>Improve Decisions</h3>
            <p>
                Help teachers and administrators track student performance and make
                better academic decisions.
            </p>
        </div>
    </div>
</section>

<section class="testimonials">
    <div class="section-title">
        <span>Our Values</span>
        <h2>What Makes EduManage Different</h2>
    </div>

    <div class="testimonial-grid">
        <div class="testimonial-card">
            <h4>Simple Design</h4>
            <p>
                The interface is clean, easy to use and suitable for beginners,
                teachers and administrators.
            </p>
        </div>

        <div class="testimonial-card">
            <h4>Secure Records</h4>
            <p>
                Student information can be stored and managed securely using PHP,
                MySQL and role-based access.
            </p>
        </div>

        <div class="testimonial-card">
            <h4>Easy to Expand</h4>
            <p>
                You can later add admin login, student dashboard, attendance module,
                marks module and reports.
            </p>
        </div>
    </div>
</section>

<footer class="footer">
    <div class="footer-content">
        <div>
            <h3>EduManage</h3>
            <p>Modern Student Management System using PHP and MySQL.</p>
        </div>

        <div class="social-links">
            <a href="#"><i class='bx bxl-facebook'></i></a>
            <a href="#"><i class='bx bxl-instagram'></i></a>
            <a href="#"><i class='bx bxl-linkedin'></i></a>
            <a href="#"><i class='bx bxl-github'></i></a>
        </div>
    </div>

    <p class="copyright">
        © <?php echo date("Y"); ?> EduManage. All Rights Reserved.
    </p>
</footer>

<script src="script.js"></script>
</body>
</html>