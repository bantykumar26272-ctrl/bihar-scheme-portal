
<?php
session_start();
include("db.php");

$totalSchemes = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM schemes"))['total'];

$totalUsers = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM users"))['total'];

$totalCategories = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(DISTINCT category) as total FROM schemes"))['total'];
?>

<!DOCTYPE html>

<html>

<head>

<title>Admin Dashboard</title>

<link rel="stylesheet" href="style.css">

</head>

<body>



<div class="navbar">

<div class="nav-left">

<h2>Bihar Scheme Portal</h2>

<span>Admin Dashboard</span>

</div>

<div class="nav-right">

<a href="admin_dashboard.php">Dashboard</a>


<a href="admin_logout.php">Logout</a>
<a href="report.php" class="btn">Download Report</a>
</div>

</div>




<div class="container">



<div class="card">

<h2>Welcome Admin ✅</h2>
<div class="hero-features">

<div class="feature">
<b><?php echo $totalSchemes; ?></b><br>
Total Schemes
</div>

<div class="feature">
<b><?php echo $totalUsers; ?></b><br>
Total Users
</div>

<div class="feature">
<b><?php echo $totalCategories; ?></b><br>
Categories
</div>

</div>

<br>



<a href="admin_add_scheme.php" class="btn">

Add Scheme

</a>



<a href="schemes.php" class="btn">

View Schemes

</a>



<a href="admin_manage_schemes.php" class="btn btn-admin">

Manage Schemes

</a>



</div>


</div>



</body>

</html>