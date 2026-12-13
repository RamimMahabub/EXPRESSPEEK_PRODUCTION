<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<?php
    $statusClass = fn ($status) => in_array($status, ['pending','in_transit','picked_up','connected_to_carrier','out_for_delivery','delivered','failed','returned']) ? $status : 'pending';
    $activityValues = $activity->pluck('value')->map(fn ($value) => (int) $value)->values();
    $chartValues = $activityValues->contains(fn ($value) => $value > 0) ? $activityValues : collect([0,0,0,0,0,0,0]);
    $chartMax = max(5, $chartValues->max());
    $chartPoints = $chartValues->map(fn ($value, $index) => (10 + ($index * 113.33)).','.(138 - (($value / $chartMax) * 108)))->join(' ');
?>


<header class="ops-header-bar">
    <div class="ops-header-copy">
        <h1>Welcome back, <?php echo e(str(auth()->user()->name)->before(' ')); ?></h1>
        <p><?php echo e($stats['total']); ?> total shipments · <?php echo e($stats['in_transit']); ?> in transit</p>
    </div>
    <div class="ops-header-actions">
        <a class="ops-btn ops-btn-primary" href="<?php echo e(route('customer.shipments.create')); ?>">
            <svg class="ops-icon" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
            Ship Now
        </a>
        <a class="ops-btn ops-btn-secondary" href="<?php echo e(route('quote')); ?>" data-open-quote-modal>Check Delivery Cost</a>
        <a class="ops-btn ops-btn-secondary" href="<?php echo e(route('sourcing.create')); ?>">Shop from Bangladesh</a>
    </div>
</header>


<section class="ops-kpi-strip" aria-label="Shipment summary">
    <a class="ops-kpi-cell" href="<?php echo e(route('customer.shipments.index')); ?>">
        <p class="ops-kpi-label">Total Shipments</p>
        <p class="ops-kpi-value"><?php echo e(number_format($stats['total'])); ?></p>
        <p class="ops-kpi-meta">All bookings</p>
    </a>
    <a class="ops-kpi-cell" href="<?php echo e(route('customer.shipments.index', ['status' => 'pending'])); ?>">
        <p class="ops-kpi-label">Pending</p>
        <p class="ops-kpi-value"><?php echo e(number_format($stats['pending'])); ?></p>
        <p class="ops-kpi-meta warn">Awaiting pickup</p>
    </a>
    <a class="ops-kpi-cell" href="<?php echo e(route('customer.shipments.index', ['status' => 'in_transit'])); ?>">
        <p class="ops-kpi-label">In Transit</p>
        <p class="ops-kpi-value"><?php echo e(number_format($stats['in_transit'])); ?></p>
        <p class="ops-kpi-meta">On the way</p>
    </a>
    <a class="ops-kpi-cell" href="<?php echo e(route('customer.shipments.index', ['status' => 'delivered'])); ?>">
        <p class="ops-kpi-label">Delivered</p>
        <p class="ops-kpi-value"><?php echo e(number_format($stats['delivered'])); ?></p>
        <p class="ops-kpi-meta good">Completed</p>
    </a>
    <a class="ops-kpi-cell" href="<?php echo e(route('customer.sourcing-requests.index')); ?>">
        <p class="ops-kpi-label">Shop BD Orders</p>
        <p class="ops-kpi-value"><?php echo e(number_format($stats['order_requests'])); ?></p>
        <p class="ops-kpi-meta">Sourcing requests</p>
    </a>
</section>


