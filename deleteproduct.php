<?php
include "connection.php";
$delid=$_GET['id'];
echo $delid;

$sql="delete from shopping where id=$delid";
mysqli_query($conn,$sql)or die('Query failed');
header('location:viewproduct.php');
exit();

?>