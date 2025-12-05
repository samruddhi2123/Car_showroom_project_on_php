<?php
include('../db.php');
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    echo "<script>alert('Access denied! Admins only.');window.location='../login.php';</script>";
    exit;
}

// Fetch all bookings with user and car info
$bookings = mysqli_query($conn,"SELECT b.*, u.name AS user_name, u.email AS user_email, c.car_name, c.brand, c.price, b.payment_mode, b.transaction_id, b.payment_status 
                                FROM bookings b 
                                JOIN users u ON b.user_id=u.id 
                                JOIN cars c ON b.car_id=c.id 
                                ORDER BY b.id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Orders Report - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .report-container {
            max-width: 1000px;
            margin: 50px auto;
            padding: 25px;
            background-color: rgba(25,25,25,0.95);
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,0,0,0.5);
            color: #fff;
            backdrop-filter: blur(6px);
        }
        .report-container h2 {
            color: #FFD700;
            text-align: center;
            margin-bottom: 25px;
        }
        .report-table {
            width: 100%;
            border-collapse: collapse;
        }
        .report-table th, .report-table td {
            padding: 12px;
            border: 1px solid #FFD700;
            text-align: center;
        }
        .report-table tr:nth-child(even) {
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
        }
        .print-btn:hover {
            background-color: #e6c200;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <div class="logo">Admin Panel</div>
    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="manage_cars.php">Manage Cars</a></li>
        <li><a href="manage_categories.php">Manage Categories</a></li>
        <li><a href="view_bookings.php">View Bookings</a></li>
        <li><a href="view_feedback.php">View Feedback</a></li>
        <li><a href="view_contact.php">View Contacts</a></li>
        <li><a href="../logout.php">Logout (<?php echo $_SESSION['name']; ?>)</a></li>
    </ul>
</div>

<div class="container report-container">
    <h2>Orders Report</h2>
    <table class="report-table">
        <tr>
            <th>Booking ID</th>
            <th>Customer</th>
            <th>Email</th>
            <th>Car</th>
            <th>Brand</th>
            <th>Price (₹)</th>
            <th>Booking Date</th>
            <th>Payment Mode</th>
            <th>Transaction ID</th>
            <th>Payment Status</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($bookings)): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['user_name']; ?></td>
            <td><?php echo $row['user_email']; ?></td>
            <td><?php echo $row['car_name']; ?></td>
            <td><?php echo $row['brand']; ?></td>
            <td><?php echo $row['price']; ?></td>
            <td><?php echo $row['booking_date']; ?></td>
            <td><?php echo $row['payment_mode'] ? $row['payment_mode'] : 'Not Paid'; ?></td>
            <td><?php echo $row['transaction_id'] ? $row['transaction_id'] : '-'; ?></td>
            <td><?php echo $row['payment_status'] ? $row['payment_status'] : 'Pending'; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
    <button class="print-btn" onclick="window.print()">Print Report</button>
</div>

<script src="../js/script.js"></script>
</body>
</html>


