<?php
include('db.php');
session_start();

// Handle signup
if(isset($_POST['signup'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Check if email already exists
    $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($check) > 0){
        echo "<script>alert('Email already registered!');</script>";
    } else {
        $sql = "INSERT INTO users (name,email,password,role) VALUES ('$name','$email','$password','user')";
        if(mysqli_query($conn,$sql)){
            echo "<script>alert('Signup successful! Please login.');window.location='login.php';</script>";
        } else {
            echo "<script>alert('Error during signup');</script>";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Signup - Car Showroom</title>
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
        <li><a href="feedback.php">Feedback</a></li>
        <li><a href="contact.php">Contact Us</a></li>
        <li><a href="login.php">Login</a></li>
    </ul>
</div>

<div class="container form-container">
    <h2 style="text-align:center; color:#FFD700;">Signup</h2>
    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="signup" class="btn">Signup</button>
        <p style="color:#ccc; text-align:center; margin-top:10px;">
            Already have an account? <a href="login.php" style="color:#FFD700;">Login</a>
        </p>
    </form>
</div>
<script src="js/script.js"></script>

</body>
</html>

