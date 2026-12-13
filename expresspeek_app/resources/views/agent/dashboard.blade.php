@extends('layouts.operations-dashboard')

@section('title', 'Agent Dashboard')
@section('notification-count', $stats['pending'] ?: '1')

@section('content')
@php
    $statusClass = fn ($status) => in_array($status, ['pending','in_transit','picked_up','connected_to_carrier','out_for_delivery','delivered','failed','returned']) ? $status : 'pending';
    $activityValues = $activity->pluck('value')->map(fn ($value) => (int) $value)->values();
    $chartValues = $activityValues->contains(fn ($value) => $value > 0) ? $activityValues : collect([0,0,0,0,0,0,0]);
    $chartMax = max(5, $chartValues->max());
    $chartPoints = $chartValues->map(fn ($value, $index) => (10 + ($index * 113.33)).','.(138 - (($value / $chartMax) * 108)))->join(' ');
    $completed = $stats['total'] > 0 ? round(($shipments->whereIn('status',['connected_to_carrier','delivered'])->count() / $stats['total']) * 100) : 100;
@endphp

{{-- Executive Header --}}
<header class="ops-header-bar">
    <div class="ops-header-copy">
        <h1>Welcome back, {{ str(auth()->user()->name)->before(' ') }}</h1>
        <p>{{ $stats['pending'] }} pickups awaiting action · {{ $stats['out_for_delivery'] }} out for delivery</p>
    </div>
    <div class="ops-header-actions">
        <a class="ops-btn ops-btn-primary" href="{{ route('agent.shipments.create') }}">
            <svg class="ops-icon" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
            Create Shipment
        </a>
        <a class="ops-btn ops-btn-secondary" href="{{ route('agent.shipments.index') }}">Delivery Queue</a>
        <a class="ops-btn ops-btn-secondary" href="{{ route('quote') }}" data-open-quote-modal>Check Delivery Cost</a>
    </div>
</header>

{{-- Unified KPI Strip --}}
<section class="ops-kpi-strip" aria-label="Agent workload summary">
    <a class="ops-kpi-cell" href="{{ route('agent.shipments.index') }}">
        <p class="ops-kpi-label">Total Assigned</p>
        <p class="ops-kpi-value">{{ number_format($stats['total']) }}</p>
        <p class="ops-kpi-meta">All assigned shipments</p>
    </a>
    <a class="ops-kpi-cell" href="{{ route('agent.shipments.index', ['statuses' => ['pending']]) }}">
        <p class="ops-kpi-label">Pending Pickup</p>
        <p class="ops-kpi-value">{{ number_format($stats['pending']) }}</p>
        <p class="ops-kpi-meta warn">Needs attention</p>
    </a>
    <a class="ops-kpi-cell" href="{{ route('agent.shipments.index', ['statuses' => ['in_transit']]) }}">
        <p class="ops-kpi-label">In Transit</p>
        <p class="ops-kpi-value">{{ number_format($stats['in_transit']) }}</p>
        <p class="ops-kpi-meta">Moving now</p>
    </a>
    <a class="ops-kpi-cell" href="{{ route('agent.shipments.index', ['statuses' => ['out_for_delivery']]) }}">
        <p class="ops-kpi-label">Out for Delivery</p>
        <p class="ops-kpi-value">{{ number_format($stats['out_for_delivery']) }}</p>
        <p class="ops-kpi-meta alert">Final-mile queue</p>
    </a>
    <a class="ops-kpi-cell" href="{{ route('agent.shipments.index', ['statuses' => ['connected_to_carrier', 'delivered'], 'today' => 1]) }}">
        <p class="ops-kpi-label">Completed Today</p>
        <p class="ops-kpi-value">{{ number_format($stats['delivered_today']) }}</p>
        <p class="ops-kpi-meta good">Connected or delivered</p>
    </a>
</section>

