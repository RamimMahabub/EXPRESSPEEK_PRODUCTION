@extends('layouts.operations-dashboard')

@section('title', 'Dashboard')

@section('content')
@php
    $statusClass = fn ($status) => in_array($status, ['pending','in_transit','picked_up','connected_to_carrier','out_for_delivery','delivered','failed','returned']) ? $status : 'pending';
    $activityValues = $activity->pluck('value')->map(fn ($value) => (int) $value)->values();
    $chartValues = $activityValues->contains(fn ($value) => $value > 0) ? $activityValues : collect([0,0,0,0,0,0,0]);
    $chartMax = max(5, $chartValues->max());
    $chartPoints = $chartValues->map(fn ($value, $index) => (10 + ($index * 113.33)).','.(138 - (($value / $chartMax) * 108)))->join(' ');
@endphp

{{-- Executive Header --}}
<header class="ops-header-bar">
    <div class="ops-header-copy">
        <h1>Welcome back, {{ str(auth()->user()->name)->before(' ') }}</h1>
        <p>{{ $stats['total'] }} total shipments · {{ $stats['in_transit'] }} in transit</p>
    </div>
    <div class="ops-header-actions">
        <a class="ops-btn ops-btn-primary" href="{{ route('customer.shipments.create') }}">
            <svg class="ops-icon" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
            Ship Now
        </a>
        <a class="ops-btn ops-btn-secondary" href="{{ route('quote') }}" data-open-quote-modal>Check Delivery Cost</a>
        <a class="ops-btn ops-btn-secondary" href="{{ route('sourcing.create') }}">Shop from Bangladesh</a>
    </div>
</header>

{{-- Unified KPI Strip --}}
<section class="ops-kpi-strip" aria-label="Shipment summary">
    <a class="ops-kpi-cell" href="{{ route('customer.shipments.index') }}">
        <p class="ops-kpi-label">Total Shipments</p>
        <p class="ops-kpi-value">{{ number_format($stats['total']) }}</p>
        <p class="ops-kpi-meta">All bookings</p>
    </a>
    <a class="ops-kpi-cell" href="{{ route('customer.shipments.index', ['status' => 'pending']) }}">
        <p class="ops-kpi-label">Pending</p>
        <p class="ops-kpi-value">{{ number_format($stats['pending']) }}</p>
        <p class="ops-kpi-meta warn">Awaiting pickup</p>
    </a>
    <a class="ops-kpi-cell" href="{{ route('customer.shipments.index', ['status' => 'in_transit']) }}">
        <p class="ops-kpi-label">In Transit</p>
        <p class="ops-kpi-value">{{ number_format($stats['in_transit']) }}</p>
        <p class="ops-kpi-meta">On the way</p>
    </a>
    <a class="ops-kpi-cell" href="{{ route('customer.shipments.index', ['status' => 'delivered']) }}">
        <p class="ops-kpi-label">Delivered</p>
        <p class="ops-kpi-value">{{ number_format($stats['delivered']) }}</p>
        <p class="ops-kpi-meta good">Completed</p>
    </a>
    <a class="ops-kpi-cell" href="{{ route('customer.sourcing-requests.index') }}">
        <p class="ops-kpi-label">Shop BD Orders</p>
        <p class="ops-kpi-value">{{ number_format($stats['order_requests']) }}</p>
        <p class="ops-kpi-meta">Sourcing requests</p>
    </a>
</section>

