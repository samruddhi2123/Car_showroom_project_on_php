<?php
include('../db.php');
session_start();

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    echo "<script>alert('Access denied! Admins only.');window.location='../login.php';</script>";
    exit;
}

// Handle delete
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM categories WHERE id='$id'");
    echo "<script>alert('Category deleted successfully!');window.location='manage_categories.php';</script>";
    exit;
}

// Handle add/edit submission
if(isset($_POST['submit_category'])){
    $category_name = mysqli_real_escape_string($conn, $_POST['category_name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    if($_POST['category_id']){ // edit
        $category_id = $_POST['category_id'];
        mysqli_query($conn,"UPDATE categories SET category_name='$category_name', description='$description' WHERE id='$category_id'");
        echo "<script>alert('Category updated successfully!');window.location='manage_categories.php';</script>";
    } else { // add
        mysqli_query($conn,"INSERT INTO categories (category_name, description) VALUES ('$category_name','$description')");
        echo "<script>alert('Category added successfully!');window.location='manage_categories.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Categories - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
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
    <h2 style="color:#FFD700; text-align:center; margin-bottom:30px;">Manage Categories</h2>

    <!-- Add/Edit Category Form -->
    <div class="form-container" style="margin-bottom:30px;">
        <h3 style="color:#FFD700;">Add / Edit Category</h3>
        <form method="POST">
            <input type="hidden" name="category_id" value="">
            <input type="text" name="category_name" placeholder="Category Name" required>
            <button type="submit" name="submit_category" class="btn">Submit</button>
        </form>
    </div>

    <!-- Categories Table -->
    <table>
        <tr>
            <th>ID</th>
            <th>Category Name</th>
            <th>Actions</th>
        </tr>
        <?php
        $categories = mysqli_query($conn,"SELECT * FROM categories ORDER BY id DESC");
        while($row = mysqli_fetch_assoc($categories)):
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['category_name']; ?></td>
            
            <td>
                <a href="manage_categories.php?edit=<?php echo $row['id']; ?>" class="btn">Edit</a>
                <a href="manage_categories.php?delete=<?php echo $row['id']; ?>" class="btn" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
<script src="js/script.js"></script>

</body>
</html>

