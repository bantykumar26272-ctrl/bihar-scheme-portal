<?php

session_start();
include("db.php");

if(isset($_POST['login']))
{

$email = $_POST['email'];
$password = $_POST['password'];

$query = "SELECT * FROM users WHERE email='$email' AND password='$password'";

$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result)>0)
{

$_SESSION['user']=$email;

header("location:index.php");

}
else
{

echo "<script>alert('Login Failed')</script>";

}

}

?>

<!DOCTYPE html>
<html>

<head>

<title>User Login</title>

<link rel="stylesheet" href="style.css">

</head>

<body>


<div class="login-box">

<h2>User Login</h2>

<form method="POST">

<input type="email" name="email" placeholder="Enter Email" required>

<input type="password" name="password" placeholder="Enter Password" required>

<button type="submit" name="login">Login</button>

</form>
<p style="text-align:center; margin-top:10px;">
<a href="forgot_password.php">Forgot Password?</a>
</p>
<p style="text-align:center;">
New User? <a href="register.php">Register Here</a>
</p>
</div>


</body>

</html>