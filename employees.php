<?php
include 'db.php';
$employees = $conn->query("SELECT * FROM employees");
?>
<!DOCTYPE html><html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Employees</title>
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
<h2>Employees List</h2>
<a href="add_employee.php">Add New Employee</a>
<table>
<tr><th>ID</th><th>Name</th><th>Position</th><th>Salary</th><th>Actions</th></tr>
<?php while($row=$employees->fetch_assoc()): ?>
<tr>
<td><?= $row['id'] ?></td>
<td><?= $row['fullname'] ?></td>
<td><?= $row['position'] ?></td>
<td><?= $row['salary'] ?></td>
<td class="btn-edit"><a href="edit.php?id=<?= $row['id'] ?>">Edit</a> | <a href="delete.php?id=<?= $row['id'] ?>">Delete</a></td>
</tr>
<?php endwhile; ?>
</table>
  <div class="containe">
    <p>© 2025 Accountants System — All rights reserved.</p>
  </div>
</body>
</html>