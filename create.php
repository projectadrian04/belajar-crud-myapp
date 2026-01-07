<?php 
require 'db/connection.php'; 

$nama = $_POST['nama']; 
$email = $_POST['email']; $umur = $_POST['umur']; $alamat = $_POST['alamat']; $sql = "INSERT INTO students (name, email, age, address) VALUES ('$nama', '$email', $umur, '$alamat')"; mysqli_query($conn, $sql); header("Location: index.php"); exit; 
$umur = $_POST['umur']; 
$alamat = $_POST['alamat']; 

$sql = "INSERT INTO students (name, email, age, address) VALUES ('$nama', '$email', $umur, '$alamat')"; 
    mysqli_query($conn, $sql); 

header("Location: index.php"); 
exit; 
?>