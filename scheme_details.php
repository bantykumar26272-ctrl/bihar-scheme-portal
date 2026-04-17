<?php
include("db.php");

if(!isset($_GET['id'])){
    die("Scheme ID not found!");
}

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM schemes WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

if(!$row){
    die("Scheme not found!");
}

$link = trim($row['apply_link']);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Scheme Details</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .detail-grid{
      display:grid;
      grid-template-columns: 1fr;
      gap:14px;
      margin-top:14px;
    }
    .detail-box{
      background:#fff;
      border:1px solid #eee;
      border-radius:14px;
      padding:16px;
      box-shadow:0 8px 24px rgba(0,0,0,0.06);
    }
    .detail-title{
      display:flex;
      justify-content:space-between;
      align-items:flex-start;
      gap:10px;
      flex-wrap:wrap;
      margin-bottom:8px;
    }
    .detail-title h2{
      color:#0d6efd;
      font-size:22px;
      margin:0;
    }
    .tag{
      display:inline-block;
      padding:6px 12px;
      border-radius:999px;
      background:#e7f1ff;
      border:1px solid #cfe2ff;
      color:#0d6efd;
      font-weight:bold;
      font-size:12px;
    }
    .text{
      color:#444;
      line-height:1.6;
      margin-top:8px;
    }
    .btn-row{
      display:flex;
      gap:10px;
      flex-wrap:wrap;
      margin-top:12px;
    }
    .btn-outline{
      display:inline-block;
      padding:10px 14px;
      border-radius:10px;
      text-decoration:none;
      font-weight:bold;
      border:2px solid #0d6efd;
      color:#0d6efd;
      background:#fff;
    }
    .btn-outline:hover{opacity:.9}
  </style>
</head>
<body>

<div class="navbar">
  <div class="wrap">
    <div class="brand">
      Bihar Scheme Portal
      <span>Scheme Details</span>
    </div>
    <div class="nav-links">
      <a href="index.php">Home</a>
      <a href="schemes.php">Schemes</a>
      <a href="admin_login.php">Admin</a>
    </div>
  </div>
</div>

<div class="container">

  <div class="card">
    <div class="detail-title">
      <h2><?php echo htmlspecialchars($row['scheme_name']); ?></h2>
      <span class="tag"><?php echo htmlspecialchars($row['category']); ?></span>
    </div>

    <div class="detail-grid">

      <div class="detail-box">
        <div class="label"><b>Eligibility</b></div>
        <div class="text"><?php echo nl2br(htmlspecialchars($row['eligibility'])); ?></div>
      </div>

      <div class="detail-box">
        <div class="label"><b>Benefits</b></div>
        <div class="text"><?php echo nl2br(htmlspecialchars($row['benefits'])); ?></div>
      </div>

      <div class="detail-box">
        <div class="label"><b>Required Documents</b></div>
        <div class="text"><?php echo nl2br(htmlspecialchars($row['documents'])); ?></div>
      </div>

      <?php if(!empty($link)) { ?>
      <div class="detail-box">
        <div class="label"><b>Apply Link</b></div>
        <div class="text">
          <a class="btn" href="<?php echo htmlspecialchars($link); ?>" target="_blank">
            Open Official Link
          </a>
          <p style="margin-top:10px;color:#666;font-size:13px;">
            Note: Link availability depends on the government portal server.
          </p>
        </div>
      </div>
      <?php } ?>

    </div>

    <div class="btn-row">
      <a class="btn-outline" href="schemes.php">⬅ Back to Schemes</a>
      <a class="btn" href="index.php">Home</a>
    </div>
  </div>

  <div class="footer">
    Bihar Government Scheme Awareness System | Developed By <b>Banty Kumar</b>
  </div>

</div>

</body>
</html>