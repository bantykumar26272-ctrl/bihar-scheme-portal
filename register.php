<?php
include("db.php");

$msg = "";

if(isset($_POST['register']))
{
$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$sql = "INSERT INTO users (name, email, password)
VALUES ('$name', '$email', '$password')";

if(mysqli_query($conn,$sql)){
$msg = "Registration Successful!";
}else{
$msg = "Error!";
}
}
?><!DOCTYPE html><html>
<head>
<title>User Register</title>
<link rel="stylesheet" href="style.css">
</head><body><div class="login-box"><h2>User Registration</h2><form method="POST"><input type="text" name="name" placeholder="Enter Name" required><input type="email" name="email" placeholder="Enter Email" required><input type="password" name="password" placeholder="Enter Password" required><button name="register">Register</button>

</form><p style="text-align:center; color:green;">
<?php echo $msg; ?>
</p><p style="text-align:center;">
Already have account? <a href="login.php">Login</a>
</p></div></body>
</html>