<?php
$conn=mysqli_connect("localhost","root","","mobile_complaint");
$id=$_GET['id'];


if(isset($_POST['status'])){
$status=$_POST['status'];
mysqli_query($conn,"UPDATE complaints SET status='$status' WHERE id=$id");
echo "<script>alert('Status Updated'); window.location='dashboard.php';</script>";
}


$res=mysqli_query($conn,"SELECT * FROM complaints WHERE id=$id");
$row=mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
<div class="container">
<h2>Update Status</h2>
<form method="POST">
<select name="status">
<option value="Pending">Pending</option>
<option value="In Progress">In Progress</option>
<option value="Completed">Completed</option>
</select>
<button type="submit">Update</button>
</form>
</div>
</body>
</html>