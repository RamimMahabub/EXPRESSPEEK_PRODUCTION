@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="card-title" style="margin-bottom: 0; border: none;">Invoices</h1>
    <a href="{{ route('invoices.create') }}" class="btn">Generate New Invoice</a>
</div>

<div class="card">
    @if(session('success'))
        <div style="background: rgba(16, 185, 129, 0.1); color: #10b981; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Invoice No</th>
                    <th>Company</th>
                    <th>Period</th>
                    <th>Total (USD)</th>
                    <th>Exch. Rate</th>
                    <th>Total (BDT)</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $invoice)
                <tr>
                    <td>{{ $invoice->invoice_number }}</td>
                    <td>{{ $invoice->company->name ?? 'N/A' }}</td>
                    <td>{{ $invoice->from_date }} to {{ $invoice->to_date }}</td>
                    <td>${{ number_format($invoice->total_usd, 2) }}</td>
                    <td>{{ $invoice->exchange_rate }}</td>
                    <td style="font-weight: bold;">৳{{ number_format($invoice->total_bdt, 2) }}</td>
                    <td>
                        <a href="{{ route('invoices.show', $invoice) }}" class="btn btn-secondary" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">View</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: var(--text-muted);">No invoices found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
