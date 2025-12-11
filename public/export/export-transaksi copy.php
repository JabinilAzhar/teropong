<?php
include '../../conn.php';
include '../../includes/cek-akses.php';

use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

$dateRange = $_POST['dateRange'];
if (strpos($dateRange, ' to ') !== false) {
    $dates = explode(' to ', $dateRange);
    $startDate = $dates[0];
    $endDate = $dates[1];
} else {
    $startDate = $endDate = $dateRange;
}

$sql = "SELECT * FROM tb_transaksi ts 
JOIN  tb_tiket tk ON ts.id_tiket = tk.id_tiket
JOIN tb_accounts ac ON ts.id_user = ac.id_user
WHERE ts.created_at_date BETWEEN '$startDate' AND '$endDate'
ORDER BY ts.created_at_date DESC, ts.created_at_time DESC";


$result = $conn->query($sql);
$no = 1;

// Memeriksa apakah ada hasil
if ($result->num_rows > 0) {
    require '../vendor/autoload.php'; // Ubah sesuai dengan lokasi autoload.php dari PhpSpreadsheet

    // Membuat objek Spreadsheet
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Menuliskan header kolom
    $sheet->setCellValue('A2', 'NO');
    $sheet->setCellValue('B2', 'TIKET');
    $sheet->setCellValue('C2', 'NOMINAL');
    $sheet->setCellValue('D2', 'USER');


    $sheet->setCellValue('A1', 'DATA TRANSAKSI ' . $dateRange . ' '); // Menetapkan judul pada A1
    $sheet->mergeCells('A1:D1'); // Menggabungkan sel dari A1 sampai BA1
    $headerStyle = $sheet->getStyle('A1:D1'); // Mendapatkan style dari range A1:BA1
    $headerStyle->getFont()->setBold(true); // Menjadikan font tebal
    $headerStyle->getFont()->setSize(14); // Menetapkan ukuran font


    $headerStyle = $sheet->getStyle('A2:D2'); // Range dari A1 sampai AZ1
    $headerStyle->getFont()->setBold(true);

    // Menuliskan data dari MySQL ke file Excel
    $row = 3;
    while ($row_data = $result->fetch_assoc()) {

        $sheet->setCellValue('A' . $row, $no++);
        $sheet->setCellValue('B' . $row, $row_data['id_tiket']);
        $sheet->setCellValue('C' . $row, $row_data['nominal_transaksi']);
        $sheet->setCellValue('D' . $row, $row_data['nama_user']);

        $row++;
    }


    // Menyimpan ke file Excel
    $writer = new Xlsx($spreadsheet);
    $date = date('dmy');
    $filename = 'export_data_transaksi_' . $dateRange . '.xlsx'; // Nama file Excel yang akan dihasilkan dengan format "export_data_tanggal.xlsx"

    $writer->save($filename);

    // Mengirim file Excel sebagai respon ke browser

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="' . $filename . '"');
    header('Cache-Control: max-age=0');
    $writer->save('php://output');
} else {
    echo "Tidak ada data yang ditemukan $dateRange";
}

$conn->close();
