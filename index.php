<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icons -->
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
            <li><a href="#home">Home</a></li>
            <li><a href="#features">Features</a></li>
            <li><a href="#testimonials">Testimonials</a></li>
            <li><a href="#contact">Contact</a></li>
            <li><a href="#" class="login-btn">Login</a></li>
        </ul>

        <div class="menu-icon" id="menuIcon">
            <i class='bx bx-menu'></i>
        </div>
    </nav>
</header>

<section class="hero" id="home">
    <div class="hero-content">
        <span class="tagline">Smart Student Management</span>
        <h1>Manage Students, Courses, Attendance and Records Easily</h1>
        <p>
            A modern Student Management System built for schools, colleges,
            and training institutes using PHP and MySQL.
        </p>

        <div class="hero-buttons">
            <a href="#" class="btn primary-btn">Get Started</a>
            <a href="#features" class="btn secondary-btn">Explore Features</a>
        </div>
    </div>

    <div class="hero-image">
        <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=900&q=80" alt="Students">
    </div>
</section>

<section class="stats">
    <div class="stat-card">
        <h2>500+</h2>
        <p>Students Managed</p>
    </div>
    <div class="stat-card">
        <h2>40+</h2>
        <p>Courses Added</p>
    </div>
    <div class="stat-card">
        <h2>99%</h2>
        <p>Data Accuracy</p>
    </div>
</section>

<section class="features" id="features">
    <div class="section-title">
        <span>Features</span>
        <h2>Everything You Need in One Dashboard</h2>
    </div>

    <div class="feature-grid">
        <div class="feature-card">
            <i class='bx bx-user-plus'></i>
            <h3>Student Registration</h3>
            <p>Add, update, and manage student records with a clean and simple interface.</p>
        </div>

        <div class="feature-card">
            <i class='bx bx-book-open'></i>
            <h3>Course Management</h3>
            <p>Manage courses, departments, subjects, and student enrollments easily.</p>
        </div>

        <div class="feature-card">
            <i class='bx bx-calendar-check'></i>
            <h3>Attendance Tracking</h3>
            <p>Track daily attendance and generate simple reports for students and classes.</p>
        </div>

        <div class="feature-card">
            <i class='bx bx-bar-chart-alt-2'></i>
            <h3>Performance Reports</h3>
            <p>View academic performance, grades, and progress using organized reports.</p>
        </div>

        <div class="feature-card">
            <i class='bx bx-lock-alt'></i>
            <h3>Secure Login</h3>
            <p>Role-based access for admins, teachers, and students.</p>
        </div>

        <div class="feature-card">
            <i class='bx bx-data'></i>
            <h3>MySQL Database</h3>
            <p>Store student information securely using a structured MySQL database.</p>
        </div>
    </div>
</section>

<section class="testimonials" id="testimonials">
    <div class="section-title">
        <span>Testimonials</span>
        <h2>What Users Say</h2>
    </div>

    <div class="testimonial-grid">
        <div class="testimonial-card">
            <p>
                “This system made student record management much easier and faster for our admin team.”
            </p>
            <h4>Priya Sharma</h4>
            <span>College Administrator</span>
        </div>

        <div class="testimonial-card">
            <p>
                “The interface is simple, clean, and easy to understand. Perfect for daily academic operations.”
            </p>
            <h4>Rahul Patel</h4>
            <span>Teacher</span>
        </div>

        <div class="testimonial-card">
            <p>
                “A great PHP and MySQL project for learning real-world web application development.”
            </p>
            <h4>Amit Verma</h4>
            <span>Student Developer</span>
        </div>
    </div>
</section>

<section class="contact" id="contact">
    <div class="contact-box">
        <h2>Ready to Manage Your Students Smarter?</h2>
        <p>Start building your PHP and MySQL Student Management System today.</p>
        <a href="#" class="btn primary-btn">Create Dashboard</a>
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