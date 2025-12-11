<?php

$uuid = mysqli_real_escape_string($conn, $_POST['uuid']);
$harga_tiket = mysqli_real_escape_string($conn, $_POST['harga_tiket']);
$harga_tiket = str_replace('.', '', $harga_tiket);
$durasi_tiket = mysqli_real_escape_string($conn, $_POST['durasi_tiket']);

$timestamp = date("Y-m-d H:i:s");

// Update data berdasarkan UUID
$sql = "UPDATE tb_harga_tiket SET 
            harga_tiket = '$harga_tiket', 
            durasi_tiket = '$durasi_tiket'
        WHERE uuid = '$uuid'";

$result = mysqli_query($conn, $sql);

if ($result) {
    echo '<div class="alert alert-success" role="alert">Tiket Berhasil Diperbarui!</div>';
} else {
    echo '<div class="alert alert-danger" role="alert">ERROR: "' . $conn->error . '"</div>';
}
