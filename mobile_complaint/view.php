<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.html");
    exit;
}

$conn = new mysqli("127.0.0.1", "root", "", "mobile_complaint");

if($conn->connect_error){
    die("Connection Failed: " . $conn->connect_error);
}

$id = $_GET['id'];

$res = $conn->query("SELECT * FROM complaints WHERE id=$id");
$row = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <style>
        .container { width:500px; margin-top:50px; }
    </style>
</head>
<body>

<canvas id="matrixBackground"></canvas>

<div class="container card">
<h2 class="glow-title">Complaint Details</h2>

<p><strong>Name:</strong> <?php echo $row['customer_name']; ?></p>
<p><strong>Phone:</strong> <?php echo $row['phone']; ?></p>
<p><strong>Email:</strong> <?php echo $row['email']; ?></p>
<p><strong>Brand:</strong> <?php echo $row['brand']; ?></p>
<p><strong>Model:</strong> <?php echo $row['model']; ?></p>
<p><strong>Issue:</strong> <?php echo $row['issue']; ?></p>
<p><strong>Date:</strong> <?php echo $row['date']; ?></p>

<form method="POST" action="update.php?id=<?php echo $row['id']; ?>">
<select name="status" required>
    <option value="Pending" <?php if($row['status']=="Pending") echo "selected"; ?>>Pending</option>
    <option value="In Progress" <?php if($row['status']=="In Progress") echo "selected"; ?>>In Progress</option>
    <option value="Completed" <?php if($row['status']=="Completed") echo "selected"; ?>>Completed</option>
</select>
<button type="submit">Update Status</button>
</form>

<br>
<a class="logout-btn" href="dashboard.php">Back</a>

</div>

<script src="matrix.js"></script>
</body>
</html>
