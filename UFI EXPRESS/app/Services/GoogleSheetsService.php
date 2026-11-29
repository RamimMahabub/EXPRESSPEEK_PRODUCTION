<?php

namespace App\Services;

use Google_Client;
use Google_Service_Drive;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use App\Models\Rate;
use App\Models\RateType;

class GoogleSheetsService
{
    protected $client;
    protected $driveService;

    public function __construct()
    {
        $this->client = new Google_Client();
        $this->client->setApplicationName('UFI Express');
        $this->client->setScopes([Google_Service_Drive::DRIVE, Google_Service_Drive::DRIVE_FILE]);
        
        $credentialsPath = storage_path('app/google-credentials.json');
        
        if (file_exists($credentialsPath)) {
            $this->client->setAuthConfig($credentialsPath);
            $this->driveService = new Google_Service_Drive($this->client);
        }
    }

    public function downloadAndParseExcel($fileId)
    {
        if (!$this->driveService) {
            throw new \Exception("Google API Client is not configured. Please add google-credentials.json.");
        }

        try {
            $response = $this->driveService->files->get($fileId, ['alt' => 'media']);
            $content = $response->getBody()->getContents();
            
            $localPath = storage_path('app/temp_rates.xlsx');
            file_put_contents($localPath, $content);

            $parsedData = $this->parseExcelZip($localPath);
            unlink($localPath);
            
            return $parsedData;
            
        } catch (\Exception $e) {
            Log::error("Error downloading/parsing Excel: " . $e->getMessage());
            throw $e;
        }
    }

    public function downloadAndParseZones($fileId)
    {
        if (!$this->driveService) {
            throw new \Exception("Google API Client is not configured. Please add google-credentials.json.");
        }

        try {
            $response = $this->driveService->files->get($fileId, ['alt' => 'media']);
            $content = $response->getBody()->getContents();
            
            $localPath = storage_path('app/temp_zones.xlsx');
            file_put_contents($localPath, $content);

            $parsedData = $this->parseZoneExcelZip($localPath);
            unlink($localPath);
            
            return $parsedData;
            
        } catch (\Exception $e) {
            Log::error("Error downloading/parsing Zones Excel: " . $e->getMessage());
            throw $e;
        }
    }

