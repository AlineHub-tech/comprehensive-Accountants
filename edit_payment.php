<?php
include 'db.php';
session_start();
if(!isset($_SESSION['user'])){ header('Location: login.php'); exit; }
$id = intval($_GET['id']);
$payment = $conn->query("SELECT * FROM payments WHERE id=$id")->fetch_assoc();
if(isset($_POST['update'])){
  $employee_id = $_POST['employee_id'];
  $amount = $_POST['amount'];
  $date = $_POST['payment_date'];
  $method = $_POST['method'];
  $note = $_POST['note'];
  $stmt = $conn->prepare("UPDATE payments SET employee_id=?, amount=?, payment_date=?, method=?, note=? WHERE id=?");
  $stmt->bind_param('idsssi', $employee_id, $amount, $date, $method, $note, $id);
  $stmt->execute();
  header('Location: payments.php');
}
$emps = $conn->query("SELECT id, fullname FROM employees");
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
<h2>Edit Payment</h2>
<form method="POST" class="form-group">
  <select name="employee_id" required>
    <?php while($e=$emps->fetch_assoc()): ?>
      <option value="<?= $e['id'] ?>" <?= $e['id']==$payment['employee_id']? 'selected':'' ?>><?= $e['fullname'] ?></option>
    <?php endwhile; ?>
  </select><br>
  <input type="number" step="0.01" name="amount" value="<?= $payment['amount'] ?>"><br>
  <input type="date" name="payment_date" value="<?= $payment['payment_date'] ?>"><br>
  <input type="text" name="method" value="<?= $payment['method'] ?>"><br>
  <textarea name="note"><?= $payment['note'] ?></textarea><br>
  <button name="update"class="btn-submi">Update Payment</button>
    </form>
  <div class="containe">
    <p>© 2025 Accountants System — All rights reserved.</p>
  </div>
    </body>
    </html>