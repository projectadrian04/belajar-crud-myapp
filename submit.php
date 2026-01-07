<?php
require 'db/connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_lengkap = htmlspecialchars($_POST['nama_lengkap']);
    $alamat = htmlspecialchars(trim($_POST['alamat']));
    $email = htmlspecialchars($_POST['email']);
    $no_hp = htmlspecialchars($_POST['no_hp']);
    $content = htmlspecialchars($_POST['content']);

    $error = [];

    if (empty($nama_lengkap)) {
        $error[] = "Nama Lengkap wajib diisi.";
    }

    if (!preg_match("/^[a-zA-Z0-9._%+-]+@gmail\.com$/", $email)) {
        $error[] = "Email harus menggunakan domain @gmail.com.";
    }

    if (!empty($no_hp) && !preg_match("/^[0-9]+$/", $no_hp)) {
        $error[] = "No. HP hanya boleh berisi angka.";
    }

    if (!empty($error)) {
        echo "<h3>Terjadi kesalahan:</h3><ul>";
        foreach ($error as $err) {
            echo "<li>" . $err . "</li>";
        }   
        echo "</ul>";
        echo "<a href='index.php'>Kembali ke formulir</a>";
    
    } else {
        $sql = "INSERT INTO students (name, email, age, address) VALUES ('$nama_lengkap', '$email', 0, '$alamat')";
        $result = mysqli_query($conn, $sql);
        
        if ($result) {
            echo "<p>Data siswa berhasil disimpan.</p>";
            echo "<table border='1' cellpadding='8' cellspacing='0'>";
            echo "<tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>No. HP</th>
                    <th>Alamat</th>
                    <th>Pesan</th>
                </tr>";
            echo "<tr>
                    <td>$nama_lengkap</td>
                    <td>$email</td>
                    <td>$no_hp</td>
                    <td>$alamat</td>
                    <td>$content</td>
                </tr>";
            echo "</table>";
        } else {
            echo "<p>Gagal menyimpan data: " . mysqli_error($conn);
        }
    }
} else {
    echo "Metode request tidak valid.";
}
?>