<?php
include('db.php');
session_start();

if(!isset($_SESSION['user_id'])){
    echo "<script>alert('Please login first!');window.location='login.php';</script>";
    exit;
}

$car_id = isset($_GET['id']) ? $_GET['id'] : '';
$car = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM cars WHERE id='$car_id'"));

if(!$car){
    echo "<script>alert('view Cars Category Wise');window.location='view_cars.php';</script>";
    exit;
}

// Handle booking
if(isset($_POST['book'])){
    $user_id = $_SESSION['user_id'];
    $booking_date = date('Y-m-d H:i:s');

    $sql = "INSERT INTO bookings (user_id, car_id, booking_date) VALUES ('$user_id','$car_id','$booking_date')";
    if(mysqli_query($conn,$sql)){
        echo "<script>alert('Car booked successfully!');window.location='my_bookings.php';</script>";
    } else {
        echo "<script>alert('Error booking car');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Book Car - <?php echo $car['car_name']; ?></title>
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
    <h2>Book Car: <?php echo $car['car_name']; ?></h2>
    <p>Brand: <?php echo $car['brand']; ?> | Price: ₹<?php echo $car['price']; ?></p>
    <form method="POST">
        <button type="submit" name="book" class="btn">Confirm Booking</button>
    </form>
</div>
<script src="js/script.js"></script>

</body>
</html>

