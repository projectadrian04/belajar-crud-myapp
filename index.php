<?php 
require 'db/connection.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Form Input Siswa</h1>
    <form action="submit.php" method="POST">
        <label>Nama Lengkap :</label>
        <input type="text" name="nama_lengkap"> <br>

        <label>Alamat :</label>
        <input type="text" name="alamat"> <br>

        <label>Email :</label>
        <input type="email" name="email"> <br>

        <label>No. HP :</label>
        <input type="text" name="no_hp"> <br>

        <label>Isi Pesan :</label>
        <textarea name="content"></textarea> <br>

        <button type="submit">Submit</button>
    </form>

    <h2>Data Siswa</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>No</th> 
            <th>Nama</th> 
            <th>Email</th> 
            <th>Umur</th> 
            <th>Alamat</th> 
            <th>Aksi</th>
        </tr>
        
        <?php 
        $sql = "SELECT * FROM students";
        $result = mysqli_query($conn, $sql);
        $no = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>"; 
            echo "<td>$no</td>"; 
            echo "<td>{$row['name']}</td>"; 
            echo "<td>{$row['email']}</td>"; 
            echo "<td>{$row['age']}</td>"; 
            echo "<td>{$row['address']}</td>"; 
            echo "<td> 
                    <a href='edit.php?id={$row['id']}'>Edit</a> | 
                    <a href='delete.php?id={$row['id']}' onclick=\"return confirm('Yakin mau dihapus?')\">Hapus</a> 
                </td>"; 
                echo "</tr>";
                $no++;
        }
        ?>
    </table>
</body>
</html>