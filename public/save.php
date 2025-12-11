<?php
include('../conn.php');
include('../includes/cek-akses.php');
// include('../vendor/autoload.php');




function generateUUIDv4()
{
    $data = random_bytes(16);
    $data[6] = chr((ord($data[6]) & 0x0f) | 0x40); // Versi 4
    $data[8] = chr((ord($data[8]) & 0x3f) | 0x80); // Variant RFC 4122

    $uuid = sprintf(
        '%02x%02x%02x%02x-%02x%02x-%02x%02x-%02x%02x-%02x%02x%02x%02x%02x%02x',
        ord($data[0]),
        ord($data[1]),
        ord($data[2]),
        ord($data[3]),
        ord($data[4]),
        ord($data[5]),
        ord($data[6]),
        ord($data[7]),
        ord($data[8]),
        ord($data[9]),
        ord($data[10]),
        ord($data[11]),
        ord($data[12]),
        ord($data[13]),
        ord($data[14]),
        ord($data[15])
    );

    return $uuid;
}

$uuid = generateUUIDv4();


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        // Token tidak valid, blokir akses
        header('HTTP/1.0 403 Forbidden');
        exit('Invalid CSRF token');
    }
}




// Validate and sanitize the 'key' parameter
$key = isset($_POST['key']) ? $_POST['key'] : '';
if ($_SERVER["REQUEST_METHOD"] === "POST" && $key == 'tiketBaru') {
    include('../pages/admin-order/f_tiket_baru_save.php');
} elseif ($_SERVER["REQUEST_METHOD"] === "POST" && $key == 'tiketEdit') {
    include('../pages/admin-order/f_tiket_edit.php');
} elseif ($_SERVER["REQUEST_METHOD"] === "POST" && $key == 'orderTiket') {
    include('../pages/admin-order/f_tiket_order_save.php');
} elseif ($_SERVER["REQUEST_METHOD"] === "POST" && $key == 'userBaru') {
    include('../pages/admin-order/f_user_baru_save.php');
} elseif ($_SERVER["REQUEST_METHOD"] === "POST" && $key == 'deleteUser') {
    include('../pages/admin-order/f_user_delete.php');
} elseif ($_SERVER["REQUEST_METHOD"] === "POST" && $key == 'userEdit') {
    include('../pages/admin-order/f_user_edit.php');
} else {

    header("Location: app");
    exit();
}


$conn->close();
