@extends('layouts.operations-dashboard')

@section('title', 'Admin Dashboard')
@section('notification-count', $newSourcingCount ?: '1')

@section('content')
@php
    $statusClass = fn ($status) => in_array($status, ['pending','in_transit','picked_up','connected_to_carrier','out_for_delivery','delivered','failed','returned']) ? $status : 'pending';
    $activityValues = $activity->pluck('value')->map(fn ($value) => (int) $value)->values();
    $chartValues = $activityValues->contains(fn ($value) => $value > 0) ? $activityValues : collect([0,0,0,0,0,0,0]);
    $chartMax = max(5, $chartValues->max());
    $chartPoints = $chartValues->map(fn ($value, $index) => (10 + ($index * 113.33)).','.(138 - (($value / $chartMax) * 108)))->join(' ');
    $totalUsers = max(1, $userStats['total']);
@endphp

{{-- Executive Header --}}
<header class="ops-header-bar">
    <div class="ops-header-copy">
        <h1>Welcome back, {{ str(auth()->user()->name)->before(' ') }}</h1>
        <p>{{ $shipmentStats['pending'] }} pending pickups · {{ $newSourcingCount }} new sourcing requests awaiting review</p>
    </div>
    <div class="ops-header-actions">
        <a class="ops-btn ops-btn-primary" href="{{ route('admin.shipments.create') }}">
            <svg class="ops-icon" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
            Create Shipment
        </a>
        <a class="ops-btn ops-btn-secondary" href="{{ route('admin.shipments.index') }}">Manage Shipments</a>
        <a class="ops-btn ops-btn-secondary" href="{{ route('admin.sourcing-requests.index') }}">Shop BD ({{ $newSourcingCount }})</a>
    </div>
</header>

{{-- Unified KPI Strip --}}
<section class="ops-kpi-strip" aria-label="Operations summary">
    <a class="ops-kpi-cell" href="{{ route('admin.shipments.index') }}">
        <p class="ops-kpi-label">Total Shipments</p>
        <p class="ops-kpi-value">{{ number_format($shipmentStats['total']) }}</p>
        <p class="ops-kpi-meta">All platform shipments</p>
    </a>
    <a class="ops-kpi-cell" href="{{ route('admin.shipments.index', ['statuses' => ['pending']]) }}">
        <p class="ops-kpi-label">Pending Pickup</p>
        <p class="ops-kpi-value">{{ number_format($shipmentStats['pending']) }}</p>
        <p class="ops-kpi-meta warn">Awaiting action</p>
    </a>
    <a class="ops-kpi-cell" href="{{ route('admin.shipments.index', ['statuses' => ['in_transit']]) }}">
        <p class="ops-kpi-label">In Transit</p>
        <p class="ops-kpi-value">{{ number_format($shipmentStats['in_transit']) }}</p>
        <p class="ops-kpi-meta">Active movements</p>
    </a>
    <a class="ops-kpi-cell" href="{{ route('admin.shipments.index', ['statuses' => ['connected_to_carrier', 'delivered']]) }}">
        <p class="ops-kpi-label">Delivered / Connected</p>
        <p class="ops-kpi-value">{{ number_format($shipmentStats['delivered']) }}</p>
        <p class="ops-kpi-meta good">Completed handoffs</p>
    </a>
    <a class="ops-kpi-cell" href="{{ route('admin.sourcing-requests.index') }}">
        <p class="ops-kpi-label">Sourcing Requests</p>
        <p class="ops-kpi-value">{{ number_format($totalSourcingCount) }}</p>
        <p class="ops-kpi-meta {{ $newSourcingCount > 0 ? 'alert' : '' }}">{{ $newSourcingCount }} new requests</p>
    </a>
</section>

