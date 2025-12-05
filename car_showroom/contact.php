<?php
include('db.php');
session_start();

// Handle contact form submission
if(isset($_POST['submit_contact'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO contact (name, email, message) VALUES ('$name','$email','$message')";
    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Message sent successfully!');window.location='contact.php';</script>";
    } else {
        echo "<script>alert('Error sending message');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Contact Us - Car Showroom</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <div class="logo">Car Showroom</div>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="category.php">Categories</a></li>
        <li><a href="view_cars.php">All Cars</a></li>
        <li><a href="my_bookings.php">My Bookings</a></li>
        <li><a href="feedback.php">Feedback</a></li>
        <li><a href="contact.php">Contact Us</a></li>
        <?php if(isset($_SESSION['name'])): ?>
            <li><a href="logout.php">Logout (<?php echo $_SESSION['name']; ?>)</a></li>
        <?php else: ?>
            <li><a href="login.php">Login</a></li>
        <?php endif; ?>
    </ul>
</div>

<div class="container form-container">
    <h2 style="text-align:center; color:#FFD700;">Contact Us</h2>
    <form method="POST">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <textarea name="message" placeholder="Your Message" required></textarea>
        <button type="submit" name="submit_contact" class="btn">Send Message</button>
    </form>
</div>
<script src="js/script.js"></script>

</body>
</html>

