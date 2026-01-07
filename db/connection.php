<?php 
$host = "localhost"; 
$username = "root"; 
$password = ""; 
$database = "schooll"; 

$conn = mysqli_connect($host, $username, $password, $database); 

if (!$conn) { 
    die("Tidak dapat terhubung ke database."); 
} 
?>