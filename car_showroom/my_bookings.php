<?php
include('db.php');
session_start();

if(!isset($_SESSION['user_id'])){
    echo "<script>alert('Please login first!');window.location='login.php';</script>";
    exit;
}

// Fetch user's bookings with car info
$bookings = mysqli_query($conn,"SELECT b.*, c.car_name, c.brand, c.price
                                FROM bookings b
                                JOIN cars c ON b.car_id=c.id
                                WHERE b.user_id='".$_SESSION['user_id']."' 
                                ORDER BY b.id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Bookings - Car Showroom</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .generate-btn {
            padding: 5px 12px;
            background-color: #FFD700;
            color: #000;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
        .generate-btn:hover {
            background-color: #e6c200;
        }
    </style>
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

<div class="container">
    <h2 style="color:#FFD700; text-align:center; margin-bottom:30px;">My Bookings</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Car</th>
            <th>Brand</th>
            <th>Price (₹)</th>
            <th>Booking Date</th>
            <th>Payment Status</th>
            <th>Action</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($bookings)): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['car_name']; ?></td>
            <td><?php echo $row['brand']; ?></td>
            <td><?php echo $row['price']; ?></td>
            <td><?php echo $row['booking_date']; ?></td>
            <td><?php echo isset($row['payment_status']) ? $row['payment_status'] : 'Pending'; ?></td>
            <td>
                <a href="generate_bill.php?booking_id=<?php echo $row['id']; ?>" class="generate-btn">Generate Bill</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
<script src="js/script.js"></script>

</body>
</html>


