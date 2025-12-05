<?php
include('../db.php');
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    echo "<script>alert('Access denied! Admins only.');window.location='../login.php';</script>";
    exit;
}

// Fetch counts for dashboard cards
$total_cars = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM cars"))['total'];
$total_categories = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM categories"))['total'];
$total_bookings = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM bookings"))['total'];
$total_feedback = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM feedback"))['total'];
$total_contacts = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) AS total FROM contact"))['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Car Showroom</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .dashboard-cards {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }
        .card {
            background-color: rgba(17,17,17,0.9);
            width: 200px;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 0 15px rgba(0,0,0,0.5);
            transition: 0.3s;
        }
        .card:hover {
            transform: scale(1.05);
        }
        .card h3 {
            color: #FFD700;
            margin-bottom: 10px;
        }
        .card p {
            font-size: 24px;
            font-weight: bold;
            color: #fff;
        }
        .card a {
            display: block;
            margin-top: 10px;
            color: #FFD700;
            text-decoration: none;
            font-weight: bold;
        }
        .card a:hover {
            text-decoration: underline;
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

<div class="container">
    <h2 style="color:#FFD700; text-align:center; margin-bottom:30px;">Admin Dashboard</h2>

    <div class="dashboard-cards">
        <div class="card">
            <h3>Total Cars</h3>
            <p><?php echo $total_cars; ?></p>
            <a href="manage_cars.php">Manage Cars</a>
        </div>
        <div class="card">
            <h3>Total Categories</h3>
            <p><?php echo $total_categories; ?></p>
            <a href="manage_categories.php">Manage Categories</a>
        </div>
        <div class="card">
            <h3>Total Bookings</h3>
            <p><?php echo $total_bookings; ?></p>
            <a href="view_bookings.php">View Bookings</a>
        </div>
        <div class="card">
            <h3>Total Feedback</h3>
            <p><?php echo $total_feedback; ?></p>
            <a href="view_feedback.php">View Feedback</a>
        </div>
        <div class="card">
            <h3>Total Contacts</h3>
            <p><?php echo $total_contacts; ?></p>
            <a href="view_contact.php">View Contacts</a>
        </div>
    </div>
</div>
<script src="js/script.js"></script>


</body>
</html>
