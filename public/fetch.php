<?php
include('../conn.php');
include('../includes/cek-akses.php');

// $idPonpesEncrypted = isset($_GET['id_ponpes']) ? $_GET['id_ponpes'] : '';

// function decryptId($idPonpesEncrypted, $keyPonpes)
// {
//     $cipher = "aes-256-cbc";
//     list($encrypted_data, $iv) = explode('::', base64_decode($idPonpesEncrypted), 2);
//     return openssl_decrypt($encrypted_data, $cipher, $keyPonpes, 0, $iv);
// }

// $idPonpesDecrypted = decryptId($_GET['id_ponpes'], $keyPonpes);

// Validate and sanitize the 'key' parameter
$key = isset($_GET['key']) ? $_GET['key'] : '';
if ($_SERVER["REQUEST_METHOD"] === "GET" && $key == 'fetchStatusTiket') {
    include('../pages/admin-order/fetch_status_tiket.php');
} elseif ($_SERVER["REQUEST_METHOD"] === "GET" && $key == 'fetchTransaksi') {
    include('../pages/admin-order/fetch_transaksi.php');
} elseif ($_SERVER["REQUEST_METHOD"] === "GET" && $key == 'cekUsername') {
    include('../pages/admin-order/fetch_cek_username.php');
} else {
    header("Location: app");
    exit();
}


$conn->close();
