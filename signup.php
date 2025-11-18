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
<input type="text" name="username"placeholder="enter user name"><br>
<input type="password" name="password"placeholder="enter user password"><br>
<input type="email" name="email"placeholder="enter user email"><br>
<input type="submit" name="signup"value="signup" class="btn-submit">
</form>		
</body>
</html>
<?php
include 'db.php';
if (isset($_POST['signup'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $sql = "INSERT INTO users(name, email, password) VALUES('$name', '$email', '$password')";
    if ($conn->query($sql)) {
        header('Location: login.php');
    } else {
        echo 'Error: ' . $conn->error;
    }
}
?>