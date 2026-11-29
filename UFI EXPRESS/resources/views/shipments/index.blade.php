@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="card-title" style="margin-bottom: 0; border: none;">Shipment Orders</h1>
    <a href="{{ route('shipments.create') }}" class="btn">Place New Order</a>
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
                    <th>Date</th>
                    <th>Company</th>
                    <th>AWB No</th>
                    <th>Via</th>
                    <th>Dest</th>
                    <th>Weight</th>
                    <th>Total ($)</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($shipments as $shipment)
                <tr>
                    <td>{{ $shipment->date }}</td>
                    <td>{{ $shipment->company->name ?? 'N/A' }}</td>
                    <td>{{ $shipment->awb_number }}</td>
                    <td>{{ $shipment->carrier->name ?? 'N/A' }}</td>
                    <td>{{ $shipment->country }}</td>
                    <td>{{ $shipment->weight }} KG</td>
                    <td>${{ number_format($shipment->total_amount, 2) }}</td>
                    <td>
                        <form action="{{ route('shipments.destroy', $shipment) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-secondary" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" style="text-align: center; color: var(--text-muted);">No shipments found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
