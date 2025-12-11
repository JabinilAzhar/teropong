<?php
include '../conn.php'; // Pastikan ini mengarah ke file koneksi database Anda

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $hari = $_POST['hari'];
    $sesi = $_POST['sesi'];
    $status = $_POST['status'];
    $id_device = $_POST['id_device']; // Ambil id_device dari POST

    // Sanitasi input untuk mencegah SQL injection
    $hari = mysqli_real_escape_string($conn, $hari);
    $sesi = mysqli_real_escape_string($conn, $sesi);
    $status = mysqli_real_escape_string($conn, $status);
    $id_device = mysqli_real_escape_string($conn, $id_device);

    // Update status
    $sql = "UPDATE tb_sesi_waktu SET status = '$status' WHERE hari = '$hari' AND sesi = '$sesi' AND id_device = '$id_device'";

    if ($conn->query($sql) === TRUE) {
        echo "Status berhasil diperbarui";
    } else {
        echo "Error: " . $conn->error;
    }

    $conn->close();
}
