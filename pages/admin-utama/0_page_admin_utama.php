
<?php
if (isset($_GET['data']) && $_GET['data'] === 'tiket-baru') {
    include 'page_tiket_baru.php';
} elseif (isset($_GET['data']) && $_GET['data'] === 'order-tiket') {
    include 'page_order_tiket.php';
} elseif (isset($_GET['data']) && $_GET['data'] === 'status-tiket') {
    include 'page_status_tiket.php';
} elseif (isset($_GET['data']) && $_GET['data'] === 'transaksi') {
    include 'page_transaksi.php';
} elseif (isset($_GET['data']) && $_GET['data'] === 'user') {
    include 'page_kelola_user.php';
} else {

    include '0_page_home.php';
}
