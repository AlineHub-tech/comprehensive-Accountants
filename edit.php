<?php
include 'db.php';
$id = $_GET['id'];
$emp = $conn->query("SELECT * FROM employees WHERE id=$id")->fetch_assoc();
if(isset($_POST['update'])){
 $name = $_POST['name'];
 $pos = $_POST['position'];
 $sal = $_POST['salary'];
 $conn->query("UPDATE employees SET fullname='$name', position='$pos', salary='$sal' WHERE id=$id");
 header('Location: employees.php');
}
?>
<!DOCTYPE html><html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Home - Accountants System</title>
<link rel="stylesheet" href="style.css">
</head>
<body><header>
  <h1>Accountants System</h1>
  <nav class="top-nav">
    <a href="#home">Home</a>
    <a href="employees.php">Employees</a>
    <a href="payments.php">Payments</a>
    <a href="users.php">Users</a>
     <a href="export_payment.php">exports</a>
    <a href="reports.php">Reports</a>
    <a href="logout.php" class="login-btn">Logout</a>
  </nav>
</header>
<form method="POST" class="form-group">
<input type="text" name="name" value="<?= $emp['fullname']?>"><br>
<input type="text" name="position" value="<?= $emp['position']?>"><br>
<input type="number" name="salary" value="<?= $emp['salary']?>"><br>
<button name="update" class="btn-submi">Update</button>
</form>
</main><footer>
  <div class="containe">
    <p>© 2025 Accountants System — All rights reserved.</p>
  </div>
</footer>
</body>
</html>