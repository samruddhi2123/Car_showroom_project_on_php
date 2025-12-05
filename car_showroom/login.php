<?php
include('db.php');
session_start();

// Handle login
if(isset($_POST['login'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1){
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        echo "<script>alert('Login successful!');</script>";
        if($user['role'] == 'admin'){
            echo "<script>window.location='admin/dashboard.php';</script>";
        } else {
            echo "<script>window.location='index.php';</script>";
        }
    } else {
        echo "<script>alert('Invalid email or password!');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Car Showroom</title>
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
        <li><a href="signup.php">Signup</a></li>
    </ul>
</div>

<div class="container form-container">
    <h2 style="text-align:center; color:#FFD700;">Login</h2>
    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login" class="btn">Login</button>
        <p style="color:#ccc; text-align:center; margin-top:10px;">
            Don't have an account? <a href="signup.php" style="color:#FFD700;">Signup</a>
        </p>
    </form>
</div>
<script src="js/script.js"></script>


</body>
</html>

