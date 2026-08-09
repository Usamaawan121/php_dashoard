<?php 
include("config.php");
$id = $_GET['id'];
$query = "DELETE FROM `categories` WHERE `id` = '$id'";
$res = mysqli_query($con,$query);
header('location:category_read.php');


?>