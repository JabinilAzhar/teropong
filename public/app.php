<?php


include '../includes/cek-akses.php';
include '../conn.php';

$nama_user = $_SESSION['user']['nama_user'];
$username = $_SESSION['user']['username'];
$id_user = $_SESSION['user']['id_user'];
$role = $_SESSION['user']['role'] ?? '';



include '../includes/header.php';
include '../includes/sidebar.php';
// include 'auto-refresh.php';
?>

<!-- Start::app-content -->
<div class="main-content app-content">
    <div class="container-fluid">

        <?php
        if (isset($_GET['page'])) {

            // if ($role == 'admin' && $_GET['page'] === 'admin') {
            if ($_GET['page'] === 'admin') {
                include '../pages/admin-order/0_page_admin_order.php';
            } else {
                include '../pages/home/page_home.php';
            }
        } else {
            include '../pages/home/page_home.php';
        }
        ?>

    </div>
</div>
<!-- End::app-content -->
<?php
include '../includes/footer.php';
?>