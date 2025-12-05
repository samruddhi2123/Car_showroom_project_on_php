<?php
include('../db.php');
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    echo "<script>alert('Access denied!');window.location='../login.php';</script>";
    exit;
}

$feedbacks = mysqli_query($conn,"SELECT f.*, u.name AS customer_name, u.email 
                                 FROM feedback f
                                 JOIN users u ON f.user_id=u.id
                                 ORDER BY f.id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Feedback Report - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="navbar">
    <div class="logo">Admin Panel</div>
    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="report_orders.php">Order Report</a></li>
        <li><a href="report_feedback.php">Feedback Report</a></li>
        <li><a href="report_customers.php">Customer Report</a></li>
        <li><a href="logout.php">Logout (<?php echo $_SESSION['name']; ?>)</a></li>
    </ul>
</div>
<div class="container">
    <h2 style="color:#FFD700; text-align:center; margin-bottom:30px;">Feedback Report</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Email</th>
            <th>Message</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($feedbacks)): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['customer_name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['message']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
<script src="js/script.js"></script>

</body>
</html>
