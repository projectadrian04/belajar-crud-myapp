<?php 
require 'db/connection.php'; 

$id = isset($_GET['id']) ? intval($_GET['id']) : 0; $sql = "DELETE FROM students WHERE id = $id"; mysqli_query($conn, $sql); header("Location: index.php"); exit; 

$sql = "DELETE FROM students WHERE id = $id"; 
mysqli_query($conn, $sql); 

header("Location: index.php"); 
exit; 
?>