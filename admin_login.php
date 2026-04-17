<?php
session_start();

$default_user = "admin";
$default_pass = "admin123";

$error = "";

if(isset($_POST['do_login'])){

    $username = isset($_POST['username']) ? trim($_POST['username']) : "";
    $password = isset($_POST['password']) ? trim($_POST['password']) : "";

    if($username === $default_user && $password === $default_pass){
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $error = "Invalid Username or Password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Login</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .login-box{
      max-width:450px;
      margin:60px auto;
      padding:22px;
      border-radius:16px;
      background:#fff;
      box-shadow:0 12px 28px rgba(0,0,0,0.10);
      border:1px solid #eee;
    }
    .login-box h2{margin-bottom:10px;color:#0d6efd;}
    .login-box label{font-weight:bold;display:block;margin-top:10px;margin-bottom:5px;color:#333;}
    .login-box input{width:100%;padding:10px 12px;border:1px solid #ddd;border-radius:10px;outline:none;}
    .login-box button{
      width:100%;
      margin-top:14px;
      padding:10px 14px;
      border:none;
      border-radius:10px;
      background:#0d6efd;
      color:#fff;
      font-weight:bold;
      cursor:pointer;
      font-size:16px;
    }
    .err{
      background:#ffe5e5;border:1px solid #ffb3b3;padding:10px;border-radius:10px;
      color:#b30000;margin:10px 0;font-weight:bold;
    }
    .hint{
      margin-top:12px;font-size:13px;color:#666;background:#f4f6f8;
      padding:10px;border-radius:10px;border:1px solid #eee;
    }
  </style>
</head>
<body>

<div class="navbar">

<div class="nav-left">

<h2>Bihar Scheme Portal</h2>

<span>Admin Login</span>

</div>

<div class="nav-right">

<a href="index.php">Home</a>

<a href="schemes.php">Schemes</a>

<a href="admin_login.php">Admin Login</a>

</div>

</div>

<div class="container">

  <div class="login-box">
    <h2>Admin Login</h2>
    <p style="color:#555;">Login to manage schemes</p>

    <?php if($error != ""){ ?>
      <div class="err"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST" action="admin_login.php">
      <label>Username</label>
      <input type="text" name="username" required>

      <label>Password</label>
      <input type="password" name="password" required>

      <button type="submit" name="do_login">Login</button>
    </form>
  </div>

</div>

</body>
</html>