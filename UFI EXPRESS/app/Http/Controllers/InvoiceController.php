<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Company;
use App\Models\Shipment;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('company')->latest()->get();
        return view('invoices.index', compact('invoices'));
    }

    public function create()
    {
        $companies = Company::orderBy('name')->get();
        return view('invoices.create', compact('companies'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'company_id' => 'required|exists:companies,id',
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
            'exchange_rate' => 'required|numeric|min:1',
        ]);

        $companyId = $request->company_id;
        $fromDate = $request->from_date;
        $toDate = $request->to_date;
        $exchangeRate = $request->exchange_rate;

        // Fetch shipments for this period
        $shipments = Shipment::where('company_id', $companyId)
            ->whereBetween('date', [$fromDate, $toDate])
            ->get();

        if ($shipments->isEmpty()) {
            return back()->with('error', 'No shipments found for this company in the selected date range.');
        }

        $totalUsd = $shipments->sum('total_amount');
        $totalBdt = $totalUsd * $exchangeRate;

        $invoice = Invoice::create([
            'company_id' => $companyId,
            'invoice_number' => 'UFI/' . date('Y') . '/' . strtoupper(substr(md5(uniqid()), 0, 6)),
            'from_date' => $fromDate,
            'to_date' => $toDate,
            'total_usd' => $totalUsd,
            'exchange_rate' => $exchangeRate,
            'total_bdt' => $totalBdt,
        ]);

        return redirect()->route('invoices.show', $invoice)->with('success', 'Invoice generated successfully!');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load('company');
        
        $shipments = Shipment::where('company_id', $invoice->company_id)
            ->whereBetween('date', [$invoice->from_date, $invoice->to_date])
            ->with(['carrier'])
            ->orderBy('date')
            ->get();

        return view('invoices.show', compact('invoice', 'shipments'));
    }
}
