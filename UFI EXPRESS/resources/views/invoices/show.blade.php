@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="card-title" style="margin-bottom: 0; border: none;">Invoice Details</h1>
    <div>
        <button onclick="window.print()" class="btn btn-secondary" style="margin-right: 0.5rem;">Print Bill</button>
        <a href="{{ route('invoices.index') }}" class="btn">Back</a>
    </div>
</div>

<div class="card" id="invoice-printable" style="background: white; color: #333; padding: 2rem;">
    <div style="margin-bottom: 2rem;">
        <h2 style="text-align: center; font-weight: bold; font-size: 1.5rem; text-decoration: underline; margin-bottom: 1.5rem;">BILL</h2>
        <div style="display: flex; justify-content: space-between; font-weight: bold;">
            <div>BILL REF NO: {{ $invoice->invoice_number }}</div>
            <div>DATE: {{ \Carbon\Carbon::parse($invoice->created_at)->format('d/m/Y') }}</div>
        </div>
        <div style="margin-top: 1.5rem; font-weight: bold;">
            TO,<br>
            {{ $invoice->company->name }}<br>
            {!! nl2br(e($invoice->company->address)) !!}
        </div>
        <div style="margin-top: 1.5rem; font-weight: bold; font-size: 1.1rem; text-decoration: underline;">
            SUBJECT:- COURIER SERVICE BILL FOR THE PERIOD OF {{ \Carbon\Carbon::parse($invoice->from_date)->format('M d, Y') }} TO {{ \Carbon\Carbon::parse($invoice->to_date)->format('M d, Y') }}
        </div>
    </div>

    <style>
        .invoice-table { width: 100%; border-collapse: collapse; font-size: 0.85rem; color: #000; }
        .invoice-table th, .invoice-table td { border: 1px solid #000; padding: 0.4rem; text-align: center; }
        .invoice-table th { background-color: #f3f4f6; font-weight: bold; }
        .text-right { text-align: right !important; }
        .highlight-yellow { background-color: yellow; font-weight: bold; }
    </style>

    <table class="invoice-table">
        <thead>
            <tr>
                <th>SL. NO</th>
                <th>DATE</th>
                <th>DES</th>
                <th>VIA</th>
                <th>AWB NO</th>
                <th>BUYER</th>
                <th>COUNTRY</th>
                <th>WEIGHT</th>
                <th>AMOUNT</th>
                <th>Premium</th>
                <th>FUEL CHARGE</th>
                <th>Duty tax</th>
                <th>TOTAL AMOUNT</th>
            </tr>
        </thead>
        <tbody>
            @foreach($shipments as $index => $shipment)
            <tr>
                <td>{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                <td>{{ \Carbon\Carbon::parse($shipment->date)->format('j/n/Y') }}</td>
                <td>{{ $shipment->description }}</td>
                <td>{{ $shipment->carrier->name ?? '' }}</td>
                <td>{{ $shipment->awb_number }}</td>
                <td>{{ $shipment->buyer }}</td>
                <td>{{ $shipment->country }}</td>
                <td>{{ number_format($shipment->weight, 2) }}</td>
                <td>${{ number_format($shipment->base_amount, 2) }}</td>
                <td>${{ number_format($shipment->premium_charge, 2) }}</td>
                <td>${{ number_format($shipment->fuel_charge, 2) }}</td>
                <td>${{ number_format($shipment->duty_tax, 2) }}</td>
                <td>${{ number_format($shipment->total_amount, 2) }}</td>
            </tr>
            @endforeach
            <tr>
                <td colspan="12" class="text-right" style="font-weight: bold;">TOTAL</td>
                <td style="font-weight: bold;">${{ number_format($invoice->total_usd, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <div style="margin-top: 2rem; width: 60%; font-size: 0.9rem;">
        <div style="display: grid; grid-template-columns: 180px 1fr; gap: 10px; margin-bottom: 0.5rem; align-items: center;">
            <div style="font-weight: bold;">EXCHANGE RATE:</div>
            <div class="highlight-yellow">$1.00 USD = {{ number_format($invoice->exchange_rate, 2) }} BDT</div>
        </div>
        
        <div style="display: grid; grid-template-columns: 180px 1fr; gap: 10px; margin-bottom: 0.5rem; align-items: center;">
            <div style="font-weight: bold;" class="text-right">US$:- {{ number_format($invoice->total_usd, 2) }} X {{ number_format($invoice->exchange_rate, 2) }} =</div>
            <div class="highlight-yellow">{{ number_format($invoice->total_bdt, 2) }} BDT</div>
        </div>
        
        <div style="display: grid; grid-template-columns: 180px 1fr; gap: 10px; margin-bottom: 0.5rem; align-items: center;">
            <div style="font-weight: bold;" class="text-right">IN WORDS -</div>
            <div class="highlight-yellow">...</div> <!-- You can add a PHP number to words formatter later -->
        </div>

        <div style="margin-top: 1rem;" class="highlight-yellow">
            PLEASE ISSUE THE CHEQUE IN FAVOR OF "UFI EXPRESS"
        </div>
    </div>
</div>
@endsection
