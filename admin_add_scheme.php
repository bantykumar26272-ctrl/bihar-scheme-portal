<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: admin_login.php");
    exit();
}

include("db.php");

$msg = "";

if(isset($_POST['save'])){
    $scheme_name = $_POST['scheme_name'];
    $category = $_POST['category'];
    $eligibility = $_POST['eligibility'];
    $benefits = $_POST['benefits'];
    $documents = $_POST['documents'];
    $apply_link = $_POST['apply_link'];

    $query = "INSERT INTO schemes (scheme_name, category, eligibility, benefits, documents, apply_link)
              VALUES ('$scheme_name', '$category', '$eligibility', '$benefits', '$documents', '$apply_link')";

    if(mysqli_query($conn, $query)){
        $msg = "✅ Scheme added successfully!";
    } else {
        $msg = "❌ Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Add Scheme</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .form-box{
      max-width:800px;
      margin:30px auto;
      background:#fff;
      border:1px solid #eee;
      border-radius:14px;
      padding:20px;
      box-shadow:0 10px 26px rgba(0,0,0,0.08);
    }
    .form-box label{
      display:block;
      margin-top:10px;
      font-weight:bold;
      color:#333;
    }
    .form-box input, .form-box textarea{
      width:100%;
      padding:10px 12px;
      margin-top:6px;
      border:1px solid #ddd;
      border-radius:10px;
      outline:none;
    }
    .form-box textarea{height:90px}
    .msg{
      margin-top:10px;
      padding:10px;
      border-radius:10px;
      font-weight:bold;
      background:#eaffea;
      border:1px solid #b6f0b6;
      color:#0b6b0b;
    }
    .msg.err{
      background:#ffe5e5;
      border:1px solid #ffb3b3;
      color:#b30000;
    }
    .btn-row{
      display:flex;
      gap:10px;
      flex-wrap:wrap;
      margin-top:14px;
    }
  </style>
</head>
<body>

<div class="navbar">

<div class="nav-left">

<h2>Bihar Scheme Portal</h2>

<span>Add Scheme</span>

</div>

<div class="nav-right">

<a href="admin_dashboard.php">Dashboard</a>

<a href="admin_manage_schemes.php">Manage Schemes</a>

<a href="admin_logout.php">Logout</a>

</div>

</div>

<div class="container">

  <div class="form-box">
    <h2 style="color:#0d6efd;">Add New Scheme</h2>
    <p style="color:#555;">Fill details carefully and click Save.</p>

    <?php if($msg != ""){ ?>
      <div class="msg"><?php echo $msg; ?></div>
    <?php } ?>

    <form method="POST">
      <label>Scheme Name</label>
      <input type="text" name="scheme_name" required>

      <label>Category</label>
      <input type="text" name="category" required>

      <label>Eligibility</label>
      <textarea name="eligibility" required></textarea>

      <label>Benefits</label>
      <textarea name="benefits" required></textarea>

      <label>Required Documents</label>
      <textarea name="documents" required></textarea>

      <label>Apply Link (Optional)</label>
      <input type="text" name="apply_link" placeholder="https://...">

      <div class="btn-row">
        <button class="btn" type="submit" name="save">Save Scheme</button>
        <a class="btn" style="background:#6c757d;" href="admin_dashboard.php">Back</a>
      </div>
    </form>
  </div>

  <div class="footer">
    Developed By: <b>Banty Kumar Choudhary</b>
  </div>

</div>

</body>
</html>