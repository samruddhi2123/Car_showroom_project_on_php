<?php
include('db.php');
session_start();

$category_id = isset($_GET['category_id']) ? $_GET['category_id'] : '';

$query = "SELECT * FROM cars";

// Only filter if category_id is passed
if(!empty($category_id)){
    $category_id = mysqli_real_escape_string($conn, $category_id);
    $query .= " WHERE category_id='$category_id'";
}

$result = mysqli_query($conn, $query);
$category_name = '';
if(!empty($category_id)){
    $cat_res = mysqli_query($conn, "SELECT category_name FROM categories WHERE id='$category_id'");
    if(mysqli_num_rows($cat_res) > 0){
        $category_name = mysqli_fetch_assoc($cat_res)['category_name'];
    }
}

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

<h2 class="title"style="text-align:center"><?php echo $category_name ? $category_name.' Cars' : 'All Cars'; ?></h2>

<div class="car-list"style="text-align:center">
    
  
    <?php while($row = mysqli_fetch_assoc($result)): ?>
    <div class="car-card"style="text-align:center">
       
        
        <img style="text-align:center" src="images/<?php echo $row['image']; ?>" alt=""style="text-align:center">
        <h3><?php echo $row['car_name']; ?></h3>
        <p>Brand: <?php echo $row['brand']; ?></p>
        <p>Price: ₹<?php echo $row['price']; ?></p>
        <a href="book_car.php?id=<?php echo $row['id']; ?>" class="btn">Book Now</a>
    </div>
    <?php endwhile; ?>
</div>
<script src="js/script.js"></script>

</body>
</html>
