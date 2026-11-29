@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="card-title" style="margin-bottom: 0; border: none;">Generate Invoice</h1>
    <a href="{{ route('invoices.index') }}" class="btn btn-secondary">Back</a>
</div>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    @if(session('error'))
        <div style="background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('invoices.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="form-label" for="company_id">Company *</label>
            <select name="company_id" id="company_id" class="form-control" required>
                <option value="">-- Select Company --</option>
                @foreach($companies as $company)
                    <option value="{{ $company->id }}">{{ $company->name }}</option>
                @endforeach
            </select>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label class="form-label" for="from_date">From Date *</label>
                <input type="date" name="from_date" id="from_date" class="form-control" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="to_date">To Date *</label>
                <input type="date" name="to_date" id="to_date" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="exchange_rate">Exchange Rate (1 USD = X BDT) *</label>
            <input type="number" step="0.01" name="exchange_rate" id="exchange_rate" class="form-control" value="123.29" required>
            <small style="color: var(--text-muted);">Enter the exchange rate to calculate the final amount in Taka.</small>
        </div>

        <button type="submit" class="btn" style="width: 100%;">Generate Bill</button>
    </form>
</div>
@endsection
