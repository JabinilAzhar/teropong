<?php
$harga_tiket = mysqli_real_escape_string($conn, $_POST['harga_tiket']);
$harga_tiket = str_replace('.', '', $harga_tiket);
$durasi_tiket = mysqli_real_escape_string($conn, $_POST['durasi_tiket']);



$timestamp = date("Y-m-d H:i:s");



$sql = "INSERT INTO tb_harga_tiket (uuid, harga_tiket, durasi_tiket)
VALUES ('$uuid', '$harga_tiket', '$durasi_tiket')";


$result = mysqli_query($conn, $sql); // $conn adalah conn ke database

if ($result) {
    echo '<div class="alert alert-success" role="alert">Tiket Baru Berhasil dibuat!!</div>';
} else {
    echo '<div class="alert alert-danger" role="alert"> ERROR : "' . $conn->error . '" </div>';
}