<section class="ops-grid">
    <div class="ops-stack">
        
        <article class="ops-panel ops-card">
            <div class="ops-section-head">
                <h2 class="ops-title">Recent Shipments</h2>
                <a class="ops-link" href="<?php echo e(route('customer.shipments.index')); ?>">View all →</a>
            </div>
            <?php if($recentShipments->isEmpty()): ?>
                <div class="ops-empty">
                    <p style="margin:0 0 12px;">You haven’t booked any shipments yet.</p>
                    <a class="ops-btn ops-btn-primary" href="<?php echo e(route('customer.shipments.create')); ?>">Create Your First Shipment</a>
                </div>
            <?php else: ?>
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
                            <?php $__currentLoopData = $recentShipments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shipment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td class="ops-tracking"><?php echo e($shipment->tracking_number); ?></td>
                                    <td>
                                        <strong><?php echo e($shipment->receiver_name); ?></strong>
                                        <small><?php echo e($shipment->created_at?->format('M d, Y')); ?></small>
                                    </td>
                                    <td>
                                        <strong><?php echo e($shipment->receiver_city ?: '—'); ?></strong>
                                        <small><?php echo e($shipment->receiver_country); ?></small>
                                    </td>
                                    <td><span class="ops-status <?php echo e($statusClass($shipment->status)); ?>"><?php echo e($shipment->status_label); ?></span></td>
                                    <td><a class="ops-action-link" href="<?php echo e(route('customer.shipments.show', $shipment)); ?>">View</a></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </article>

        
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
                    <polygon points="10,138 <?php echo e($chartPoints); ?> 690,138" fill="url(#custActivityFill)"/>
                    <polyline points="<?php echo e($chartPoints); ?>" fill="none" stroke="#1652C5" stroke-width="2.5" vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round"/>
                    <?php $__currentLoopData = $chartValues; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <circle cx="<?php echo e(10 + ($index * 113.33)); ?>" cy="<?php echo e(138 - (($value / $chartMax) * 108)); ?>" r="3.5" fill="#1652C5"/>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </svg>
                <div class="ops-chart-labels">
                    <?php $__currentLoopData = $activity; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><span><?php echo e($point['label']); ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <div class="ops-legend">
                <span>Pending<strong><?php echo e($stats['pending']); ?></strong></span>
                <span>In Transit<strong><?php echo e($stats['in_transit']); ?></strong></span>
                <span>Delivered<strong><?php echo e($stats['delivered']); ?></strong></span>
                <span>Exceptions<strong><?php echo e($stats['exceptions']); ?></strong></span>
            </div>
        </article>
    </div>

    <aside class="ops-stack">
        
        <article class="ops-panel ops-card">
            <div class="ops-section-head">
                <h2 class="ops-title">Quick Access</h2>
            </div>
            <div class="ops-quick-list">
                <a class="ops-quick-row" href="<?php echo e(route('customer.shipments.create')); ?>">
                    <span class="ops-quick-row-left"><svg class="ops-icon" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>Create Shipment</span>
                    <span>→</span>
                </a>
                <a class="ops-quick-row" href="<?php echo e(route('customer.address-book.page')); ?>">
                    <span class="ops-quick-row-left"><svg class="ops-icon" viewBox="0 0 24 24"><path d="M5 4h14v17H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z"/></svg>Address Book</span>
                    <span>→</span>
                </a>
                <a class="ops-quick-row" href="<?php echo e(route('customer.sourcing-requests.index')); ?>">
                    <span class="ops-quick-row-left"><svg class="ops-icon" viewBox="0 0 24 24"><path d="M6 8h12l1 13H5L6 8Z"/></svg>Shop BD Orders</span>
                    <span>→</span>
                </a>
                <a class="ops-quick-row" href="<?php echo e(route('volumetric-weight-calculator')); ?>">
                    <span class="ops-quick-row-left"><svg class="ops-icon" viewBox="0 0 24 24"><path d="M4 19V5h16v14H4Z"/></svg>Weight Calculator</span>
                    <span>→</span>
                </a>
                <a class="ops-quick-row" href="<?php echo e(route('profile.edit')); ?>">
                    <span class="ops-quick-row-left"><svg class="ops-icon" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>Profile Settings</span>
                    <span>→</span>
                </a>
            </div>
        </article>

        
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
    <?php if (isset($component)) { $__componentOriginal7ad765f61fb832f074b59654fa87058f = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7ad765f61fb832f074b59654fa87058f = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard-tracking-search','data' => ['action' => route('customer.dashboard'),'trackingNumber' => $trackingNumber,'shipment' => $trackedShipment,'error' => $trackingError,'lookupUnavailable' => $trackingLookupUnavailable]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dashboard-tracking-search'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['action' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(route('customer.dashboard')),'tracking-number' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($trackingNumber),'shipment' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($trackedShipment),'error' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($trackingError),'lookup-unavailable' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($trackingLookupUnavailable)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7ad765f61fb832f074b59654fa87058f)): ?>
<?php $attributes = $__attributesOriginal7ad765f61fb832f074b59654fa87058f; ?>
<?php unset($__attributesOriginal7ad765f61fb832f074b59654fa87058f); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7ad765f61fb832f074b59654fa87058f)): ?>
<?php $component = $__componentOriginal7ad765f61fb832f074b59654fa87058f; ?>
<?php unset($__componentOriginal7ad765f61fb832f074b59654fa87058f); ?>
<?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.operations-dashboard', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\projects\expresspeek_app\expresspeek_app\resources\views/customer/dashboard.blade.php ENDPATH**/ ?>