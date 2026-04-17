<?php
session_start();
if(!isset($_SESSION['admin_logged_in'])){
    die("Access Denied!");
}

include("db.php");

if(!isset($_GET['id'])){
    die("Scheme ID missing!");
}

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM schemes WHERE id='$id'");

header("Location: admin_manage_schemes.php");
exit();
?>