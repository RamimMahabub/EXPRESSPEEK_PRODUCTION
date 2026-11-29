<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

echo "<h3>Running Setup...</h3>";

try {
    // 1. Run Migrations (just in case)
    \Artisan::call('migrate', ['--force' => true]);
    echo "Migrations: " . nl2br(\Artisan::output()) . "<br><hr>";
    
    // 2. Link Storage
    \Artisan::call('storage:link');
    echo "Storage Link: " . nl2br(\Artisan::output()) . "<br><hr>";
    
    // 3. Cache Config
    \Artisan::call('config:cache');
    echo "Config Cache: " . nl2br(\Artisan::output()) . "<br><hr>";

    // 4. Cache Routes
    \Artisan::call('route:cache');
    echo "Route Cache: " . nl2br(\Artisan::output()) . "<br><hr>";

    echo "<h2 style='color:green;'>✅ All Done! Your app should be live. Please delete this setup.php file for security.</h2>";
} catch (\Exception $e) {
    echo "<h2 style='color:red;'>Error:</h2> " . $e->getMessage();
}
