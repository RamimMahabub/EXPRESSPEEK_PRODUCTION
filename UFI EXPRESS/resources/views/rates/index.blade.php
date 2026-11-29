@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="card-title" style="margin-bottom: 0; border: none;">Rates Sync via Google Sheets</h1>
</div>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    @if(session('success'))
        <div style="background: rgba(16, 185, 129, 0.1); color: #10b981; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
            {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div style="background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
            {{ session('error') }}
        </div>
    @endif

    <p style="margin-bottom: 1.5rem; color: var(--text-muted);">
        To synchronize rates, make sure the Service Account email (<strong style="color: var(--text-main);">ufiexpress@ufi-express.iam.gserviceaccount.com</strong>) has Viewer access to the Google Sheet.
    </p>

    <form action="{{ route('rates.sync') }}" method="POST">
        @csrf
        <div class="form-group">
            <label class="form-label" for="carrier_id">Carrier</label>
            <select name="carrier_id" id="carrier_id" class="form-control" required>
                <option value="">-- Select Carrier --</option>
                @foreach($carriers as $carrier)
                    <option value="{{ $carrier->id }}">{{ $carrier->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label class="form-label" for="spreadsheet_url">Rates Google Sheet URL</label>
            <input type="url" name="spreadsheet_url" id="spreadsheet_url" class="form-control" required placeholder="https://docs.google.com/spreadsheets/d/...">
        </div>

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label class="form-label" for="zone_spreadsheet_url">Zones Google Sheet URL (Optional)</label>
            <input type="url" name="zone_spreadsheet_url" id="zone_spreadsheet_url" class="form-control" placeholder="https://docs.google.com/spreadsheets/d/...">
            <small style="color: #8892b0; margin-top: 0.5rem; display: block;">If provided, it will parse countries and zones from Table 1.</small>
        </div>

        <button type="submit" class="btn" style="width: 100%;">Sync Rates Now</button>
    </form>
</div>
@endsection
