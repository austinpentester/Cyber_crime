<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

// Create Spreadsheet instance
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Customize the sheet
$sheet->setTitle('Custom Report');

// Set header row
$header = ['ID', 'Name', 'Email', 'Date of Birth'];
$sheet->fromArray($header, NULL, 'A1');

// Apply styling to header
$headerStyle = [
    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
    'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '4CAF50']],
    'alignment' => ['horizontal' => 'center']
];
$sheet->getStyle('A1:D1')->applyFromArray($headerStyle);

// Add data rows
$data = [
    [1, 'John Doe', 'john@example.com', '1990-01-01'],
    [2, 'Jane Smith', 'jane@example.com', '1992-05-15'],
    [3, 'Alice Johnson', 'alice@example.com', '1988-07-20']
];


$sheet->fromArray($data, NULL, 'A2');

// Adjust column width
foreach (range('A', 'D') as $columnID) {
    $sheet->getColumnDimension($columnID)->setAutoSize(true);
}

// Output to browser as downloadable file
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="custom_report.xlsx"');
header('Cache-Control: max-age=0');

// Write the file
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
