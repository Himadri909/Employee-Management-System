<?php
$server = "localhost";
$user = "root";
$password = "";
$db = "employee";

$conn = mysqli_connect($server,$user,$password,$db);

if(!$conn){
    echo "Connection failed" .mysqli_connect_error();
}

?>