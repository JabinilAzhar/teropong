<?php

// PASTIKAN METODE ADALAH POST
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    // RESPON GAGAL JIKA METODE REQUEST BUKAN POST
    $response = [
        'status' => 405,
        'message' => 'Method Not Allowed.'
    ];
    echo json_encode($response);
    exit; // KELUAR DARI SCRIPT
}
$qr = isset($_GET['qr']) ? $_GET['qr'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';

$timestamp = date("Y-m-d H:i:s");

try {

    if ($status === "rekues") {
        $sql = "SELECT * FROM tb_tiket WHERE id_tiket = :id_tiket ";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':id_tiket' => $qr
        ]);
        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $durasi_tiket = $row["durasi_tiket"];
            $status = $row["status"];

            if ($status === 'aktif') {
                $response = [
                    // 'status' => 200,
                    // 'message' => 'Valid.',
                    'time' => (int) $durasi_tiket
                ];
            } elseif ($status === 'expired') {
                $response = [
                    // 'status' => 410,
                    // 'message' => 'Expired.'
                    'time' => (int) 0
                ];
            }
        } else {
            // Respon jika tidak ditemukan data

            $response = [
                // 'status' => 404,
                'message' => 'Invalid.'
            ];
        }
    } elseif ($status === "terpakai") {
        if ($qr !== '250422-001-XTQOZUBQK') {

            $sql = "UPDATE tb_tiket 
            SET status = :status, used_at = :used_at
            WHERE id_tiket = :id_tiket";
            $stmt = $pdo->prepare($sql);
            $status_new = 'expired';
            $stmt->execute([
                ':status' => $status_new,
                ':used_at' => $timestamp,
                ':id_tiket' => $qr,
            ]);
        }
        $response = [
            // 'status' => 404,
            'message' => 'Terpakai.'
        ];
    } else {
        $response = [
            // 'status' => 500,
            'message' => 'Status Not Found',
        ];
    }
} catch (PDOException $e) {
    // Respon jika terjadi error
    $response = [
        // 'status' => 500,
        'message' => 'DB ERROR: ' . $e->getMessage(),
    ];
}

echo json_encode($response);
