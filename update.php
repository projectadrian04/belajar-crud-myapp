<?php 
require 'db/connection.php'; 

$id = intval($_POST['id']); 
$nama = $_POST['nama']; 
$email = $_POST['email']; $umur = $_POST['umur']; $alamat = $_POST['alamat']; $sql = "UPDATE students SET name = '$nama', email = '$email', age = $umur, address = '$alamat' WHERE id = $id"; mysqli_query($conn, $sql); header("Location: index.php"); exit; 
$umur = $_POST['umur']; 
$alamat = $_POST['alamat']; 

$sql = "UPDATE students 
    SET name = '$nama', 
        email = '$email', 
        age = $umur, 
        address = '$alamat' 
    WHERE id = $id"; 
    
mysqli_query($conn, $sql); 

header("Location: index.php"); 
exit; 
?>