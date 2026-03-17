<?php

$servername = "localhost";
$username = "a1224085_transwod";
$password = "111111111";
$dbname = "a1224085_transwod";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if(!$conn)
{
    die("Connection Fialed". mysqli_connect_error());
}
else 
{
   
}
?>