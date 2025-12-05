<?php
include('db.php');
session_start();

// Check if category filter is applied
$category_id = isset($_GET['category_id']) ? $_GET['category_id'] : '';

if($category_id != ''){
    $query = "SELECT * FROM cars WHERE category_id='$category_id'";
} else {
    $query = "SELECT * FROM cars";
}

$cars = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>All Cars - Car Showroom</title>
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
    



    </div>
</div>
<div class="container" style="text-align:center">
     <h1 style="color:#FFD700; text-align:center; margin-bottom:30px;">Car Categories</h1>
    <p style="text-align:center; margin-bottom:30px;">Choose your favourite brand to explore available models and specifications.</p>
        <a href="view_cars.php?brand=Ford category_id=1" class="brand">
            <img src="images/brands/ford.png" alt="Ford" style="text-align:center">
            <div class="btn">Ford</div>
        </a>

        <a href="view_cars.php?brand=BMW category_id=2" class="brand">
            <img src="images/brands/bmw.png" alt="BMW">
            <div class="btn">BMW</div>
        </a>

        <a href="view_cars.php?brand=Tata category_id=3" class="brand">
            <img src="images/brands/tata.png" alt="Tata">
            <div class="btn">Tata</div>
        </a>

        <a href="view_cars.php?brand=Hyundai category_id=4" class="brand">
            <img src="images/brands/hyundai.png" alt="Hyundai">
            <div class="btn">Hyundai</div>
        </a>

        <a href="view_cars.php?brand=Audi category_id=4" class="brand">
            <img src="images/brands/audi.png" alt="Audi">
            <div class="btn">Audi</div>
        </a>

       
        
    </div>
</div>
    </div>
</div>
<script src="js/script.js"></script>

</body>
</html>


