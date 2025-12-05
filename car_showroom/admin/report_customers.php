<?php
include('../db.php');
session_start();
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    echo "<script>alert('Access denied!');window.location='../login.php';</script>";
    exit;
}

$customers = mysqli_query($conn,"SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Customer Report - Admin</title>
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
    <h2 style="color:#FFD700; text-align:center; margin-bottom:30px;">Customer Report</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Role</th>
        </tr>
        <?php while($row = mysqli_fetch_assoc($customers)): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['phone']; ?></td>
            <td><?php echo $row['role']; ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
<script src="js/script.js"></script>

</body>
</html>

