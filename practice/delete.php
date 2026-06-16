<?php

$id = $_GET['id'];

$conn = mysqli_connect("localhost" , "root" , "", "ems2");
$sql = "delete  from employees where id = $id";
$query = mysqli_query($conn, $sql);
header("Location:index.php");
?>