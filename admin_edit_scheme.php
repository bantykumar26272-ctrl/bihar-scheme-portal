<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])){
    header("Location: admin_login.php");
    exit();
}

include("db.php");

if(!isset($_GET['id'])){
    die("Scheme ID missing!");
}

$id = $_GET['id'];

$res = mysqli_query($conn, "SELECT * FROM schemes WHERE id='$id'");
$row = mysqli_fetch_assoc($res);

if(!$row){
    die("Scheme not found!");
}

$msg = "";

if(isset($_POST['update'])){
    $scheme_name = $_POST['scheme_name'];
    $category = $_POST['category'];
    $eligibility = $_POST['eligibility'];
    $benefits = $_POST['benefits'];
    $documents = $_POST['documents'];
    $apply_link = $_POST['apply_link'];

    $q = "UPDATE schemes SET
            scheme_name='$scheme_name',
            category='$category',
            eligibility='$eligibility',
            benefits='$benefits',
            documents='$documents',
            apply_link='$apply_link'
          WHERE id='$id'";

    if(mysqli_query($conn, $q)){
        $msg = "✅ Scheme updated successfully!";
        $res = mysqli_query($conn, "SELECT * FROM schemes WHERE id='$id'");
        $row = mysqli_fetch_assoc($res);
    } else {
        $msg = "❌ Update failed!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Scheme</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .form-box{
      max-width:900px;
      margin:30px auto;
      background:#fff;
      border:1px solid #eee;
      border-radius:14px;
      padding:20px;
      box-shadow:0 10px 26px rgba(0,0,0,0.08);
    }
    label{display:block;margin-top:10px;font-weight:bold}
    input, textarea{
      width:100%;
      padding:10px 12px;
      margin-top:6px;
      border:1px solid #ddd;
      border-radius:10px;
      outline:none;
    }
    textarea{height:90px}
    .msg{
      margin:10px 0;
      padding:10px;
      border-radius:10px;
      font-weight:bold;
      background:#eaffea;
      border:1px solid #b6f0b6;
      color:#0b6b0b;
    }
  </style>
</head>
<body>

<div class="navbar">
  <div class="wrap">
    <div class="brand">
      Bihar Scheme Portal
      <span>Edit Scheme</span>
    </div>
    <div class="nav-links">
      <a href="admin_manage_schemes.php">Manage</a>
      <a href="admin_dashboard.php">Dashboard</a>
      <a href="admin_logout.php">Logout</a>
    </div>
  </div>
</div>

<div class="container">
  <div class="form-box">
    <h2 style="color:#0d6efd;">Edit Scheme (ID: <?php echo $row['id']; ?>)</h2>

    <?php if($msg != ""){ ?>
      <div class="msg"><?php echo $msg; ?></div>
    <?php } ?>

    <form method="POST">
      <label>Scheme Name</label>
      <input type="text" name="scheme_name" value="<?php echo htmlspecialchars($row['scheme_name']); ?>" required>

      <label>Category</label>
      <input type="text" name="category" value="<?php echo htmlspecialchars($row['category']); ?>" required>

      <label>Eligibility</label>
      <textarea name="eligibility" required><?php echo htmlspecialchars($row['eligibility']); ?></textarea>

      <label>Benefits</label>
      <textarea name="benefits" required><?php echo htmlspecialchars($row['benefits']); ?></textarea>

      <label>Required Documents</label>
      <textarea name="documents" required><?php echo htmlspecialchars($row['documents']); ?></textarea>

      <label>Apply Link (Optional)</label>
      <input type="text" name="apply_link" value="<?php echo htmlspecialchars($row['apply_link']); ?>">

      <div style="margin-top:14px;">
        <button class="btn" type="submit" name="update">Update Scheme</button>
        <a class="btn" style="background:#6c757d;margin-left:10px;" href="admin_manage_schemes.php">Back</a>
      </div>
    </form>

  </div>

  <div class="footer">
    Developed By: <b>Banty Kumar Choudhary</b>
  </div>
</div>

</body>
</html>