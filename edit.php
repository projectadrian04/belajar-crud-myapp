<?php 
require 'db/connection.php'; 

$id = isset($_GET['id']) ? intval($_GET['id']) : 0; 
$sql = "SELECT * FROM students WHERE id = $id"; 
$result = mysqli_query($conn, $sql); 
$data = mysqli_fetch_assoc($result); 
?> 

<form action="update.php" method="POST"> 
    <input type="hidden" name="id" value="<?= $data['id']; ?>"> <br> 
    
    <label>Nama :</label> 
    <input type="text" name="nama" value="<?= $data['name']; ?>"> <br> 
    
    <label>Email :</label> 
    <input type="email" name="email" value="<?= $data['email']; ?>"> <br> 
    
    <label>Umur :</label> 
    <input type="number" name="umur" value="<?= $data['age']; ?>"> <br> 
    
    <label>Alamat :</label> 
    <input type="text" name="alamat" value="<?= $data['address']; ?>"> <br> 
    
    <button type="submit">Update</button> 
</form>