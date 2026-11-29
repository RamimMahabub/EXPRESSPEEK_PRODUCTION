<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

// Check what's in the storage/rate-import/uploads folder
$uploadsDir = storage_path('app/private/rate-import/uploads');
echo "<h3>Files in uploads folder:</h3><pre>";
if (is_dir($uploadsDir)) {
    $files = glob($uploadsDir . '/*.xlsx');
    foreach ($files as $f) {
        echo basename($f) . " (" . round(filesize($f)/1024) . " KB)\n";
    }
} else {
    echo "Uploads folder does not exist!\n";
}
echo "</pre>";

// Run the parser directly on the latest DHL file
$python = env('PYTHON_BINARY', '/usr/bin/python3');
$script = base_path('parse_monthly_rates.py');
$files = glob($uploadsDir . '/dhl_*.xlsx');
if (empty($files)) {
    echo "<p style='color:red'>No DHL rate file found in uploads! Please upload it again first.</p>";
    exit;
}
$latestDhl = end($files);
$output = storage_path('app/rate-import/debug_dhl.json');
$cmd = escapeshellcmd("$python $script --dhl-rate " . escapeshellarg($latestDhl) . " --output " . escapeshellarg($output));
$result = shell_exec($cmd . ' 2>&1');
echo "<h3>Parser Output:</h3><pre>" . htmlspecialchars($result ?: '(no output)') . "</pre>";

if (file_exists($output)) {
    $data = json_decode(file_get_contents($output), true);
    echo "<h3>Parsed DHL Data:</h3><pre>";
    echo "Document rows: " . count($data['dhl']['document'] ?? []) . "\n";
    echo "Non-document rows: " . count($data['dhl']['non_document'] ?? []) . "\n";
    echo "Per-kg bands: " . count($data['dhl']['per_kg_bands'] ?? []) . "\n";
    if (!empty($data['dhl']['document'])) {
        echo "\nFirst document row: " . json_encode($data['dhl']['document'][0]) . "\n";
    }
    echo "</pre>";
}
?>
