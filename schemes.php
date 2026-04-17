<?php
include("db.php");
if(isset($_GET['search'])){
    $search = $_GET['search'];
    $result = mysqli_query($conn,
        "SELECT * FROM schemes 
         WHERE scheme_name LIKE '%$search%' 
         OR category LIKE '%$search%'");
} else {
    $result = mysqli_query($conn,
        "SELECT * FROM schemes ORDER BY id ASC");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Schemes</title>

    <link rel="stylesheet" href="style.css">
    
</head>
<body>

<div class="container">
    <h2>All Bihar Government Schemes</h2>
    <form method="GET" action="">
    <input type="text" name="search" 
           placeholder="Search scheme..."
           style="padding:8px; width:250px;">
    <button type="submit">Search</button>
</form>
<br>

    <table>
        <tr>
            <th>ID</th>
            <th>Scheme Name</th>
            <th>Category</th>
            <th>Action</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['scheme_name']; ?></td>
            <td><?php echo $row['category']; ?></td>
            <td>
                <a href="scheme_details.php?id=<?php echo $row['id']; ?>">View Details</a>
            </td>
        </tr>
        <?php } ?>
    </table>

    <br>
    <a href="index.php">⬅ Back to Home</a>
</div>
<div class="footer">
  Developed By: <b>Banty Kumar Choudhary</b> | BSc IT (Final Year)
</div>
</body>
</html>