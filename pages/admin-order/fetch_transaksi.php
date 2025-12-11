<?php
// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = isset($_GET['per_page']) ? (int)$_GET['per_page'] : 10; // Jumlah record per halaman yang dipilih user
$offset = ($page - 1) * $limit;

// Buat array untuk menyimpan kondisi
// $conditions = ["pps.st_person = 'santri'", "pps.id_ponpes = '$idPonpesDecrypted'"];
// $conditions = ["status = 'aktif'"];

// Gabungkan kondisi menjadi satu string
// $whereClause = implode(' AND ', $conditions);

// Pastikan $whereClause tidak kosong
// if (!empty($whereClause)) {
//     // Query SQL dengan filter dan pagination yang diterapkan
//     $sql = "SELECT * FROM tb_tiket WHERE $whereClause
//     ORDER BY used_at DESC
//     LIMIT $limit OFFSET $offset";
// }
$sql = "SELECT * FROM tb_transaksi ts 
JOIN  tb_tiket tk ON ts.id_tiket = tk.id_tiket
JOIN tb_accounts ac ON ts.id_user = ac.id_user
ORDER BY ts.created_at_date DESC, ts.created_at_time DESC
LIMIT $limit OFFSET $offset";





$result = $conn->query($sql);

// Hitung total jumlah data untuk pagination
$totalQuery = "SELECT COUNT(*) as total FROM tb_tiket
            --    WHERE $whereClause
               
               ";
$totalResult = $conn->query($totalQuery);
$totalRow = $totalResult->fetch_assoc();
$totalRecords = $totalRow['total'];
$no = 0;
// Mulai output buffering untuk menangkap HTML
ob_start();
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $formatted_nominal_transaksi = number_format($row['nominal_transaksi'], 0, ',', ',');

        $no++;
        echo "<tr>";
        echo "<td>{$no}</td>";
        echo "<td>{$row['id_tiket']}<br><span style='font-size:10px;'>{$row['durasi_tiket']} Menit<br>{$row['created_at_date']} {$row['created_at_time']}</span></td>";
        echo "<td>Rp. {$formatted_nominal_transaksi}</td>";
        echo "<td>{$row['nama_user']}</td>";

        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='4'>Tidak ada data ditemukan</td></tr>";
}

// <td>{$row['nispn']}</td>
// Ambil isi buffer dan bersihkan
$html = ob_get_clean();

// Kirim total records dan HTML ke frontend dalam format JSON
echo json_encode([
    'html' => $html,
    'totalRecords' => $totalRecords
]);


// <button href=''
// class='btn btn-icon btn-sm btn-warning-transparent rounded-pill'   id='infoButton'>
// <i class='fa-solid fa-circle-info'></i></button>
