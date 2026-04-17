<?php
include("db.php");

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="schemes_report.csv"');

$output = fopen("php://output", "w");

fputcsv($output, array('ID','Scheme Name','Category'));

$res = mysqli_query($conn,"SELECT * FROM schemes");

while($row = mysqli_fetch_assoc($res)){
fputcsv($output, $row);
}

fclose($output);
?>