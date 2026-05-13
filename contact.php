<?php
include "config.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST["name"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $subject = mysqli_real_escape_string($conn, $_POST["subject"]);
    $message = mysqli_real_escape_string($conn, $_POST["message"]);

    if (!empty($name) && !empty($email) && !empty($subject) && !empty($message)) {
        $sql = "INSERT INTO contact_messages (name, email, subject, message)
                VALUES ('$name', '$email', '$subject', '$message')";

        if (mysqli_query($conn, $sql)) {
            $success = "Your message has been sent successfully.";
        } else {
            $error = "Something went wrong. Please try again.";
        }
    } else {
        $error = "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us | EduManage</title>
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

<section class="features">
    <div class="section-title">
        <span>Contact Us</span>
        <h2>Get in Touch With EduManage</h2>
    </div>

    <div class="contact-page-grid">

        <div class="contact-info-card">
            <h3>Let’s Talk</h3>
            <p>
                Have questions about the Student Management System?
                Send us a message and we will get back to you soon.
            </p>

            <div class="contact-info-item">
                <i class='bx bx-envelope'></i>
                <span>support@edumanage.com</span>
            </div>

            <div class="contact-info-item">
                <i class='bx bx-phone'></i>
                <span>+44 1234 567890</span>
            </div>

            <div class="contact-info-item">
                <i class='bx bx-map'></i>
                <span>Birmingham, United Kingdom</span>
            </div>
        </div>

        <form class="contact-form" method="POST" action="contact.php">
            <?php if (!empty($success)) { ?>
                <div class="success-message"><?php echo $success; ?></div>
            <?php } ?>

            <?php if (!empty($error)) { ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php } ?>

            <div class="form-group">
                <label>Your Name</label>
                <input type="text" name="name" placeholder="Enter your name" required>
            </div>

            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter your email" required>
            </div>

            <div class="form-group">
                <label>Subject</label>
                <input type="text" name="subject" placeholder="Enter subject" required>
            </div>

            <div class="form-group">
                <label>Message</label>
                <textarea name="message" rows="6" placeholder="Write your message" required></textarea>
            </div>

            <button type="submit" class="btn primary-btn">Send Message</button>
        </form>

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