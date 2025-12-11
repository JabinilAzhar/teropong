<?php
include '../conn.php';

// Tangkap input tanggal awal, akhir, dan id_kelas
$tanggal_awal = $_GET['tanggal_awal'] ?? '2024-12-12';
$tanggal_akhir = $_GET['tanggal_akhir'] ?? '2024-12-14';
$id_kelas = $_GET['id_kelas'] ?? 20; // Default id_kelas 20

// Query untuk mendapatkan rekap absen dengan filter id_kelas pada tb_kelas_santri dan tb_absen_santri
$sql = "
    SELECT 
        pd.nik, 
        pd.nama_lengkap,
        pd.jenis_kelamin,
        SUM(CASE WHEN abs.status_absen = 'hadir' THEN 1 ELSE 0 END) AS HADIR,
        SUM(CASE WHEN abs.status_absen = 'telat' THEN 1 ELSE 0 END) AS TELAT,
        SUM(CASE WHEN abs.status_absen = 'alfa' THEN 1 ELSE 0 END) AS ALFA,
        SUM(CASE WHEN abs.status_absen = 'sakit' THEN 1 ELSE 0 END) AS SAKIT,
        SUM(CASE WHEN abs.status_absen = 'izin' THEN 1 ELSE 0 END) AS IZIN,
        SUM(CASE WHEN abs.status_absen = 'sambang' THEN 1 ELSE 0 END) AS SAMBANG
    FROM tb_personal_data pd
    LEFT JOIN tb_absen_santri abs ON pd.nik = abs.nik
    LEFT JOIN tb_kelas_santri ks ON pd.nik = ks.nik
    WHERE abs.date_created BETWEEN ? AND ? 
      AND ks.id_kelas = ? 
      AND abs.id_kelas = ?
    GROUP BY pd.nik, pd.nama_lengkap, pd.jenis_kelamin
    ORDER BY pd.jenis_kelamin ASC, pd.nama_lengkap ASC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssii", $tanggal_awal, $tanggal_akhir, $id_kelas, $id_kelas);
$stmt->execute();
$result = $stmt->get_result();

// Tampilkan data dalam tabel HTML
echo "<h3>Rekapan Absen Tanggal $tanggal_awal sampai $tanggal_akhir untuk Kelas $id_kelas</h3>";
echo "<table border='1' cellpadding='5' cellspacing='0'>";
echo "<tr>
        <th>No</th>
        <th>NIK</th>
        <th>Nama</th>
        <th>Jenis Kelamin</th>
        <th>HADIR</th>
        <th>TELAT</th>
        <th>ALFA</th>
        <th>SAKIT</th>
        <th>IZIN</th>
        <th>SAMBANG</th>
      </tr>";

$no = 1;
while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$no}</td>
            <td>{$row['nik']}</td>
            <td>{$row['nama_lengkap']}</td>
            <td>{$row['jenis_kelamin']}</td>
            <td>{$row['HADIR']}</td>
            <td>{$row['TELAT']}</td>
            <td>{$row['ALFA']}</td>
            <td>{$row['SAKIT']}</td>
            <td>{$row['IZIN']}</td>
            <td>{$row['SAMBANG']}</td>
          </tr>";
    $no++;
}

echo "</table>";

// Tutup koneksi
$conn->close();
