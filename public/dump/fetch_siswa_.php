<?php

include '../conn.php';

// Ambil nilai filter
$nik = isset($_GET['nik']) ? $_GET['nik'] : '';
$nama = isset($_GET['nama']) ? $_GET['nama'] : '';
$daerah = isset($_GET['daerah']) ? $_GET['daerah'] : '';
$tempat_lahir = isset($_GET['tempat_lahir']) ? $_GET['tempat_lahir'] : '';
$tanggal_lahir = isset($_GET['tanggal_lahir']) ? $_GET['tanggal_lahir'] : '';

// Buat array untuk menyimpan kondisi
$conditions = ["pps.st_person = 'santri'", "pps.id_ponpes = '43'"];

// Tambahkan kondisi berdasarkan input
if ($nik) {
    $conditions[] = "pps.nik LIKE '%" . $conn->real_escape_string($nik) . "%'";
}
if ($nama) {
    $conditions[] = "pd.nama_lengkap LIKE '%" . $conn->real_escape_string($nama) . "%'";
}
if ($daerah) {
    $conditions[] = "pd.daerah_sambung LIKE '%" . $conn->real_escape_string($daerah) . "%'";
}
if ($tempat_lahir) {
    $conditions[] = "pd.tempat_lahir LIKE '%" . $conn->real_escape_string($tempat_lahir) . "%'";
}
if ($tanggal_lahir) {
    $conditions[] = "pd.tanggal_lahir LIKE '%" . $conn->real_escape_string($tanggal_lahir) . "%'";
}

// Gabungkan kondisi menjadi satu string
$whereClause = implode(' AND ', $conditions);

// Query SQL dengan filter yang diterapkan
$sql = "SELECT pps.nik, pd.nama_lengkap, pd.daerah_sambung, pd.tempat_lahir, pd.tanggal_lahir 
        FROM tb_person_ponpes_status pps
        JOIN tb_personal_data pd ON pps.nik = pd.nik
        WHERE $whereClause";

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
