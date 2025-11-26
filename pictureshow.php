<?php

include('dbconnect.php');

session_start();

if (!isset($_SESSION['username'])){
	header("Location: youmustlogin.php");
}

$username=$_GET['username'];
$query = "SELECT namefile,typefile,size,picture FROM users WHERE username = '$username'";
$result = mysqli_query($conn,$query) or die ('Error, query failed');

list($namefile,$type,$size,$content) = mysqli_fetch_array($result);

header("Content-length: $size");
header("Content-type: $type");
header("Content-Disposition: attachment; filename=$namefile");
echo $content;

?>