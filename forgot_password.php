<?php
include("db.php");

$msg = "";

if(isset($_POST['reset']))
{
$email = $_POST['email'];
$newpass = $_POST['password'];

$q = "UPDATE users SET password='$newpass' WHERE email='$email'";

if(mysqli_query($conn,$q)){
$msg = "✅ Password Updated Successfully!";
}else{
$msg = "❌ Error! Try again.";
}
}
?><!DOCTYPE html><html>
<head>
<title>Forgot Password</title>
<link rel="stylesheet" href="style.css">
</head><body><div class="login-box"><h2>Forgot Password</h2><form method="POST"><input type="email" name="email" placeholder="Enter Your Email" required><input type="password" name="password" placeholder="Enter New Password" required><button type="submit" name="reset">Reset Password</button>

</form><p style="text-align:center; color:green; margin-top:10px;">
<?php echo $msg; ?>
</p><p style="text-align:center;">
<a href="login.php">⬅ Back to Login</a>
</p></div></body>
</html>