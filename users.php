<?php
// users.php (list)
include 'db.php';
$users = $conn->query("SELECT id,name,email,role,created_at FROM users");
?><h2>Users</h2>
<a href="add_user.php">Add User</a>
<table>
<tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Joined</th><th>Action</th></tr>
<?php while($u=$users->fetch_assoc()): ?>
<tr>
  <td><?= $u['id'] ?></td>
  <td><?= $u['name'] ?></td>
  <td><?= $u['email'] ?></td>
  <td><?= $u['role'] ?></td>
  <td><?= $u['created_at'] ?></td>
  <td><a href="edit_user.php?id=<?= $u['id'] ?>">Edit</a> | <a href="delete_user.php?id=<?= $u['id'] ?>">Delete</a></td>
</tr>
<?php endwhile; ?>
</table><?php
// add_user.php
include 'db.php';
if(isset($_POST['create'])){
  $name = $_POST['name'];
  $email = $_POST['email'];
  $role = $_POST['role'];
  $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
  $stmt = $conn->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)");
  $stmt->bind_param('ssss', $name, $email, $password, $role);
  $stmt->execute();
  header('Location: users.php');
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
    <a href="reports.php">Reports</a>
     <a href="export_payment.php">exports</a>
    <a href="logout.php" class="login-btn">Logout</a>
     </nav>
</header>
<form method="POST" class="form-group">
  <input name="name" required placeholder="Full name"><br>
  <input name="email" type="email" required placeholder="Email"><br>
  <input name="password" type="password" required placeholder="Password"><br>
  <select name="role"><option value="accountant">Accountant</option><option value="admin">Admin</option></select><br>
  <button name="create" class="btn-submit">Create</button>
</form>
  <div class="containe">
    <p>© 2025 Accountants System — All rights reserved.</p>
  </div>

<body>
  </html>