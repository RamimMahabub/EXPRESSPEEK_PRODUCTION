<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\GoogleSheetsService;
use App\Models\Carrier;
use App\Models\RateType;
use App\Models\Rate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class RateController extends Controller
{
    protected $sheetsService;

    public function __construct(GoogleSheetsService $sheetsService)
    {
        $this->sheetsService = $sheetsService;
    }

    public function index()
    {
        $carriers = Carrier::all();
        return view('rates.index', compact('carriers'));
    }

    public function sync(Request $request)
    {
        $request->validate([
            'spreadsheet_url' => 'required|url',
            'zone_spreadsheet_url' => 'nullable|url',
            'carrier_id' => 'required|exists:carriers,id',
        ]);

        // Since it's a Drive file, the ID is standard Drive ID length
        preg_match('/d\/([a-zA-Z0-9-_]+)/', $request->spreadsheet_url, $matches);
        $fileId = $matches[1] ?? null;

        if (!$fileId) {
            return back()->with('error', 'Invalid Google Drive/Sheets URL for Rates.');
        }

        $zoneFileId = null;
        if ($request->filled('zone_spreadsheet_url')) {
            preg_match('/d\/([a-zA-Z0-9-_]+)/', $request->zone_spreadsheet_url, $zoneMatches);
            $zoneFileId = $zoneMatches[1] ?? null;
            if (!$zoneFileId) {
                return back()->with('error', 'Invalid Google Drive/Sheets URL for Zones.');
            }
        }

        try {
            DB::beginTransaction();
            $carrierId = $request->carrier_id;

            // Sync Zones if provided
            $zonesCount = 0;
            if ($zoneFileId) {
                $parsedZones = $this->sheetsService->downloadAndParseZones($zoneFileId);
                
                // Clear old zones for carrier
                \App\Models\Zone::where('carrier_id', $carrierId)->delete();
                
                $insertZoneData = [];
                foreach ($parsedZones as $z) {
                    $insertZoneData[] = [
                        'carrier_id' => $carrierId,
                        'name' => $z['zone'],
                        'country' => $z['country'],
                        'country_code' => $z['country_code'],
                        'created_at' => now(),
                        'updated_at' => now()
                    ];
                }
                if (!empty($insertZoneData)) {
                    foreach(array_chunk($insertZoneData, 500) as $chunk) {
                        \App\Models\Zone::insert($chunk);
                    }
                }
                $zonesCount = count($parsedZones);
            }

            // Sync Rates
            $parsedData = $this->sheetsService->downloadAndParseExcel($fileId);
            
            // Loop through rate types (e.g., UFI 1, UFI 2)
            foreach ($parsedData['rates'] as $rateTypeName => $rateRows) {
                // Find or create the Rate Type
                $rateType = RateType::firstOrCreate([
                    'name' => $rateTypeName,
                    'carrier_id' => $carrierId
                ]);
                
                // Clear old rates for this RateType
                Rate::where('rate_type_id', $rateType->id)->delete();
                
                // Insert new rates
                $insertData = [];
                foreach ($rateRows as $r) {
                    $insertData[] = [
                        'rate_type_id' => $rateType->id,
                        'zone_name' => $r['zone'],
                        'type' => $r['type'],
                        'weight' => $r['kg'],
                        'price' => $r['price'],
                        'created_at' => now(),
                        'updated_at' => now()
                    ];
                }
                
                if (!empty($insertData)) {
                    // Bulk insert
                    foreach(array_chunk($insertData, 500) as $chunk) {
                        Rate::insert($chunk);
                    }
                }
            }
            
            DB::commit();

            $msg = 'Successfully synced ' . count($parsedData['rates']) . ' Rate Cards and updated SETTINGS (Fuel: ' . $parsedData['settings']['fuel_surcharge'] . '%).';
            if ($zonesCount > 0) {
                $msg .= ' Also synced ' . $zonesCount . ' Countries into Zones!';
            }

            return back()->with('success', $msg);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e);
            return back()->with('error', 'Error syncing rates: ' . $e->getMessage());
        }
    }
}
