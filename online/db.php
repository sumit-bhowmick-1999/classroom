<?php

$host = "localhost";
$user = "krishnj_vis123";
$pass = "HhfA3jFGhcAvpdLJvTfw";
$db   = "krishnj_vishal";

$conn = mysqli_connect($host,$user,$pass,$db);

if(!$conn){
die("Connection Failed: " . mysqli_connect_error());
}

?>