{{-- Main Operations Grid --}}
<section class="ops-grid">
    <div class="ops-stack">
        {{-- Delivery Queue --}}
        <article class="ops-panel ops-card">
            <div class="ops-section-head">
                <h2 class="ops-title">Delivery Queue</h2>
                <a class="ops-link" href="{{ route('agent.shipments.index') }}">View all →</a>
            </div>
            @if($shipments->isEmpty())
                <div class="ops-empty">No shipments are currently assigned to you.</div>
            @else
                <div class="ops-table-wrap">
                    <table class="ops-table">
                        <thead>
                            <tr>
                                <th>Tracking #</th>
                                <th>Recipient</th>
                                <th>Destination</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($shipments->take(8) as $shipment)
                                <tr>
                                    <td class="ops-tracking">{{ $shipment->tracking_number }}</td>
                                    <td>
                                        <strong>{{ $shipment->receiver_name }}</strong>
                                        <small>{{ $shipment->sender_name ?: ($shipment->sender?->name ?: 'Unknown sender') }}</small>
                                    </td>
                                    <td>
                                        <strong>{{ $shipment->receiver_city ?: '—' }}</strong>
                                        <small>{{ $shipment->receiver_country }}</small>
                                    </td>
                                    <td><span class="ops-status {{ $statusClass($shipment->status) }}">{{ $shipment->status_label }}</span></td>
                                    <td><a class="ops-action-link" href="{{ route('agent.shipments.edit', $shipment) }}">Update</a></td>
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
                <h2 class="ops-title">Assignment Activity</h2>
                <span class="ops-kpi-meta">Last 7 days</span>
            </div>
            <div class="ops-chart">
                <svg viewBox="0 0 700 148" preserveAspectRatio="none" role="img" aria-label="Seven day assignment activity">
                    <defs>
                        <linearGradient id="agentActivityFill" x1="0" y1="0" x2="0" y2="1">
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
                    <polygon points="10,138 {{ $chartPoints }} 690,138" fill="url(#agentActivityFill)"/>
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
                <span>Pending<strong>{{ $stats['pending'] }}</strong></span>
                <span>In Transit<strong>{{ $stats['in_transit'] }}</strong></span>
                <span>Out for Delivery<strong>{{ $stats['out_for_delivery'] }}</strong></span>
                <span>Completed Today<strong>{{ $stats['delivered_today'] }}</strong></span>
            </div>
        </article>
    </div>

    <aside class="ops-stack">
        <article class="ops-panel ops-card">
            <div class="ops-section-head">
                <h2 class="ops-title">Today’s Focus</h2>
            </div>
            <div>
                <div class="ops-list-row"><span>Awaiting pickup</span><strong>{{ $stats['pending'] }}</strong></div>
                <div class="ops-list-row"><span>Out for delivery</span><strong>{{ $stats['out_for_delivery'] }}</strong></div>
                <div class="ops-list-row"><span>Completed today</span><strong>{{ $stats['delivered_today'] }}</strong></div>
                <div class="ops-list-row">
                    <div style="flex:1;min-width:0;">
                        <span>Overall completion</span>
                        <div class="ops-progress"><i style="width:{{ max(4, $completed) }}%"></i></div>
                    </div>
                    <strong>{{ $completed }}%</strong>
                </div>
            </div>
        </article>

        <article class="ops-panel ops-card">
            <div class="ops-section-head">
                <h2 class="ops-title">Quick Access</h2>
            </div>
            <div class="ops-quick-list">
                <a class="ops-quick-row" href="{{ route('agent.shipments.create') }}">
                    <span class="ops-quick-row-left"><svg class="ops-icon" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>New Shipment</span>
                    <span>→</span>
                </a>
                <a class="ops-quick-row" href="{{ route('agent.shipments.index') }}">
                    <span class="ops-quick-row-left"><svg class="ops-icon" viewBox="0 0 24 24"><path d="M6 4h12v17H6z"/></svg>Full Queue</span>
                    <span>→</span>
                </a>
                <a class="ops-quick-row" href="{{ route('agent.address-book.page') }}">
                    <span class="ops-quick-row-left"><svg class="ops-icon" viewBox="0 0 24 24"><path d="M5 4h14v17H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/></svg>Address Book</span>
                    <span>→</span>
                </a>
                <a class="ops-quick-row" href="{{ route('customer-service') }}">
                    <span class="ops-quick-row-left"><svg class="ops-icon" viewBox="0 0 24 24"><path d="M4 14v-2a8 8 0 0 1 16 0v2"/></svg>Support</span>
                    <span>→</span>
                </a>
            </div>
        </article>
    </aside>
</section>

<div style="margin-top:20px;">
    <x-dashboard-tracking-search
        :action="route('agent.dashboard')"
        :tracking-number="$trackingNumber"
        :shipment="$trackedShipment"
        :error="$trackingError"
        :lookup-unavailable="$trackingLookupUnavailable"
    />
</div>
@endsection
