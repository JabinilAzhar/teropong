<?php
require __DIR__ . '/../../vendor/autoload.php';

use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;

// Include necessary database connection
$id_harga_tiket = mysqli_real_escape_string($conn, $_POST['id_harga_tiket']);
$id_user = mysqli_real_escape_string($conn, $_POST['id_user']);
$id_user3 = str_pad($id_user, 3, '0', STR_PAD_LEFT);

$sql = "SELECT * FROM tb_harga_tiket WHERE id_harga_tiket = '$id_harga_tiket'";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $harga_tiket = $row['harga_tiket'];
    $durasi_tiket = $row['durasi_tiket'];
}

$date = date("Y-m-d");
$date2 = date("d-m-Y");
$date_ = date("ymd");
$time = date("H:i:s");

function generateRandomString($length = 5)
{
    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $randomString;
}

$random = generateRandomString();
$id_tiket = $date_ . '-' . $id_user3 . '-' . $random;

$sql = "INSERT INTO tb_transaksi (id_user, id_tiket, nominal_transaksi, created_at_date, created_at_time)
VALUES ('$id_user', '$id_tiket', '$harga_tiket', '$date', '$time')";

$sql2 = "INSERT INTO tb_tiket (id_tiket, durasi_tiket, status)
VALUES ('$id_tiket', '$durasi_tiket', 'aktif')";

$result = mysqli_query($conn, $sql);
$result2 = mysqli_query($conn, $sql2);

// === Generate QR Code menggunakan Endroid ===
$qr_filename = 'qrcodes/' . $id_tiket . '.png'; // simpan ke folder "qrcodes/"
$qr_path = __DIR__ . '/' . $qr_filename;



$builder = new Builder(
    writer: new PngWriter(),
    writerOptions: [],
    validateResult: false,
    data: $id_tiket,
    encoding: new Encoding('UTF-8'),
    errorCorrectionLevel: ErrorCorrectionLevel::Medium,
    size: 300,
    margin: 10,
    roundBlockSizeMode: RoundBlockSizeMode::Margin
);

$result = $builder->build();
// $qr_path = "/var/www/html/sewa_teropong/public/qrcodes/{$id_tiket}.png";
$qr_path = __DIR__ . "/../../public/qrcodes/{$id_tiket}.png";
$result->saveToFile($qr_path);

// URL untuk ditampilkan di frontend
$qr_code_url = $qr_filename;

if ($result && $result2) {
    echo json_encode([
        'status' => 'success',
        'message' => '<div class="alert alert-success" role="alert">Order Tiket Berhasil !!, Proses Cetak...</div>',
        'ticket_content' => [
            'judul' => 'Tiket Teropong',
            // 'alamat_toko' => 'Alamat Toko: Jl. Contoh No. 123',
            'tanggal_transaksi' => $date2,
            'qr_code_url' => $qr_code_url,
            'id_tiket' => $id_tiket,
            'durasi_tiket' => $durasi_tiket,
            'footer' => 'Terima Kasih Atas Transaksi Anda'
        ]
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'ERROR : "' . $conn->error . '"'
    ]);
}
