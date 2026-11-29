<?php
$zip = new ZipArchive();
if ($zip->open(__DIR__ . '/dhl.xlsx') === true) {
    // Read shared strings
    $sharedStrings = [];
    $xmlString = $zip->getFromName('xl/sharedStrings.xml');
    if ($xmlString) {
        $xml = simplexml_load_string($xmlString);
        if ($xml) {
            foreach ($xml->si as $si) {
                // sometimes text is in <t>, sometimes in nested <r><t>
                $text = '';
                if (isset($si->t)) {
                    $text = (string)$si->t;
                } elseif (isset($si->r)) {
                    foreach ($si->r as $r) {
                        if (isset($r->t)) {
                            $text .= (string)$r->t;
                        }
                    }
                }
                $sharedStrings[] = $text;
            }
        }
    }

    // Read workbook to get sheet names
    $sheets = [];
    $xmlString = $zip->getFromName('xl/workbook.xml');
    if ($xmlString) {
        $xml = simplexml_load_string($xmlString);
        foreach ($xml->sheets->sheet as $sheet) {
            $sheets[(string)$sheet['sheetId']] = (string)$sheet['name'];
        }
    }

    echo "Sheets found: " . implode(', ', $sheets) . "\n\n";

    // Read first sheet
    foreach ($sheets as $id => $name) {
        echo "=== Sheet: $name ===\n";
        $sheetPath = 'xl/worksheets/sheet' . $id . '.xml';
        $xmlString = $zip->getFromName($sheetPath);
        if ($xmlString) {
            $xml = simplexml_load_string($xmlString);
            $rowCount = 0;
            foreach ($xml->sheetData->row as $row) {
                if ($rowCount >= 10) break;
                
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
} else {
    echo "Failed to open dhl.xlsx\n";
}
