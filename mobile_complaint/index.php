<?php session_start(); if(!isset($_SESSION['user'])){ header("Location: login.html"); } ?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
<canvas id="matrixBackground"></canvas>
<div class="container">
<h2>Mobile Complaint Form</h2>
<form action="submit.php" method="POST">
<input type="text" name="customer_name" placeholder="Customer Name" required>
<input type="text" name="phone" placeholder="Phone Number" required>
<input type="email" name="email" placeholder="Email" required>
<input type="text" name="brand" placeholder="Phone Brand" required>
<input type="text" name="model" placeholder="Phone Model" required>
<textarea name="issue" placeholder="Describe Problem" required></textarea>
<input type="date" name="date" required>
<button type="submit">Submit Complaint</button>
</form>
<a href="logout.php"><button style="margin-top:10px;">Logout</button></a>
</div>
<script src="matrix.js"></script>
</body>
</html>