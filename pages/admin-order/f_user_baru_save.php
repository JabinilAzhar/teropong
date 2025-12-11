<?php

$nama_user = mysqli_real_escape_string($conn, $_POST['nama_user']);
$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Hash password dengan bcrypt
$role = mysqli_real_escape_string($conn, $_POST['role']);

$timestamp = date("Y-m-d H:i:s");

// Cek apakah username sudah ada di database
$cek_username = "SELECT COUNT(*) AS jumlah FROM tb_accounts WHERE username = '$username' AND  (del_status != 'deleted' OR del_status IS NULL)";
$result_cek = mysqli_query($conn, $cek_username);
$row = mysqli_fetch_assoc($result_cek);

if ($row['jumlah'] > 0) {
    echo '<div class="alert alert-danger" role="alert">Username Sudah Ada!</div>';
} else {
    // Jika username belum ada, lakukan insert
    $sql = "INSERT INTO tb_accounts (uuid, nama_user, username, password, role, created_at)
            VALUES ('$uuid','$nama_user', '$username', '$password', '$role', '$timestamp')";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo '<div class="alert alert-success" role="alert">Akun Baru Berhasil dibuat !!</div>';
    } else {
        echo '<div class="alert alert-danger" role="alert"> ERROR : "' . $conn->error . '" </div>';
    }
}
