<?php
include '../conn.php'; // Pastikan ini mengarah ke file koneksi database Anda

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $hari = $_POST['hari'];

    // Siapkan array untuk menyimpan query update
    $updateQueries = [];

    // Loop untuk setiap sesi yang ada di POST
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'time_start_') === 0) {
            // Ambil nama sesi dari key
            $sesi = str_replace('time_start_', '', $key);
            $time_start = $value;
            $time_limit = $_POST['time_limit_' . $sesi];
            $time_end = $_POST['time_end_' . $sesi];

            // Siapkan query untuk mengupdate data
            $updateQueries[] = "
                UPDATE tb_sesi_waktu 
                SET time_start = '$time_start', time_limit = '$time_limit', time_end = '$time_end' 
                WHERE hari = '$hari' AND sesi = '$sesi'
            ";
        }
    }

    // Eksekusi setiap query update
    foreach ($updateQueries as $query) {
        if ($conn->query($query) === TRUE) {
            // Query berhasil
        } else {
            echo "Error updating record: " . $conn->error;
            exit; // Jika ada error, hentikan script
        }
    }

    // Redirect atau kirim respons sukses
    echo json_encode(["success" => true]);
    exit; // Pastikan untuk menghentikan eksekusi setelah respons
} else {
    // Jika bukan metode POST, kirim respons error
    echo json_encode(["success" => false, "message" => "Invalid request method."]);
    exit;
}