{{-- Main Operations Grid --}}
<section class="ops-grid">
    <div class="ops-stack">
        {{-- Recent Shipments --}}
        <article class="ops-panel ops-card">
            <div class="ops-section-head">
                <h2 class="ops-title">Recent Shipments</h2>
                <a class="ops-link" href="{{ route('admin.shipments.index') }}">View all →</a>
            </div>
            @if($recentShipments->isEmpty())
                <div class="ops-empty">No shipments have been created yet.</div>
            @else
                <div class="ops-table-wrap">
                    <table class="ops-table">
                        <thead>
                            <tr>
                                <th>Tracking #</th>
                                <th>Sender</th>
                                <th>Destination</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentShipments as $shipment)
                                <tr>
                                    <td class="ops-tracking">{{ $shipment->tracking_number }}</td>
                                    <td>
                                        <strong>{{ $shipment->sender_name ?: ($shipment->sender?->name ?: 'Unknown') }}</strong>
                                        <small>{{ $shipment->receiver_name }}</small>
                                    </td>
                                    <td>
                                        <strong>{{ $shipment->receiver_city ?: '—' }}</strong>
                                        <small>{{ $shipment->receiver_country }}</small>
                                    </td>
                                    <td><span class="ops-status {{ $statusClass($shipment->status) }}">{{ $shipment->status_label }}</span></td>
                                    <td><a class="ops-action-link" href="{{ route('admin.shipments.edit', $shipment) }}">Manage</a></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </article>

        {{-- 7-Day Activity --}}
        <article class="ops-panel ops-card">
            <div class="ops-section-head">
                <h2 class="ops-title">Shipment Activity</h2>
                <span class="ops-kpi-meta">Last 7 days</span>
            </div>
            <div class="ops-chart">
                <svg viewBox="0 0 700 148" preserveAspectRatio="none" role="img" aria-label="Seven day shipment activity">
                    <defs>
                        <linearGradient id="adminActivityFill" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0" stop-color="#1652C5" stop-opacity=".18"/>
                            <stop offset="1" stop-color="#1652C5" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    <g stroke="#E2E8F0" stroke-width="1" stroke-dasharray="4 4">
                        <line x1="0" y1="30" x2="700" y2="30"/>
                        <line x1="0" y1="66" x2="700" y2="66"/>
                        <line x1="0" y1="102" x2="700" y2="102"/>
                        <line x1="0" y1="138" x2="700" y2="138"/>
                    </g>
                    <polygon points="10,138 {{ $chartPoints }} 690,138" fill="url(#adminActivityFill)"/>
                    <polyline points="{{ $chartPoints }}" fill="none" stroke="#1652C5" stroke-width="2.5" vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round"/>
                    @foreach($chartValues as $index => $value)
                        <circle cx="{{ 10 + ($index * 113.33) }}" cy="{{ 138 - (($value / $chartMax) * 108) }}" r="3.5" fill="#1652C5"/>
                    @endforeach
                </svg>
                <div class="ops-chart-labels">
                    @foreach($activity as $point)<span>{{ $point['label'] }}</span>@endforeach
                </div>
            </div>
            <div class="ops-legend">
                <span>Pending<strong>{{ $shipmentStats['pending'] }}</strong></span>
                <span>In Transit<strong>{{ $shipmentStats['in_transit'] }}</strong></span>
                <span>Delivered<strong>{{ $shipmentStats['delivered'] }}</strong></span>
                <span>Total<strong>{{ $shipmentStats['total'] }}</strong></span>
            </div>
        </article>
    </div>

    <aside class="ops-stack">
        {{-- User Overview --}}
        <article class="ops-panel ops-card">
            <div class="ops-section-head">
                <h2 class="ops-title">User Overview</h2>
                <a class="ops-link" href="{{ route('admin.users.index') }}">Manage</a>
            </div>
            <div>
                @foreach([['Admins', $userStats['admins']], ['Customers', $userStats['customers']], ['Agents', $userStats['agents']]] as [$label, $count])
                    <div class="ops-list-row">
                        <div style="flex:1;min-width:0;">
                            <span>{{ $label }}</span>
                            <div class="ops-progress"><i style="width:{{ max(4, round(($count / $totalUsers) * 100)) }}%"></i></div>
                        </div>
                        <strong>{{ $count }}</strong>
                    </div>
                @endforeach
                <div class="ops-list-row">
                    <span>Total users</span>
                    <strong>{{ $userStats['total'] }}</strong>
                </div>
            </div>
        </article>

        {{-- Quick Access --}}
        <article class="ops-panel ops-card">
            <div class="ops-section-head">
                <h2 class="ops-title">Quick Access</h2>
            </div>
            <div class="ops-quick-list">
                <a class="ops-quick-row" href="{{ route('admin.address-book.page') }}">
                    <span class="ops-quick-row-left"><svg class="ops-icon" viewBox="0 0 24 24"><path d="M5 4h14v17H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/></svg>Address Book</span>
                    <span>→</span>
                </a>
                <a class="ops-quick-row" href="{{ route('admin.rates.import.create') }}">
                    <span class="ops-quick-row-left"><svg class="ops-icon" viewBox="0 0 24 24"><path d="M12 16V4M7 9l5-5 5 5M4 14v6h16v-6"/></svg>Rate Upload</span>
                    <span>→</span>
                </a>
                <a class="ops-quick-row" href="{{ route('quote') }}" data-open-quote-modal>
                    <span class="ops-quick-row-left"><svg class="ops-icon" viewBox="0 0 24 24"><path d="M6 3h10l3 3v15H6z"/><path d="M9 11h6M9 15h6"/></svg>Check Delivery Cost</span>
                    <span>→</span>
                </a>
                <a class="ops-quick-row" href="{{ route('admin.sourcing-requests.index') }}">
                    <span class="ops-quick-row-left"><svg class="ops-icon" viewBox="0 0 24 24"><path d="M6 8h12l1 13H5L6 8Z"/></svg>Sourcing Requests</span>
                    <span>→</span>
                </a>
                <a class="ops-quick-row" href="{{ route('profile.edit') }}">
                    <span class="ops-quick-row-left"><svg class="ops-icon" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>Profile Settings</span>
                    <span>→</span>
                </a>
            </div>
        </article>
    </aside>
</section>

<div style="margin-top:20px;">
    <x-dashboard-tracking-search
        :action="route('admin.dashboard')"
        :tracking-number="$trackingNumber"
        :shipment="$trackedShipment"
        :error="$trackingError"
        :lookup-unavailable="$trackingLookupUnavailable"
    />
</div>
@endsection
