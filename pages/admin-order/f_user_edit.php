<?php

$uuid = mysqli_real_escape_string($conn, $_POST['uuid']);
$nama_user = mysqli_real_escape_string($conn, $_POST['nama_user']);
$username = mysqli_real_escape_string($conn, $_POST['username']);
$role = mysqli_real_escape_string($conn, $_POST['role']);
$password = isset($_POST['password']) && !empty($_POST['password']) ? password_hash($_POST['password'], PASSWORD_BCRYPT) : null;

$timestamp = date("Y-m-d H:i:s");

// Cek apakah username sudah digunakan oleh akun lain
$cek_username = "SELECT COUNT(*) AS jumlah FROM tb_accounts WHERE username = '$username' AND uuid != '$uuid' AND (del_status != 'deleted' OR del_status IS NULL)";
$result_cek = mysqli_query($conn, $cek_username);
$row = mysqli_fetch_assoc($result_cek);

if ($row['jumlah'] > 0) {
    echo '<div class="alert alert-danger" role="alert">Username Sudah Digunakan!</div>';
} else {
    // Buat query update
    $sql = "UPDATE tb_accounts SET 
                nama_user = '$nama_user', 
                username = '$username', 
                role = '$role'";

    // Jika password diinputkan, tambahkan ke query
    if ($password !== null) {
        $sql .= ", password = '$password'";
    }

    $sql .= " WHERE uuid = '$uuid'";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo '<div class="alert alert-success" role="alert">Akun Berhasil Diperbarui!</div>';
    } else {
        echo '<div class="alert alert-danger" role="alert">ERROR: "' . $conn->error . '"</div>';
    }
}
