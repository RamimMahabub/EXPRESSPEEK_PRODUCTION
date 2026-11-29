<?php
require __DIR__ . '/../vendor/autoload.php';

$client = new \Google_Client();
$client->setApplicationName('UFI Express');
$client->setScopes([\Google_Service_Drive::DRIVE, \Google_Service_Drive::DRIVE_FILE, \Google_Service_Sheets::SPREADSHEETS, \Google_Service_Sheets::SPREADSHEETS_READONLY]);
$client->setAuthConfig(__DIR__ . '/../storage/app/google-credentials.json');

$driveService = new \Google_Service_Drive($client);

$fileId = '16zhnaX-S5QL1j1_HFjGd2QBSUeC0ahYn'; // dhl.xlsx

echo "Downloading file $fileId...\n";
try {
    $response = $driveService->files->get($fileId, ['alt' => 'media']);
    $content = $response->getBody()->getContents();
    file_put_contents(__DIR__ . '/dhl.xlsx', $content);
    echo "Downloaded successfully to scratch/dhl.xlsx\n";
} catch (Exception $e) {
    echo "Error downloading: " . $e->getMessage() . "\n";
}
