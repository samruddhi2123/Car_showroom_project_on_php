<?php
include('db.php');
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Car Showroom - Home</title>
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

<!-- Home Section -->


<!-- Featured Cars -->

    <div class="container">
    <h1 style="color:#FFD700; text-align:center; margin-bottom:30px;">
    Welcome to Car Showroom</h1>
    <p style="text-align:center; margin-bottom:30px;">Find your dream car and book it today!</p>
         <a href="category.php" class="btn" >Book Now</a>
  
</div>


     
    
    
</div>
<script src="js/script.js"></script>

</body>
</html>