    private function parseZoneExcelZip($filePath)
    {
        $zip = new \ZipArchive();
        if ($zip->open($filePath) !== true) {
            throw new \Exception("Failed to open downloaded Excel file.");
        }

        // Read shared strings
        $sharedStrings = [];
        $xmlString = $zip->getFromName('xl/sharedStrings.xml');
        if ($xmlString) {
            $xml = simplexml_load_string($xmlString);
            if ($xml) {
                foreach ($xml->si as $si) {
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

        // Read workbook sheets
        $sheets = [];
        $xmlString = $zip->getFromName('xl/workbook.xml');
        if ($xmlString) {
            $xml = simplexml_load_string($xmlString);
            foreach ($xml->sheets->sheet as $sheet) {
                $sheets[(string)$sheet['sheetId']] = (string)$sheet['name'];
            }
        }

        $zonesData = [];
        
        foreach ($sheets as $id => $name) {
            // Must be Table 1 or similar for zones
            if (strtolower(trim($name)) !== 'table 1') {
                continue;
            }

            $sheetPath = 'xl/worksheets/sheet' . $id . '.xml';
            $xmlString = $zip->getFromName($sheetPath);
            if (!$xmlString) continue;

            $xml = simplexml_load_string($xmlString);
            
            foreach ($xml->sheetData->row as $row) {
                $rowData = [];
                foreach ($row->c as $cell) {
                    $colRef = preg_replace('/[0-9]/', '', (string)$cell['r']);
                    $colIndex = $this->colToNum($colRef);
                    
                    $val = (string)$cell->v;
                    if (isset($cell['t']) && (string)$cell['t'] == 's') {
                        $val = $sharedStrings[(int)$val] ?? $val;
                    }
                    $rowData[$colIndex] = $val;
                }
                
                // Max col index might be 8 for this specific file (0-indexed offset, 1-indexed Excel cols A-H)
                $maxCol = empty($rowData) ? 0 : max(array_keys($rowData));
                $filledRow = [];
                for ($i = 1; $i <= $maxCol; $i++) {
                    $filledRow[] = $rowData[$i] ?? null;
                }
                
                // Read in pairs: Col 0 & 1, Col 2 & 3, Col 4 & 5, Col 6 & 7
                for ($i = 0; $i < count($filledRow); $i += 2) {
                    if (isset($filledRow[$i]) && isset($filledRow[$i+1])) {
                        $countryText = trim($filledRow[$i]);
                        $zoneVal = trim($filledRow[$i+1]);
                        
                        // Parse "Afghanistan (AF)" into Country and Code
                        if (!empty($countryText) && is_numeric($zoneVal)) {
                            preg_match('/^(.*?)(?:\s*\(([A-Z]{2})\))?$/', $countryText, $matches);
                            $countryName = trim($matches[1] ?? $countryText);
                            $countryCode = trim($matches[2] ?? '');
                            
                            $zonesData[] = [
                                'country' => $countryName,
                                'country_code' => $countryCode,
                                'zone' => 'Zone ' . $zoneVal
                            ];
                        }
                    }
                }
            }
        }
        
        if (empty($zonesData)) {
            throw new \Exception("Could not find valid 'Table 1' sheet with zones. Make sure you entered the correct Zones URL.");
        }

        $zip->close();
        return $zonesData;
    }

    private function parseExcelZip($filePath)
    {
        $zip = new \ZipArchive();
        if ($zip->open($filePath) !== true) {
            throw new \Exception("Failed to open downloaded Excel file.");
        }

        // Read shared strings
        $sharedStrings = [];
        $xmlString = $zip->getFromName('xl/sharedStrings.xml');
        if ($xmlString) {
            $xml = simplexml_load_string($xmlString);
            if ($xml) {
                foreach ($xml->si as $si) {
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

        // Read workbook sheets
        $sheets = [];
        $xmlString = $zip->getFromName('xl/workbook.xml');
        if ($xmlString) {
            $xml = simplexml_load_string($xmlString);
            foreach ($xml->sheets->sheet as $sheet) {
                $sheets[(string)$sheet['sheetId']] = (string)$sheet['name'];
            }
        }

        $parsedData = [
            'rates' => [],
            'settings' => [
                'fuel_surcharge' => 0,
                'exchange_rate' => 1
            ]
        ];

        foreach ($sheets as $id => $name) {
            $sheetNameRaw = strtoupper(str_replace(' ', '', trim($name)));
            
            // As per user request: "only use these 2 donot use any other sheets"
            $isRateTab = in_array($sheetNameRaw, ['UFI1', 'UFI2']);
            $isSettings = false; 
            
            if (!$isRateTab && !$isSettings) continue;

            $sheetPath = 'xl/worksheets/sheet' . $id . '.xml';
            $xmlString = $zip->getFromName($sheetPath);
            if (!$xmlString) continue;

            $xml = simplexml_load_string($xmlString);
            $rowDataArray = [];
            
            foreach ($xml->sheetData->row as $row) {
                $rowData = [];
                // Excel XML can skip empty cells, so we track column index (A, B, C...)
                foreach ($row->c as $cell) {
                    $colRef = preg_replace('/[0-9]/', '', (string)$cell['r']);
                    $colIndex = $this->colToNum($colRef);
                    
                    $val = (string)$cell->v;
                    if (isset($cell['t']) && (string)$cell['t'] == 's') {
                        $val = $sharedStrings[(int)$val] ?? $val;
                    }
                    $rowData[$colIndex] = $val;
                }
                // Fill missing indices
                $maxCol = empty($rowData) ? 0 : max(array_keys($rowData));
                $filledRow = [];
                for ($i = 1; $i <= $maxCol; $i++) {
                    $filledRow[] = $rowData[$i] ?? null;
                }
                
                $rowDataArray[] = $filledRow;
            }

            if ($isSettings) {
                foreach ($rowDataArray as $row) {
                    if (isset($row[0])) {
                        $key = strtoupper(trim($row[0]));
                        if (str_contains($key, 'FUEL SURCHARGE')) {
                            $parsedData['settings']['fuel_surcharge'] = (float)($row[1] ?? 0);
                        }
                        if (str_contains($key, 'EXCHANGE RATE')) {
                            $parsedData['settings']['exchange_rate'] = (float)($row[1] ?? 1);
                        }
                    }
                }
            } elseif ($isRateTab) {
                // Rate Parsing Logic
                // Structure: row 4 is usually headers: KG | | Zone 1 | Zone 2 ...
                // Following rows are data
                $rateTypeName = trim($name);
                $zones = [];
                $rateData = [];
                $currentType = 'document'; // Default assumption
                
                foreach ($rowDataArray as $rowIndex => $row) {
                    if (isset($row[0])) {
                        $firstCell = strtolower(trim($row[0]));
                        if (str_contains($firstCell, 'documents up to')) {
                            $currentType = 'document';
                        } elseif (str_contains($firstCell, 'non-documents from')) {
                            $currentType = 'non-document';
                        }
                    }

                    if (isset($row[0]) && trim($row[0]) === 'KG') {
                        // Found header row, extract zones
                        for ($i = 2; $i < count($row); $i++) {
                            if (!empty($row[$i]) && str_contains(strtolower($row[$i]), 'zone')) {
                                $zones[$i] = trim($row[$i]);
                            }
                        }
                    } elseif (isset($row[0]) && is_numeric($row[0]) && !empty($zones)) {
                        // Found data row
                        $kg = (float)$row[0];
                        foreach ($zones as $colIndex => $zoneName) {
                            if (isset($row[$colIndex]) && is_numeric($row[$colIndex])) {
                                $rateData[] = [
                                    'kg' => $kg,
                                    'zone' => $zoneName,
                                    'type' => $currentType,
                                    'price' => (float)$row[$colIndex]
                                ];
                            }
                        }
                    }
                }
                
                $parsedData['rates'][$rateTypeName] = $rateData;
            }
        }
        
        $zip->close();
        return $parsedData;
    }

    private function colToNum($col) {
        $num = 0;
        $len = strlen($col);
        for ($i = 0; $i < $len; $i++) {
            $num = $num * 26 + (ord(strtoupper($col[$i])) - 64);
        }
        return $num;
    }
}
