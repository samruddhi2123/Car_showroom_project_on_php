<?php
include('db.php');
session_start();

if(!isset($_SESSION['user_id'])){
    echo "<script>alert('Please login first!');window.location='login.php';</script>";
    exit;
}

if(!isset($_GET['booking_id'])){
    echo "<script>alert('Invalid request!');window.location='my_bookings.php';</script>";
    exit;
}

$booking_id = $_GET['booking_id'];

// Fetch booking, user, car, and payment details
$sql = "SELECT b.*, u.name AS user_name, u.email AS user_email, c.car_name, c.brand, c.price
        FROM bookings b
        JOIN users u ON b.user_id=u.id
        JOIN cars c ON b.car_id=c.id
        WHERE b.id='$booking_id' AND b.user_id='".$_SESSION['user_id']."'";

$result = mysqli_query($conn, $sql);
if(mysqli_num_rows($result) == 0){
    echo "<script>alert('Booking not found!');window.location='my_bookings.php';</script>";
    exit;
}

$booking = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Bill - Car Showroom</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .bill-container {
            max-width: 650px;
            margin: 50px auto;
            padding: 25px;
            background-color: rgba(25,25,25,0.95);
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.5);
        }
        .bill-container h2 {
            color: #FFD700;
            text-align: center;
            margin-bottom: 30px;
        }
        .bill-table {
            width: 100%;
            border-collapse: collapse;
        }
        .bill-table td {
            padding: 12px;
            border: 1px solid #FFD700;
        }
        .bill-table tr:nth-child(even) {
            background-color: rgba(255,215,0,0.1);
        }
        .print-btn {
            display: block;
            margin: 20px auto 0 auto;
            padding: 12px 25px;
            background-color: #FFD700;
            color: #000;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-align: center;
        }
        .print-btn:hover {
            background-color: #e6c200;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <div class="logo">Car Showroom</div>
    <ul>
        
        <li><a href="category.php">Categories</a></li>
        <li><a href="view_cars.php">All Cars</a></li>
        <li><a href="my_bookings.php">My Bookings</a></li>
        <li><a href="feedback.php">Feedback</a></li>
        <li><a href="contact.php">Contact Us</a></li>
        <li><a href="logout.php">Logout (<?php echo $_SESSION['name']; ?>)</a></li>
    </ul>
</div>

<div class="container bill-container">
    <h2>Booking Bill</h2>
    <table class="bill-table">
        <tr>
            <td>Booking ID</td>
            <td><?php echo $booking['id']; ?></td>
        </tr>
        <tr>
            <td>Customer Name</td>
            <td><?php echo $booking['user_name']; ?></td>
        </tr>
        <tr>
            <td>Email</td>
            <td><?php echo $booking['user_email']; ?></td>
        </tr>
        <tr>
            <td>Car Name</td>
            <td><?php echo $booking['car_name']; ?></td>
        </tr>
        <tr>
            <td>Brand</td>
            <td><?php echo $booking['brand']; ?></td>
        </tr>
        <tr>
            <td>Price</td>
            <td>₹<?php echo $booking['price']; ?></td>
        </tr>
        <tr>
            <td>Booking Date</td>
            <td><?php echo $booking['booking_date']; ?></td>
        </tr>
        <tr>
            <td>Payment Mode</td>
            <td><?php echo isset($booking['payment_mode']) ? $booking['payment_mode'] : 'Not Paid'; ?></td>
        </tr>
        <tr>
            <td>Transaction ID</td>
            <td><?php echo isset($booking['transaction_id']) ? $booking['transaction_id'] : '-'; ?></td>
        </tr>
        <tr>
            <td>Payment Status</td>
            <td><?php echo isset($booking['payment_status']) ? $booking['payment_status'] : 'Pending'; ?></td>
        </tr>
        <tr>
            <td><strong>Total Amount</strong></td>
            <td><strong>₹<?php echo $booking['price']; ?></strong></td>
        </tr>
    </table>
    <button class="print-btn" onclick="window.print()">Print Bill</button>
</div>
<script src="js/script.js"></script>

</body>
</html>