{{-- Main Content Grid --}}
<section class="ops-grid">
    <div class="ops-stack">
        {{-- Recent Shipments --}}
        <article class="ops-panel ops-card">
            <div class="ops-section-head">
                <h2 class="ops-title">Recent Shipments</h2>
                <a class="ops-link" href="{{ route('customer.shipments.index') }}">View all →</a>
            </div>
            @if($recentShipments->isEmpty())
                <div class="ops-empty">
                    <p style="margin:0 0 12px;">You haven’t booked any shipments yet.</p>
                    <a class="ops-btn ops-btn-primary" href="{{ route('customer.shipments.create') }}">Create Your First Shipment</a>
                </div>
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
                            @foreach($recentShipments as $shipment)
                                <tr>
                                    <td class="ops-tracking">{{ $shipment->tracking_number }}</td>
                                    <td>
                                        <strong>{{ $shipment->receiver_name }}</strong>
                                        <small>{{ $shipment->created_at?->format('M d, Y') }}</small>
                                    </td>
                                    <td>
                                        <strong>{{ $shipment->receiver_city ?: '—' }}</strong>
                                        <small>{{ $shipment->receiver_country }}</small>
                                    </td>
                                    <td><span class="ops-status {{ $statusClass($shipment->status) }}">{{ $shipment->status_label }}</span></td>
                                    <td><a class="ops-action-link" href="{{ route('customer.shipments.show', $shipment) }}">View</a></td>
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
                        <linearGradient id="custActivityFill" x1="0" y1="0" x2="0" y2="1">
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
                    <polygon points="10,138 {{ $chartPoints }} 690,138" fill="url(#custActivityFill)"/>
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
                <span>Delivered<strong>{{ $stats['delivered'] }}</strong></span>
                <span>Exceptions<strong>{{ $stats['exceptions'] }}</strong></span>
            </div>
        </article>
    </div>

    <aside class="ops-stack">
        {{-- Quick Access --}}
        <article class="ops-panel ops-card">
            <div class="ops-section-head">
                <h2 class="ops-title">Quick Access</h2>
            </div>
            <div class="ops-quick-list">
                <a class="ops-quick-row" href="{{ route('customer.shipments.create') }}">
                    <span class="ops-quick-row-left"><svg class="ops-icon" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>Create Shipment</span>
                    <span>→</span>
                </a>
                <a class="ops-quick-row" href="{{ route('customer.address-book.page') }}">
                    <span class="ops-quick-row-left"><svg class="ops-icon" viewBox="0 0 24 24"><path d="M5 4h14v17H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/></svg>Address Book</span>
                    <span>→</span>
                </a>
                <a class="ops-quick-row" href="{{ route('customer.sourcing-requests.index') }}">
                    <span class="ops-quick-row-left"><svg class="ops-icon" viewBox="0 0 24 24"><path d="M6 8h12l1 13H5L6 8Z"/></svg>Shop BD Orders</span>
                    <span>→</span>
                </a>
                <a class="ops-quick-row" href="{{ route('volumetric-weight-calculator') }}">
                    <span class="ops-quick-row-left"><svg class="ops-icon" viewBox="0 0 24 24"><path d="M4 19V5h16v14H4Z"/></svg>Weight Calculator</span>
                    <span>→</span>
                </a>
                <a class="ops-quick-row" href="{{ route('profile.edit') }}">
                    <span class="ops-quick-row-left"><svg class="ops-icon" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>Profile Settings</span>
                    <span>→</span>
                </a>
            </div>
        </article>

        {{-- Direct Support Card (Clean Navy, No Giant "?" Watermark) --}}
        <article class="ops-panel ops-card" style="background:#0B1A3B;border-color:#0B1A3B;color:#fff;">
            <h2 class="ops-title" style="color:#fff;margin-bottom:6px;">Need help with a parcel?</h2>
            <p style="margin:0 0 14px;font-size:13px;color:#CBD5E1;line-height:1.5;">Message our Dhaka desk on WhatsApp or call us directly for quick assistance.</p>
            <a href="https://wa.me/8801400659902" target="_blank" rel="noopener noreferrer" class="ops-btn ops-btn-primary" style="width:100%;">
                Chat on WhatsApp
            </a>
        </article>
    </aside>
</section>

<div style="margin-top:20px;">
    <x-dashboard-tracking-search
        :action="route('customer.dashboard')"
        :tracking-number="$trackingNumber"
        :shipment="$trackedShipment"
        :error="$trackingError"
        :lookup-unavailable="$trackingLookupUnavailable"
    />
</div>
@endsection
