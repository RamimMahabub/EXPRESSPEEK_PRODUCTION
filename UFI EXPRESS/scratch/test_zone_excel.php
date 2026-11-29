<?php
require __DIR__ . '/../vendor/autoload.php';

$client = new \Google_Client();
$client->setApplicationName('UFI Express');
$client->setScopes([\Google_Service_Drive::DRIVE, \Google_Service_Drive::DRIVE_FILE]);
$client->setAuthConfig(__DIR__ . '/../storage/app/google-credentials.json');

$driveService = new \Google_Service_Drive($client);
$fileId = '19QJFgB1OASVeL3U5DiUT40_ZJniU8ShS'; // ZONE PEEK.xlsx

echo "Downloading file $fileId...\n";
try {
    $response = $driveService->files->get($fileId, ['alt' => 'media']);
    $content = $response->getBody()->getContents();
    $localPath = __DIR__ . '/zone_peek.xlsx';
    file_put_contents($localPath, $content);
    
    // Unzip and parse
    $zip = new ZipArchive();
    if ($zip->open($localPath) === true) {
        $sharedStrings = [];
        $xmlString = $zip->getFromName('xl/sharedStrings.xml');
        if ($xmlString) {
            $xml = simplexml_load_string($xmlString);
            if ($xml) {
                foreach ($xml->si as $si) {
                    $text = '';
                    if (isset($si->t)) { $text = (string)$si->t; } 
                    elseif (isset($si->r)) {
                        foreach ($si->r as $r) {
                            if (isset($r->t)) { $text .= (string)$r->t; }
                        }
                    }
                    $sharedStrings[] = $text;
                }
            }
        }

        $sheets = [];
        $xmlString = $zip->getFromName('xl/workbook.xml');
        if ($xmlString) {
            $xml = simplexml_load_string($xmlString);
            foreach ($xml->sheets->sheet as $sheet) {
                $sheets[(string)$sheet['sheetId']] = (string)$sheet['name'];
            }
        }

        foreach ($sheets as $id => $name) {
            echo "=== Sheet: $name ===\n";
            $sheetPath = 'xl/worksheets/sheet' . $id . '.xml';
            $xmlString = $zip->getFromName($sheetPath);
            if ($xmlString) {
                $xml = simplexml_load_string($xmlString);
                $rowCount = 0;
                foreach ($xml->sheetData->row as $row) {
                    if ($rowCount >= 15) break;
                    
                    $rowData = [];
                    foreach ($row->c as $cell) {
                        $val = (string)$cell->v;
                        if (isset($cell['t']) && (string)$cell['t'] == 's') {
                            $val = $sharedStrings[(int)$val] ?? $val;
                        }
                        $rowData[] = $val;
                    }
                    echo implode(" | ", $rowData) . "\n";
                    $rowCount++;
                }
            }
            echo "\n";
        }
        $zip->close();
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
