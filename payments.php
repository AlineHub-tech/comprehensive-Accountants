<?php
include 'db.php';
$payments = $conn->query("SELECT payments.*, employees.fullname FROM payments JOIN employees ON payments.employee_id=employees.id");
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
     <a href="export_payment.php">exports</a>
    <a href="reports.php">Reports</a>
    <a href="logout.php" class="login-btn">Logout</a>
  </nav>
</header>
<h2>Payments List</h2>
<a href="add_payment.php">Add payments</a>
<table>
<tr><th>ID</th><th>Employee</th><th>Amount</th><th>Date</th><th>Method</th><th>Note</th></tr>
<?php while($p=$payments->fetch_assoc()): ?>
<tr>
<td><?= $p['id']?></td>
<td><?= $p['fullname']?></td>
<td><?= $p['amount']?></td>
<td><?= $p['payment_date']?></td>
<td><?= $p['method']?></td>
<td><?= $p['note']?></td>
</tr>
<?php endwhile;?>
</table>
  <div class="containe">
    <p>© 2025 Accountants System — All rights reserved.</p>
  </div>
</body>
</html>

