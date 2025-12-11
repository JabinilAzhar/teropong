<?php

include '../conn.php';


// Ambil nilai filter
$nik = isset($_GET['nik']) ? $_GET['nik'] : '';
$nama = isset($_GET['nama']) ? $_GET['nama'] : '';
$daerah = isset($_GET['daerah']) ? $_GET['daerah'] : '';
$tempat_lahir = isset($_GET['tempat_lahir']) ? $_GET['tempat_lahir'] : '';
$tanggal_lahir = isset($_GET['tanggal_lahir']) ? $_GET['tanggal_lahir'] : '';

// Buat array untuk menyimpan kondisi
$conditions = ["del_status IS NULL"];

// Tambahkan kondisi berdasarkan input
if ($nik) {
    $conditions[] = "nik LIKE '%" . $conn->real_escape_string($nik) . "%'";
}
if ($nama) {
    $conditions[] = "nama_lengkap LIKE '%" . $conn->real_escape_string($nama) . "%'";
}
if ($daerah) {
    $conditions[] = "daerah_sambung LIKE '%" . $conn->real_escape_string($daerah) . "%'";
}
if ($tempat_lahir) {
    $conditions[] = "tempat_lahir LIKE '%" . $conn->real_escape_string($tempat_lahir) . "%'";
}
if ($tanggal_lahir) {
    $conditions[] = "tanggal_lahir LIKE '%" . $conn->real_escape_string($tanggal_lahir) . "%'";
}

// Gabungkan semua kondisi dengan 'AND'
$sql = "SELECT nik, nama_lengkap, daerah_sambung, tempat_lahir, tanggal_lahir FROM tb_personal_data WHERE " . implode(' AND ', $conditions);

$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['nik']}</td>
                <td>{$row['nama_lengkap']}</td>
                <td>{$row['daerah_sambung']}</td>
                <td>{$row['tempat_lahir']}</td>
                <td>{$row['tanggal_lahir']}</td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='5'>Tidak ada data ditemukan</td></tr>";
}

$conn->close();
