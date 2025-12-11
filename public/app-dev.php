<?php


include '../includes/cek-akses.php';
include '../conn.php';

$idPonpes = $_SESSION['user']['id_ponpes'];
function encryptId($idPonpes, $keyPonpes)
{
    $cipher = "aes-256-cbc"; // Jenis cipher
    $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length($cipher)); // Inisialisasi IV
    $encrypted = openssl_encrypt($idPonpes, $cipher, $keyPonpes, 0, $iv);
    return base64_encode($encrypted . '::' . $iv); // Gabungkan hasil enkripsi dan IV
}
$idPonpesEncrypted = encryptId($idPonpes, $keyPonpes);
$namaPonpes = $_SESSION['user']['ponpes'];
$namaDaerah = $_SESSION['user']['daerah'];
$username = $_SESSION['user']['username'];
$role = $_SESSION['user']['role'] ?? '';



include '../includes/header.php';
include '../includes/sidebar-dev.php';
// include 'auto-refresh.php';
?>
<!-- 
<style>
    #timer {
        position: fixed;
        right: 20px;
        bottom: 20px;
        background-color: rgba(0, 0, 0, 0.7);
        color: white;
        padding: 20px;
        border-radius: 5px;
        font-size: 18px;
    }
</style>
<div id="timer">5</div>
<script>
    let countdown = 5;
    const timerElement = document.getElementById('timer');
    const updateTimer = () => {
        countdown--;
        timerElement.textContent = countdown;
        if (countdown === 0) {
            location.reload();
        }
    };
    setInterval(updateTimer, 1000);
</script> -->

<!-- Start::app-content -->
<div class="main-content app-content">
    <div class="container-fluid">

        <?php
        if (isset($_GET['page'])) {

            if ($_GET['page'] === 'admin-ponpes') {
                include '../pages/admin-ponpes/0_page_admin_ponpes.php';
            } else if ($_GET['page'] === 'admin2') {
                include '../pages/admin/0_page_admin.php';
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