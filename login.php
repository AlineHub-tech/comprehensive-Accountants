<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<form method="POST" class="form-group">
	<h1>LOGIN FORM</h1>
<input type="text" name="username"placeholder="enter user name"><br>
<input type="password" name="password"placeholder="enter user password"><br>
<input type="email" name="email"placeholder="enter user email"><br>
<input type="submit" name="login"value="login" class="btn-submit">
</form>		
</body>
</html>
<?php
session_start();
include 'db.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['user'] = $row['email'];
            header('Location: index.html');
        } else {
            $error = "Invalid password";
        }
    } else {
        $error = "User not found";
    }
}
?>