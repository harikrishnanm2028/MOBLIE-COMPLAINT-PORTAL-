<?php
session_start();
$conn = mysqli_connect("localhost","root","","mobile_complaint");


$username = $_POST['username'];
$password = $_POST['password'];
$role = strtolower($_POST['role']);


if($role == "admin"){
$sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";
$res = mysqli_query($conn, $sql);
if(mysqli_num_rows($res)>0){
$_SESSION['admin']=$username;
header("Location: dashboard.php");
} else {
echo "<script>alert('Invalid Admin Login'); window.location='login.html';</script>";
}
}
else if($role == "user"){
$sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
$res = mysqli_query($conn, $sql);
if(mysqli_num_rows($res)>0){
$_SESSION['user']=$username;
header("Location: index.php");
} else {
echo "<script>alert('Invalid User Login'); window.location='login.html';</script>";
}
}
?>