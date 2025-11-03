<?php
$conn = mysqli_connect("localhost","root","","mobile_complaint");

$name=$_POST['customer_name'];
$phone=$_POST['phone'];
$email=$_POST['email'];
$brand=$_POST['brand'];
$model=$_POST['model'];
$issue=$_POST['issue'];
$date=$_POST['date'];

$sql="INSERT INTO complaints(customer_name,phone,email,brand,model,issue,date) VALUES('$name','$phone','$email','$brand','$model','$issue','$date')";
mysqli_query($conn,$sql);
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="style.css">
<style>
.success-popup {
    position: fixed;
    top: 30%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: rgba(20,20,20,0.9);
    padding: 25px 40px;
    border-radius: 10px;
    border: 2px solid #ff2b2b;
    box-shadow: 0 0 25px #ff2b2b;
    color: #fff;
    font-size: 22px;
    text-align: center;
    animation: fadeInOut 3s ease forwards;
}
@keyframes fadeInOut {
  0% { opacity: 0; transform: scale(0.6) translate(-50%, -50%); }
  20% { opacity: 1; transform: scale(1.05) translate(-50%, -50%); }
  50% { opacity: 1; transform: scale(1) translate(-50%, -50%); }
  100% { opacity: 0; transform: scale(0.6) translate(-50%, -50%); }
}
</style>
</head>
<body>

<div class="success-popup">
✅ Complaint Successfully Registered!
</div>

<script>
setTimeout(function(){
    window.location = "index.php";
}, 2000);
</script>

</body>
</html>
