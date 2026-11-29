<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use App\Models\Rate;
use App\Models\RateType;

class PricingController extends Controller
{
    public function calculate(Request $request)
    {
        $request->validate([
            'company_id' => 'required|exists:companies,id',
            'carrier_id' => 'required|exists:carriers,id',
            'rate_type_id' => 'required|exists:rate_types,id',
            'weight' => 'required|numeric|min:0.1',
            'country' => 'required|string', // Real app would map country to Zone. For now, assume it inputs 'Zone 1' etc.
            'description' => 'required|string',
        ]);

        $company = Company::find($request->company_id);
        $weight = (float)$request->weight;
        $country = $request->country;

        // Map description to rate type (document vs non-document)
        $itemType = ($request->description === 'DOCUMENT') ? 'document' : 'non-document';

        // Lookup the zone for this country and carrier
        $zoneRecord = \App\Models\Zone::where('carrier_id', $request->carrier_id)
                                      ->where('country', $country)
                                      ->first();
                                      
        $zone = $zoneRecord ? $zoneRecord->name : $country; // Fallback to raw input if not found (e.g. 'Zone 1')

        $rateType = RateType::find($request->rate_type_id);
        
        if (!$rateType) {
            return response()->json(['error' => 'Rate card not found.'], 404);
        }

        // Example: 0.2 -> 0.5.  1.2 -> 1.5
        $roundedWeight = ceil($weight * 2) / 2;

        // Now lookup the rate for this rate type, zone, and item type
        $rate = Rate::where('rate_type_id', $rateType->id)
                    ->where('zone_name', $zone)
                    ->where('type', $itemType)
                    ->where('weight', '>=', $roundedWeight)
                    ->orderBy('weight', 'asc')
                    ->first();

        if (!$rate) {
            return response()->json(['error' => 'No rate found for this weight/zone.'], 404);
        }

        $baseAmount = $rate->price;
        
        // As per user request, hardcode to 0 for now.
        $fuelSurchargePercent = 0; 
        $fuelCharge = $baseAmount * ($fuelSurchargePercent / 100);

        return response()->json([
            'base_amount' => round($baseAmount, 2),
            'fuel_charge' => round($fuelCharge, 2),
            'total_amount' => round($baseAmount + $fuelCharge, 2)
        ]);
    }
}
