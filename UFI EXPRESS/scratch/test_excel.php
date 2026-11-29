<?php
require __DIR__ . '/../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

$inputFileType = 'Xlsx';
$inputFileName = __DIR__ . '/dhl.xlsx';

echo "Loading $inputFileName\n";
try {
    $reader = IOFactory::createReader($inputFileType);
    // Let's only read data, not styling
    $reader->setReadDataOnly(true);
    $spreadsheet = $reader->load($inputFileName);

    $sheetNames = $spreadsheet->getSheetNames();
    echo "Sheets found: " . implode(', ', $sheetNames) . "\n\n";

    foreach ($sheetNames as $sheetName) {
        echo "=== Sheet: $sheetName ===\n";
        $sheet = $spreadsheet->getSheetByName($sheetName);
        
        $highestRow = $sheet->getHighestRow();
        $highestColumn = $sheet->getHighestColumn();
        
        // Read first 10 rows
        $rowsToRead = min(10, $highestRow);
        for ($row = 1; $row <= $rowsToRead; $row++) {
            $rowData = $sheet->rangeToArray('A' . $row . ':' . $highestColumn . $row, NULL, TRUE, FALSE);
            echo implode(" | ", $rowData[0]) . "\n";
        }
        echo "\n";
    }

} catch (Exception $e) {
    echo "Error loading file: " . $e->getMessage() . "\n";
}
