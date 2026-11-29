<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->handle(Illuminate\Http\Request::capture());

use Illuminate\Support\Facades\DB;

echo "<h3>Carriers in Database:</h3><pre>";
$carriers = DB::table('carriers')->get(['id','name','currency']);
foreach ($carriers as $c) {
    echo "ID: {$c->id} | Name: [{$c->name}] | Currency: {$c->currency}\n";
}
echo "</pre>";

echo "<h3>DHL-Bangladesh Rate Count:</h3><pre>";
$dhlCarrier = DB::table('carriers')->where('name','DHL-Bangladesh')->first();
if ($dhlCarrier) {
    $rateCount = DB::table('rates')->where('carrier_id', $dhlCarrier->id)->count();
    $zoneCount = DB::table('country_zones')->where('carrier_id', $dhlCarrier->id)->count();
    echo "Rates: $rateCount\nZones: $zoneCount\n";
} else {
    echo "DHL-Bangladesh carrier NOT FOUND!\n";
}
echo "</pre>";
