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
    mysqli_query($conn,"DELETE FROM cars WHERE id='$id'");
    echo "<script>alert('Car deleted successfully!');window.location='manage_cars.php';</script>";
    exit;
}

// Handle add/edit submission
if(isset($_POST['submit_car'])){
    $car_name = mysqli_real_escape_string($conn, $_POST['car_name']);
    $brand = mysqli_real_escape_string($conn, $_POST['brand']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $category_id = mysqli_real_escape_string($conn, $_POST['category_id']);
    
    // Image upload
    $image = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    move_uploaded_file($tmp_name,"../images/$image");

    if($_POST['car_id']){ // edit
        $car_id = $_POST['car_id'];
        mysqli_query($conn,"UPDATE cars SET car_name='$car_name', brand='$brand', price='$price', category_id='$category_id', image='$image' WHERE id='$car_id'");
        echo "<script>alert('Car updated successfully!');window.location='manage_cars.php';</script>";
    } else { // add
        mysqli_query($conn,"INSERT INTO cars (car_name, brand, price, category_id, image) VALUES ('$car_name','$brand','$price','$category_id','$image')");
        echo "<script>alert('Car added successfully!');window.location='manage_cars.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Cars - Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .table-actions a { margin-right: 10px; }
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
    <h2 style="color:#FFD700; text-align:center; margin-bottom:30px;">Manage Cars</h2>

    <!-- Add Car Form -->
    <div class="form-container" style="margin-bottom:30px;">
        <h3 style="color:#FFD700;">Add / Edit Car</h3>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="car_id" value="">
            <input type="text" name="car_name" placeholder="Car Name" required>
            <input type="text" name="brand" placeholder="Brand" required>
            <input type="number" name="price" placeholder="Price" required>
            <select name="category_id" required>
                <option value="">Select Category</option>
                <?php
                $categories = mysqli_query($conn,"SELECT * FROM categories");
                while($cat = mysqli_fetch_assoc($categories)){
                    echo "<option value='".$cat['id']."'>".$cat['category_name']."</option>";
                }
                ?>
            </select>
            <input type="file" name="image" required>
            <button type="submit" name="submit_car" class="btn">Submit</button>
        </form>
    </div>

    <!-- Cars Table -->
    <table>
        <tr>
            <th>ID</th>
            <th>Car Name</th>
            <th>Brand</th>
            <th>Price (₹)</th>
            <th>Category</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>
        <?php
        $cars = mysqli_query($conn,"SELECT c.*, cat.category_name FROM cars c JOIN categories cat ON c.category_id=cat.id ORDER BY c.id DESC");
        while($row = mysqli_fetch_assoc($cars)):
        ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['car_name']; ?></td>
            <td><?php echo $row['brand']; ?></td>
            <td><?php echo $row['price']; ?></td>
            <td><?php echo $row['category_name']; ?></td>
            <td><img src="../images/<?php echo $row['image']; ?>" style="width:80px;"></td>
            <td class="table-actions">
                <a href="manage_cars.php?edit=<?php echo $row['id']; ?>" class="btn">Edit</a>
                <a href="manage_cars.php?delete=<?php echo $row['id']; ?>" class="btn" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
<script src="js/script.js"></script>

</body>
</html>


