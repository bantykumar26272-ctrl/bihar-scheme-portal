<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: admin_login.php");
    exit();
}

include("db.php");

$result = mysqli_query($conn, "SELECT * FROM schemes ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Manage Schemes</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .actions a{
      margin-right:8px;
      text-decoration:none;
      font-weight:bold;
    }
    .editbtn{color:#0d6efd;}
    .delbtn{color:#dc3545;}
  </style>
</head>
<body>

<div class="navbar">

<div class="nav-left">

<h2>Bihar Scheme Portal</h2>

<span>Manage Schemes</span>

</div>

<div class="nav-right">

<a href="admin_dashboard.php">Dashboard</a>

<a href="admin_add_scheme.php">Add Scheme</a>

<a href="admin_logout.php">Logout</a>

</div>

</div>
<div class="container">
    <h2>Manage Schemes</h2>

  <div class="table-box">
<table class="scheme-table">  
      <tr>
        <th>s.no</th>
        <th>Scheme Name</th>
        <th>Category</th>
        <th>Action</th>
      </tr>

      <?php $sn=1; ?>
      <?php while($row = mysqli_fetch_assoc($result)) { ?>
      <tr>
        <td class="idcol"><?php echo $sn++; ?></td>
        <td><?php echo htmlspecialchars($row['scheme_name']); ?></td>
        <td><span class="badge"><?php echo htmlspecialchars($row['category']); ?></span></td>
        <td class="actions">
          <a href="admin_edit_scheme.php?id=<?php echo $row['id']; ?>" class="btn">

Edit

</a>


<a href="delete_scheme.php?id=<?php echo $row['id']; ?>" class="btn btn-admin"

onclick="return confirm('Are you sure you want to delete this scheme?');">

Delete

</a>
        </td>
      </tr>
      <?php } ?>
    </table>
    </div>
  </div>

  <div class="footer">
    Developed By: <b>Banty Kumar Choudhary</b>
  </div>
</div>

</body>
</html>