
<?php

// if (isset($_GET['data']) && $_GET['data'] === 'tiket-baru' && $role == 'admin') {
//     include 'page_tiket_baru.php';
// } elseif (isset($_GET['data']) && $_GET['data'] === 'order-tiket' && ($role == 'pegawai')) {
//     include 'page_order_tiket.php';
// } elseif (isset($_GET['data']) && $_GET['data'] === 'status-tiket' && ($role == 'admin' || $role == 'pegawai')) {
//     include 'page_status_tiket.php';
// } elseif (isset($_GET['data']) && $_GET['data'] === 'transaksi' && ($role == 'admin' || $role == 'pegawai')) {
//     include 'page_transaksi.php';
// } elseif (isset($_GET['data']) && $_GET['data'] === 'user' && $role == 'admin') {
//     include 'page_kelola_user.php';
// } else {

//     include '0_page_home.php';
// }

$pages = [
    'tiket-baru'   => 'page_tiket_baru.php',
    'tiket-edit'   => 'page_tiket_edit.php',
    'order-tiket'  => 'page_order_tiket.php',
    'status-tiket' => 'page_status_tiket.php',
    'transaksi'    => 'page_transaksi.php',
    'user'         => 'page_kelola_user.php',
    'user-edit'    => 'page_edit_user.php'
];

$allowed_roles = [
    'tiket-baru'   => ['admin'],
    'tiket-edit'   => ['admin'],
    'order-tiket'  => ['admin', 'pegawai'],
    'status-tiket' => ['admin', 'pegawai'],
    'transaksi'    => ['admin', 'pegawai'],
    'user'         => ['admin'],
    'user-edit'    => ['admin']
];

$page = $_GET['data'] ?? '';
include in_array($role, $allowed_roles[$page] ?? []) ? $pages[$page] : '0_page_home.php';
