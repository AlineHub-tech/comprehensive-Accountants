<?php
include 'db.php';
if(isset($_POST['add'])){
 $name = $_POST['name'];
 $position = $_POST['position'];
 $salary = $_POST['salary'];
 $sql = "INSERT INTO employees(fullname, position, salary) VALUES('$name','$position','$salary')";
 $conn->query($sql);
 header('Location: employees.php');
}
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
<h2>add employee</h2>
<form method="POST" class="form-group">
<input type="text" name="name" placeholder="Full Name" required><br>
<input type="text" name="position" placeholder="Position" required><br>
<input type="number" name="salary" placeholder="Salary" required><br>
<button name="add" class="btn-submit">Add Employee</button>
</form>
  <div class="containe">
    <p>© 2025 Accountants System — All rights reserved.</p>
  </div>
</body>
</html>