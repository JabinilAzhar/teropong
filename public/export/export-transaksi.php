<?php
include '../../conn.php';
include '../../includes/cek-akses.php';

use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

$dateRange = $_POST['dateRange'];
if (strpos($dateRange, ' to ') !== false) {
    $dates = explode(' to ', $dateRange);
    $startDate = $dates[0];
    $endDate = $dates[1];
} else {
    $startDate = $endDate = $dateRange;
}

$sql = "SELECT * FROM tb_transaksi ts 
LEFT JOIN tb_tiket tk ON ts.id_tiket = tk.id_tiket
JOIN tb_accounts ac ON ts.id_user = ac.id_user
WHERE ts.created_at_date BETWEEN '$startDate' AND '$endDate'
ORDER BY ts.created_at_date ASC, ts.created_at_time ASC";

$result = $conn->query($sql);
$no = 1;
$totalNominal = 0;

if ($result->num_rows > 0) {
    require '../../vendor/autoload.php'; // Sesuaikan lokasi autoload.php

    // Membuat objek Spreadsheet
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Menuliskan header
    $sheet->setCellValue('A2', 'NO')
        ->setCellValue('B2', 'TANGGAL')
        ->setCellValue('C2', 'TIKET')
        ->setCellValue('D2', 'NOMINAL')
        ->setCellValue('E2', 'USER');

    // Judul utama
    $sheet->setCellValue('A1', 'DATA TRANSAKSI ' . $dateRange);
    $sheet->mergeCells('A1:E1');
    $sheet->getStyle('A1:E1')->getFont()->setBold(true)->setSize(14);
    $sheet->getStyle('A1:E1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

    // Styling header kolom
    $sheet->getStyle('A2:E2')->getFont()->setBold(true);
    $sheet->getStyle('A2:E2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

    // Menuliskan data
    $row = 3;
    while ($row_data = $result->fetch_assoc()) {
        $sheet->setCellValue('A' . $row, $no++);
        $sheet->setCellValue('B' . $row, $row_data['created_at_date']);
        $sheet->setCellValue('C' . $row, $row_data['id_tiket'] . " | " .  $row_data['durasi_tiket']);
        $sheet->setCellValue('D' . $row, $row_data['nominal_transaksi']);
        $sheet->setCellValue('E' . $row, $row_data['nama_user']);

        // Rata tengah
        $sheet->getStyle('A' . $row . ':E' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Format Currency (Rp)
        $sheet->getStyle('D' . $row)
            ->getNumberFormat()
            ->setFormatCode('"Rp" #,##0.00');

        // Menjumlahkan total nominal
        $totalNominal += $row_data['nominal_transaksi'];
        $row++;
    }

    // Menambahkan total nominal
    $sheet->setCellValue('C' . $row, 'TOTAL:')
        ->setCellValue('D' . $row, $totalNominal);
    $sheet->getStyle('C' . $row . ':D' . $row)->getFont()->setBold(true);
    $sheet->getStyle('C' . $row . ':D' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

    // Format Currency (Rp) untuk total
    $sheet->getStyle('D' . $row)
        ->getNumberFormat()
        ->setFormatCode('"Rp" #,##0.00');

    // Menyesuaikan lebar kolom
    foreach (range('A', 'E') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    // Menyimpan file
    $writer = new Xlsx($spreadsheet);
    $filename = 'export_data_transaksi_' . $dateRange . '.xlsx';

    // Output ke browser
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="' . $filename . '"');
    header('Cache-Control: max-age=0');
    $writer->save('php://output');
} else {
    echo "Tidak ada data yang ditemukan untuk $dateRange";
}

$conn->close();
