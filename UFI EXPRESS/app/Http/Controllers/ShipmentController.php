<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use App\Models\Company;
use App\Models\Carrier;
use App\Models\RateType;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    public function index()
    {
        $shipments = Shipment::with(['company', 'carrier', 'rateType'])->latest('date')->get();
        return view('shipments.index', compact('shipments'));
    }

    public function create()
    {
        $companies = Company::orderBy('name')->get();
        $carriers = Carrier::orderBy('name')->get();
        $rateTypes = RateType::with('carrier')->orderBy('name')->get();
        $countries = \App\Models\Zone::select('country')->whereNotNull('country')->distinct()->orderBy('country')->get();
        return view('shipments.create', compact('companies', 'carriers', 'rateTypes', 'countries'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'carrier_id' => 'required|exists:carriers,id',
            'rate_type_id' => 'nullable|exists:rate_types,id',
            'date' => 'required|date',
            'description' => 'required|string',
            'awb_number' => 'required|string',
            'buyer' => 'nullable|string',
            'country' => 'required|string',
            'weight' => 'required|numeric|min:0.1',
            'base_amount' => 'required|numeric|min:0',
            'premium_charge' => 'nullable|numeric|min:0',
            'fuel_charge' => 'nullable|numeric|min:0',
            'duty_tax' => 'nullable|numeric|min:0',
        ]);

        $validated['premium_charge'] = $validated['premium_charge'] ?? 0;
        $validated['fuel_charge'] = $validated['fuel_charge'] ?? 0;
        $validated['duty_tax'] = $validated['duty_tax'] ?? 0;

        $validated['total_amount'] = $validated['base_amount'] + $validated['premium_charge'] + $validated['fuel_charge'] + $validated['duty_tax'];

        Shipment::create($validated);
        return redirect()->route('shipments.index')->with('success', 'Shipment order placed successfully.');
    }

    public function edit(Shipment $shipment)
    {
        // To be implemented
    }

    public function update(Request $request, Shipment $shipment)
    {
        // To be implemented
    }

    public function destroy(Shipment $shipment)
    {
        $shipment->delete();
        return redirect()->route('shipments.index')->with('success', 'Shipment deleted.');
    }
}
