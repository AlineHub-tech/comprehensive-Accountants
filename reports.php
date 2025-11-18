<?php
include 'db.php';
// Monthly totals
$res = $conn->query("SELECT DATE_FORMAT(payment_date,'%Y-%m') as month, SUM(amount) as total FROM payments GROUP BY month ORDER BY month DESC");
?>
<!DOCTYPE html><html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="style.css">
</head>
<body><header>
  <h1>Accountants System</h1>
  <nav class="top-nav">
    <a href="index.html">Home</a>
    <a href="employees.php">Employees</a>
    <a href="payments.php">Payments</a>
    <a href="users.php">Users</a>
    <a href="reports.php">Reports</a>
     <a href="export_payment.php">exports</a>
    <a href="logout.php" class="login-btn">Logout</a>
     </nav>
</header>
<h2>Monthly Payroll Totals</h2>
<table>
<tr><th>Month</th><th>Total Paid</th></tr>
<?php while($r=$res->fetch_assoc()): ?>
<tr><td><?= $r['month'] ?></td><td><?= $r['total'] ?></td></tr>
<?php endwhile; ?>
</table>
  <div class="containe">
    <p>© 2025 Accountants System — All rights reserved.</p>
  </div>
</body>
</html>
