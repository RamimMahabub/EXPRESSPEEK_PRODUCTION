<?php
require __DIR__ . '/../vendor/autoload.php';

$client = new \Google_Client();
$client->setApplicationName('UFI Express');
$client->setScopes([\Google_Service_Drive::DRIVE, \Google_Service_Sheets::SPREADSHEETS]);
$client->setAuthConfig(__DIR__ . '/../storage/app/google-credentials.json');

$driveService = new \Google_Service_Drive($client);
$sheetsService = new \Google_Service_Sheets($client);

$folderId = '1UTOLvpHFY9Ti4nfipVZE3eiafdtDaNSI'; // Extracted from user URL

echo "Listing contents of main folder...\n";
$optParams = [
    'q' => "'$folderId' in parents and trashed = false",
    'fields' => 'files(id, name, mimeType, shortcutDetails)',
];
$results = $driveService->files->listFiles($optParams);

if (count($results->getFiles()) == 0) {
    echo "No files found in main folder.\n";
} else {
    foreach ($results->getFiles() as $file) {
        printf("%s (%s)\n", $file->getName(), $file->getMimeType());
        
        // If it's a folder, list its contents
        if ($file->getMimeType() == 'application/vnd.google-apps.folder') {
            echo "  --> Listing contents of subfolder: " . $file->getName() . "\n";
            $subOptParams = [
                'q' => "'" . $file->getId() . "' in parents and trashed = false",
                'fields' => 'files(id, name, mimeType, shortcutDetails)',
            ];
            $subResults = $driveService->files->listFiles($subOptParams);
            
            foreach ($subResults->getFiles() as $subFile) {
                printf("    %s (%s) ID: %s\n", $subFile->getName(), $subFile->getMimeType(), $subFile->getId());
                
                $targetId = $subFile->getId();
                $targetMime = $subFile->getMimeType();
                
                // If it's a shortcut, resolve it
                if ($targetMime == 'application/vnd.google-apps.shortcut') {
                    $targetId = $subFile->getShortcutDetails()->getTargetId();
                    $targetMime = $subFile->getShortcutDetails()->getTargetMimeType();
                    echo "      --> Resolved shortcut to ID: $targetId ($targetMime)\n";
                }
                
                // If the resolved file is a spreadsheet, get the sheets/tabs
                if ($targetMime == 'application/vnd.google-apps.spreadsheet') {
                    echo "      --> Fetching spreadsheet tabs...\n";
                    try {
                        $spreadsheet = $sheetsService->spreadsheets->get($targetId);
                        foreach ($spreadsheet->getSheets() as $sheet) {
                            $title = $sheet->getProperties()->getTitle();
                            echo "        Tab: $title\n";
                            
                            // Fetch first 5 rows of the tab
                            $range = "'$title'!A1:F5";
                            $response = $sheetsService->spreadsheets_values->get($targetId, $range);
                            $values = $response->getValues();
                            if (!empty($values)) {
                                foreach ($values as $row) {
                                    echo "          " . implode(" | ", $row) . "\n";
                                }
                            } else {
                                echo "          [Empty Sheet]\n";
                            }
                        }
                    } catch (Exception $e) {
                        echo "      Error reading spreadsheet: " . $e->getMessage() . "\n";
                    }
                }
            }
        }
    }
}
