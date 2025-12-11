<?php
include '../conn.php'; // Pastikan ini mengarah ke file koneksi database Anda

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $hari = $_POST['hari'];
    $sesi = $_POST['sesi'];
    $type = $_POST['type'];
    $value = $_POST['value'];
    $id_device = $_POST['id_device']; // Ambil id_device dari POST

    // Sanitasi input untuk mencegah SQL injection
    $hari = mysqli_real_escape_string($conn, $hari);
    $sesi = mysqli_real_escape_string($conn, $sesi);
    $type = mysqli_real_escape_string($conn, $type);
    $value = mysqli_real_escape_string($conn, $value);
    $id_device = mysqli_real_escape_string($conn, $id_device);

    // Tentukan nama kolom berdasarkan type
    $column = '';
    switch ($type) {
        case 'start':
            $column = 'time_start';
            break;
        case 'limit':
            $column = 'time_limit';
            break;
        case 'end':
            $column = 'time_end';
            break;
        case 'status':
            $column = 'status';
            break;
        default:
            echo "Invalid type";
            exit;
    }

    // Update data sesi
    $sql = "UPDATE tb_sesi_waktu SET $column = '$value' WHERE hari = '$hari' AND sesi = '$sesi' AND id_device = '$id_device'";

    if ($conn->query($sql) === TRUE) {
        echo "Data berhasil diperbarui!";
    } else {
        echo "Error: " . $conn->error;
    }
}
