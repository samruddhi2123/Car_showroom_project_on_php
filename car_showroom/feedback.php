<?php
include('db.php');
session_start();

if(!isset($_SESSION['user_id'])){
    echo "<script>alert('Please login first!');window.location='login.php';</script>";
    exit;
}

// Handle feedback submission
if(isset($_POST['submit_feedback'])){
    $user_id = $_SESSION['user_id'];
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    $sql = "INSERT INTO feedback (user_id, message) VALUES ('$user_id', '$message')";
    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Feedback submitted successfully!');window.location='feedback.php';</script>";
    } else {
        echo "<script>alert('Error submitting feedback');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Feedback - Car Showroom</title>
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
        <li><a href="logout.php">Logout (<?php echo $_SESSION['name']; ?>)</a></li>
    </ul>
</div>

<div class="container form-container">
    <h2 style="text-align:center; color:#FFD700;">Give Your Feedback</h2>
    <form method="POST">
        <textarea name="message" placeholder="Write your feedback here..." required></textarea>
        <button type="submit" name="submit_feedback" class="btn">Submit Feedback</button>
    </form>
</div>
<script src="js/script.js"></script>

</body>
</html>

