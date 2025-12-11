<?php
// Misalkan Anda sudah terhubung ke database
include '../conn.php';
// Dapatkan waktu saat ini
$waktu_sekarang = date("H:i");
$current_day = strtolower(date('l')); // Dapatkan hari dalam bahasa Inggris (contoh: Monday)
$hari_indo = array(
    'monday' => 'senin',
    'tuesday' => 'selasa',
    'wednesday' => 'rabu',
    'thursday' => 'kamis',
    'friday' => 'jumat',
    'saturday' => 'sabtu',
    'sunday' => 'minggu'
);
$hari = $hari_indo[$current_day];
// Query untuk mendapatkan sesi berdasarkan waktu
$sql = "SELECT sesi, hari FROM tb_sesi_waktu WHERE id_device = '26' AND hari = '$hari'  AND '$waktu_sekarang' BETWEEN time_start AND time_end  ORDER BY FIELD(sesi, 'fajar_1', 'pagi_1') LIMIT 2";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    // Output data sesi
    while ($row = $result->fetch_assoc()) {
        echo "Sesi: " . $row["hari"] . "<br>";
        echo "Sesi: " . $row["sesi"] . "<br>";
    }
} else {
    echo "Tidak ada sesi saat ini.";
}

// Tutup koneksi
$conn->close();
