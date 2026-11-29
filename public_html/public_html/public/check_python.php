<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

echo "<h3>1. Clearing Laravel Cache...</h3>";
try {
    \Artisan::call('config:clear');
    \Artisan::call('cache:clear');
    echo "Cache completely cleared.<br>";
} catch (\Exception $e) {
    echo "Could not clear cache: " . $e->getMessage() . "<br>";
}

echo "<h3>2. Searching for Python...</h3>";
$python3 = trim(shell_exec('which python3'));
$python = trim(shell_exec('which python'));

echo "<b>python3 path:</b> " . ($python3 ?: 'Not found') . "<br>";
if ($python3) echo "Version: " . shell_exec($python3 . ' --version 2>&1') . "<br>";

echo "<b>python path:</b> " . ($python ?: 'Not found') . "<br>";
if ($python) echo "Version: " . shell_exec($python . ' --version 2>&1') . "<br>";

echo "<h3>3. Current .env setting</h3>";
echo "PYTHON_BINARY = " . env('PYTHON_BINARY');
?>
