<?php

include ("dbconnect.php");

$id = $_GET['id'];

$sql = "DELETE FROM users WHERE No = $id";

$result = mysqli_query($conn,$sql);

if($result){
    echo "Delete succeed";
} else {
    echo "Delete Succed";
}

header("location:input.php");
?>