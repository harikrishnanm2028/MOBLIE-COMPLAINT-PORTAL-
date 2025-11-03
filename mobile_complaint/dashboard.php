<?php
session_start();
// Require admin login
if (!isset($_SESSION['admin'])) {
    header("Location: login.html");
    exit;
}

// DB connection
$conn = mysqli_connect("localhost", "root", "", "mobile_complaint");
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Fetch complaints
$res = mysqli_query($conn, "SELECT * FROM complaints ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="style.css">
  <style>
    /* small override so table fits nicely on wide container */
    .container { width: 92%; max-width: 1100px; }
    table { width: 100%; border-collapse: collapse; }
    table th, table td { padding: 8px 10px; border-bottom: 1px solid rgba(255,43,43,0.08); text-align:left; }
    .top-actions { display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:12px; }
    .logout-btn { padding:8px 12px; background:#ff2b2b; color:#111; border:none; border-radius:6px; cursor:pointer; text-decoration:none; }
    .small-btn { padding:6px 8px; background:transparent; color:#ff2b2b; border:1px solid rgba(255,43,43,0.12); border-radius:6px; text-decoration:none; }
    tr:nth-child(even) td { background: rgba(255,255,255,0.02); }
  </style>
</head>
<body>

<canvas id="matrixBackground"></canvas>

<div class="container">
  <div class="top-actions">
    <h2 class="glow-title">Admin Dashboard</h2>
    <div>
      <span style="color:#bdbdbd; margin-right:12px;">Logged in as <strong><?php echo htmlspecialchars($_SESSION['admin']); ?></strong></span>
      <a class="logout-btn" href="logout.php">Logout</a>
    </div>
  </div>

  <div class="card" style="padding:12px;">
    <?php if (!$res): ?>
      <p class="error">Unable to load complaints.</p>
    <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Phone</th>
            <th>Brand / Model</th>
            <th>Date</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = mysqli_fetch_assoc($res)): ?>
            <tr>
              <td><?php echo (int)$row['id']; ?></td>
              <td>
                <?php echo htmlspecialchars($row['customer_name']); ?><br>
                <span class="small"><?php echo htmlspecialchars($row['email']); ?></span>
              </td>
              <td><?php echo htmlspecialchars($row['phone']); ?></td>
              <td><?php echo htmlspecialchars($row['brand']) . ' / ' . htmlspecialchars($row['model']); ?></td>
              <td><?php echo htmlspecialchars($row['date']); ?></td>
              <td><?php echo htmlspecialchars($row['status']); ?></td>
              <td><a class="small-btn" href="view.php?id=<?php echo (int)$row['id']; ?>">View / Update</a></td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php endif; ?>

  </div>
</div>

<script src="matrix.js"></script>
</body>
</html>
