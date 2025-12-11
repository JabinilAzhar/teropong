<?php
require '../conn.php'; // Pastikan file konfigurasi database tersedia
$id_tiket = $_GET['id'] ?? '';
if (!$id_tiket) {
    die("ID Tiket tidak ditemukan!");
}

// Query untuk mengambil data tiket dari database
$sql = "SELECT tk.id_tiket, ts.created_at_date, tk.durasi_tiket 
        FROM tb_tiket tk 
        JOIN tb_transaksi ts ON tk.id_tiket = ts.id_tiket 
        WHERE tk.id_tiket = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $id_tiket);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $ticketContent = $result->fetch_assoc();
} else {
    die("Tiket tidak ditemukan!");
}

$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Tiket - <?= htmlspecialchars($ticketContent['id_tiket']) ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background-color: #f4f4f9;
            color: #333;
            padding: 20px;
        }

        .logo {
            width: 100px;
            margin-bottom: 5px;
        }

        h1 {
            font-size: 22px;
            margin-bottom: 10px;
            color: #222;
        }

        .ticket-info {
            font-size: 16px;
            margin-bottom: 5px;
        }

        .ticket-info span {
            font-weight: bold;
        }

        .divider {
            border-bottom: 2px dashed #ddd;
            margin: 20px 0;
        }

        .qr-code {
            max-width: 140px;
            height: auto;
            margin: 10px auto;
        }

        footer {
            font-size: 12px;
            color: #888;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <img class="logo" src="assets/images/brand-logos/teropong.png" alt="Logo">
    <h1>Tiket Teropong </h1>
    <p class="ticket-info"><span>Tanggal:</span> <?= htmlspecialchars($ticketContent['created_at_date']) ?><br>
        <span>Durasi:</span> <?= htmlspecialchars($ticketContent['durasi_tiket']) ?> Menit
    </p>
    <div class="divider"></div>
    <img class="qr-code" src="https://quickchart.io/qr?text=<?= htmlspecialchars($ticketContent['id_tiket']) ?>&size=900&margin=1&ecLevel=M" alt="QR Code">
    <p class="ticket-id">ID: <?= htmlspecialchars($ticketContent['id_tiket']) ?></p>
    <div class="divider"></div>
    <footer>Terima kasih telah menggunakan layanan kami!</footer>

</body>

</html>