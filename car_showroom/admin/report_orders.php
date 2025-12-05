<?php
include('../db.php');
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    echo "<script>alert('Access denied! Admins only.');window.location='../login.php';</script>";
    exit;
}

// Fetch all bookings with user, car, and payment info
$bookings = mysqli_query($conn,"SELECT b.*, u.name AS customer_name, u.email, c.car_name, c.brand
                                FROM bookings b
                                JOIN users u ON b.user_id=u.id
                                JOIN cars c ON b.car_id=c.id
                                ORDER BY b.id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order Report - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .report-btn {
            padding: 5px 12px;
            background-color: #FFD700;
            color: #000;
            font-weight: bold;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
        .report-btn:hover {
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
        <li><a href="report_orders.php">Order Report</a></li>
        <li><a href="report_feedback.php">Feedback Report</a></li>
        <li><a href="report_customers.php">Customer Report</a></li>
        <li><a href="logout.php">Logout (<?php echo $_SESSION['name']; ?>)</a></li>
    </ul>
</div>

<div class="container">
    <h2 style="color:#FFD700; text-align:center; margin-bottom:30px;">Order Report</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Email</th>
            <th>Car</th>
            <th>Brand</th>
            <th>Price (₹)</th>
            <th>Booking Date</th>
            <th>Payment Mode</th>
            <th>Transaction ID</th>
            <th>Payment Status</th>
            <th>Bill</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($bookings)): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['customer_name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['car_name']; ?></td>
            <td><?php echo $row['brand']; ?></td>
            <td><?php echo $row['price']; ?></td>
            <td><?php echo $row['booking_date']; ?></td>
            <td><?php echo isset($row['payment_mode']) ? $row['payment_mode'] : 'Not Paid'; ?></td>
            <td><?php echo isset($row['transaction_id']) ? $row['transaction_id'] : '-'; ?></td>
            <td><?php echo isset($row['payment_status']) ? $row['payment_status'] : 'Pending'; ?></td>
            <td><a href="../generate_bill.php?booking_id=<?php echo $row['id']; ?>" class="report-btn" target="_blank">View Bill</a></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
<script src="js/script.js"></script>

</body>
</html>
