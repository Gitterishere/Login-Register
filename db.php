<?php

$hostName = "localhost";
$dbUser = "root";
$dbPass = "";
$dbName = "login-register";

$conn = mysqli_connect($hostName,$dbUser,$dbPass,$dbName);

if(!$conn){
    die("Something Went Wrong.");
}

?>
