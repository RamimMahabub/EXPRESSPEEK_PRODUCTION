@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="card-title" style="margin-bottom: 0; border: none;">Place Shipment Order</h1>
    <a href="{{ route('shipments.index') }}" class="btn btn-secondary">Back to List</a>
</div>

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <form action="{{ route('shipments.store') }}" method="POST">
        @csrf
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label class="form-label" for="company_id">Select Company *</label>
                <select name="company_id" id="company_id" class="form-control" required>
                    <option value="">-- Choose Company --</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}">{{ $company->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="date">Connecting Date *</label>
                <input type="date" name="date" id="date" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label" for="description">Description *</label>
            <select name="description" id="description" class="form-control" required>
                <option value="DOCUMENT">DOCUMENT</option>
                <option value="GARMENT SAMPLE">GARMENT SAMPLE</option>
                <option value="OTHER">Other</option>
            </select>
        </div>

            <div class="form-group">
                <label class="form-label" for="carrier_id">Via (Carrier) *</label>
                <select name="carrier_id" id="carrier_id" class="form-control" required>
                    <option value="">-- Choose Carrier --</option>
                    @foreach($carriers as $carrier)
                        <option value="{{ $carrier->id }}">{{ $carrier->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label" for="rate_type_id">Rate Card *</label>
                <select name="rate_type_id" id="rate_type_id" class="form-control" required>
                    <option value="">-- Select Rate Card --</option>
                    @if(isset($rateTypes))
                        @foreach($rateTypes as $rt)
                            <option value="{{ $rt->id }}" data-carrier-id="{{ $rt->carrier_id }}">{{ $rt->name }} ({{ $rt->carrier->name ?? 'Unknown Carrier' }})</option>
                        @endforeach
                    @endif
                </select>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label class="form-label" for="awb_number">AWB Number *</label>
                <input type="text" name="awb_number" id="awb_number" class="form-control" required>
            </div>
        </div>


        
        <hr style="border: none; border-top: 1px solid var(--border); margin: 2rem 0;">
        <h3 style="margin-bottom: 1rem; color: var(--text-main);">Pricing & Charges (Auto-calculated placeholder)</h3>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label class="form-label" for="weight">Weight (KG) *</label>
                <input type="number" step="0.01" name="weight" id="weight" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="country">Country *</label>
                <select name="country" id="country" class="form-control" required>
                    <option value="">-- Select Country --</option>
                    @if(isset($countries))
                        @foreach($countries as $c)
                            <option value="{{ $c->country }}">{{ $c->country }}</option>
                        @endforeach
                    @else
                        <!-- Fallback for before zones are synced -->
                        <option value="Zone 1">Zone 1</option>
                        <option value="Zone 2">Zone 2</option>
                        <option value="Zone 3">Zone 3</option>
                        <option value="Zone 4">Zone 4</option>
                        <option value="Zone 5">Zone 5</option>
                        <option value="Zone 6">Zone 6</option>
                        <option value="Zone 7">Zone 7</option>
                    @endif
                </select>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label class="form-label" for="base_amount">Base Amount (USD) *</label>
                <input type="number" step="0.01" name="base_amount" id="base_amount" class="form-control" required readonly>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="premium_charge">Premium Charge (USD)</label>
                <input type="number" step="0.01" name="premium_charge" id="premium_charge" class="form-control" value="0">
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label class="form-label" for="fuel_charge">Fuel Charge (USD)</label>
                <input type="number" step="0.01" name="fuel_charge" id="fuel_charge" class="form-control" value="0" readonly>
            </div>

            <div class="form-group">
                <label class="form-label" for="duty_tax">Duty Tax (USD)</label>
                <input type="number" step="0.01" name="duty_tax" id="duty_tax" class="form-control" value="0">
            </div>
        </div>

        <button type="submit" class="btn" style="width: 100%; margin-top: 1rem;">Place Order</button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputs = ['company_id', 'rate_type_id', 'country', 'weight', 'description'];
    inputs.forEach(id => {
        document.getElementById(id).addEventListener('change', calculatePrice);
    });
    
    // Also recalculate if premium or duty tax changes manually
    ['premium_charge', 'duty_tax'].forEach(id => {
        document.getElementById(id).addEventListener('input', updateTotal);
    });

    const carrierSelect = document.getElementById('carrier_id');
    const rateCardSelect = document.getElementById('rate_type_id');
    const rateCardOptions = Array.from(rateCardSelect.options);

    // Initial filter if carrier is already selected (e.g. old form input validation)
    filterRateCards();

    carrierSelect.addEventListener('change', function() {
        filterRateCards();
        calculatePrice();
    });

    function filterRateCards() {
        const selectedCarrierId = carrierSelect.value;
        const currentSelectedRate = rateCardSelect.value;
        
        // Clear current options
        rateCardSelect.innerHTML = '';
        
        // Add back only matching options
        let hasSelectedRate = false;
        rateCardOptions.forEach(option => {
            if (option.value === '') {
                rateCardSelect.appendChild(option);
            } else {
                const optionCarrierId = option.getAttribute('data-carrier-id');
                if (selectedCarrierId === '' || optionCarrierId === selectedCarrierId) {
                    rateCardSelect.appendChild(option);
                    if (option.value === currentSelectedRate) {
                        hasSelectedRate = true;
                    }
                }
            }
        });
        
        // Reset selection if the previously selected option is no longer valid
        if (!hasSelectedRate) {
            rateCardSelect.value = '';
        } else {
            rateCardSelect.value = currentSelectedRate;
        }
    }

    function calculatePrice() {
        const data = {
            company_id: document.getElementById('company_id').value,
            carrier_id: document.getElementById('carrier_id').value,
            rate_type_id: document.getElementById('rate_type_id').value,
            country: document.getElementById('country').value,
            weight: document.getElementById('weight').value,
            description: document.getElementById('description').value
        };

        // We'll let the backend handle the Country to Zone mapping lookup.
        
        if (!data.company_id || !data.carrier_id || !data.rate_type_id || !data.country || !data.weight || !data.description) return;

        fetch('/api/calculate-price', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json'
            },
            body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                console.warn(data.error);
                return;
            }
            document.getElementById('base_amount').value = data.base_amount;
            document.getElementById('fuel_charge').value = data.fuel_charge;
            updateTotal();
        })
        .catch(err => console.error(err));
    }

    function updateTotal() {
        // Just for visual effect on frontend if we want to show total, 
        // Backend handles final sum.
    }
});
</script>
@endsection
