<?php
header('Content-Type: application/json');

$action = isset($_GET['action']) ? $_GET['action'] : null;

switch ($action) {
    case 'time':
        echo json_encode([
            "status" => "success",
            "time" => date('Y-m-d H:i:s')
        ]);
        break;

    case 'hello':
        $nama = $_GET['nama'] ?? "Tamu";
        echo json_encode([
            "status" => "success",
            "message" => "Halo, $nama!"
        ]);
        break;

    case 'date':
        echo json_encode([
            "status" => "success",
            "today" => date('l, d F Y')
        ]);
        break;
    
    default:
        echo json_encode([
            "status" => "error",
            "message" => "Aksi tidak dikenali."
        ]);
    
}
?>