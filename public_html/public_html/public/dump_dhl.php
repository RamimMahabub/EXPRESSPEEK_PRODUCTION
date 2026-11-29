<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

$uploadsDir = storage_path('app/private/rate-import/uploads');
// Only get DHL rates files, NOT zone files
$files = glob($uploadsDir . '/dhl_*.xlsx');
$files = array_filter($files, function($f) {
    return filesize($f) > 1000 && !str_contains($f, 'zone');
});
$latestDhl = end($files);

if (!$latestDhl) {
    die("No DHL rates file found!");
}

echo "<h3>Reading: " . basename($latestDhl) . "</h3>";

$python = env('PYTHON_BINARY', 'python3');

// Write a temp inspection script
$inspectScript = storage_path('app/inspect_dhl_rates.py');
file_put_contents($inspectScript, <<<'PYTHON'
import sys, openpyxl
path = sys.argv[1]
wb = openpyxl.load_workbook(path, data_only=True)
print("SHEETS:", wb.sheetnames)
ws = wb['Table 1'] if 'Table 1' in wb.sheetnames else wb[wb.sheetnames[0]]
print(f"Using sheet: {ws.title}")
print(f"Max row: {ws.max_row}, Max col: {ws.max_column}")
print("\n=== FIRST 20 ROWS, COLS 1-12 ===")
for row in range(1, 21):
    cells = []
    for col in range(1, 13):
        v = ws.cell(row, col).value
        cells.append(str(v)[:15] if v is not None else '')
    if any(cells):
        print(f"Row {row:2d}: " + " | ".join(f"{c:<15}" for c in cells))
PYTHON);

$cmd = $python . ' ' . escapeshellarg($inspectScript) . ' ' . escapeshellarg($latestDhl) . ' 2>&1';
$output = shell_exec($cmd);
echo "<pre>" . htmlspecialchars($output) . "</pre>";
?>
