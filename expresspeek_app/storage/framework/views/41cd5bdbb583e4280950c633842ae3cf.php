<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'shipment' => null,
    'error' => null,
    'lookupUnavailable' => false,
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'shipment' => null,
    'error' => null,
    'lookupUnavailable' => false,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php if($error): ?>
    <section class="ep-card mt-6" style="background:#fff2f4; border-color:#ffd8df; padding: 24px; margin-top: 24px; border-radius: 12px; border: 1px solid;">
        <div class="flex items-start gap-4">
            <div class="flex-none flex items-center justify-center w-12 h-12 rounded-xl <?php echo e($lookupUnavailable ? 'bg-amber-100 text-amber-600' : 'bg-red-100 text-red-600'); ?>">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M5.07 19h13.86a2 2 0 001.73-3L13.73 4a2 2 0 00-3.46 0L3.34 16a2 2 0 001.73 3z"/></svg>
            </div>
            <div>
                <h3 class="text-lg font-bold" style="color:#c8203e;"><?php echo e($lookupUnavailable ? 'Tracking service unavailable' : 'Shipment not found'); ?></h3>
                <p class="text-sm mt-1" style="color:#e05b73;"><?php echo e($error); ?></p>
            </div>
        </div>
    </section>
<?php elseif($shipment): ?>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6" id="dashboard-tracking-result" style="margin-top: 32px;">
        <div class="lg:col-span-2 neon-card rounded-2xl p-6" style="background: rgba(26, 31, 55, 0.6); border: 1px solid rgba(255, 255, 255, 0.1);">
            <div class="flex items-start justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-xl font-bold text-white">Tracking Timeline</h2>
                    <p class="text-sm text-slate-400 mt-1">Latest updates for <?php echo e($shipment->tracking_number); ?></p>
                </div>
                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold bg-gray-800 text-gray-300 border border-gray-700">
                    <?php echo e($shipment->status_label); ?>

                </span>
            </div>

            <div class="space-y-4">
                <?php $__empty_1 = true; $__currentLoopData = $shipment->trackingEvents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="flex gap-4">
                        <div class="w-3.5 h-3.5 rounded-full mt-1.5 bg-violet-500 flex-shrink-0 shadow-[0_0_10px_rgba(139,92,246,0.6)]"></div>
                        <div class="flex-1 pb-4 border-b border-white/10 last:border-b-0 last:pb-0">
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 mb-1">
                                <p class="text-sm font-semibold text-white"><?php echo e(\App\Models\Shipment::statuses()[$event->status] ?? ucwords(str_replace('_', ' ', $event->status))); ?></p>
                                <p class="text-xs text-slate-400"><?php echo e($event->occurred_at?->format('M d, Y h:i A') ?? $event->created_at?->format('M d, Y h:i A')); ?></p>
                            </div>
                            <p class="text-sm text-slate-300"><?php echo e($event->notes ?: 'No additional notes provided.'); ?></p>
                            <?php if($event->location): ?>
                                <p class="text-xs text-slate-500 mt-1"><?php echo e($event->location); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="rounded-2xl border border-dashed border-gray-700 p-8 text-center text-slate-400">
                        No tracking updates have been recorded for this shipment yet.
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="space-y-6">
            <div class="neon-card rounded-2xl p-6" style="background: rgba(26, 31, 55, 0.6); border: 1px solid rgba(255, 255, 255, 0.1);">
                <h2 class="text-lg font-bold text-white mb-4">Shipment Summary</h2>
                <dl class="space-y-3 text-sm">
                    <div class="flex justify-between gap-4 border-b border-white/5 pb-2">
                        <dt class="text-slate-400">Tracking Number</dt>
                        <dd class="font-mono font-semibold text-violet-300 text-right break-all"><?php echo e($shipment->tracking_number); ?></dd>
                    </div>
                    <div class="flex justify-between gap-4 border-b border-white/5 pb-2">
                        <dt class="text-slate-400">Receiver</dt>
                        <dd class="font-semibold text-white text-right"><?php echo e($shipment->receiver_name); ?></dd>
                    </div>
                    <div class="flex justify-between gap-4 border-b border-white/5 pb-2">
                        <dt class="text-slate-400">Destination</dt>
                        <dd class="font-semibold text-white text-right"><?php echo e($shipment->receiver_city); ?>, <?php echo e($shipment->receiver_country); ?></dd>
                    </div>
                    <div class="flex justify-between gap-4 border-b border-white/5 pb-2">
                        <dt class="text-slate-400">Weight</dt>
                        <dd class="font-semibold text-white text-right"><?php echo e($shipment->weight); ?> kg</dd>
                    </div>
                    <div class="flex justify-between gap-4 border-b border-white/5 pb-2">
                        <dt class="text-slate-400">Created</dt>
                        <dd class="font-semibold text-white text-right"><?php echo e($shipment->created_at?->format('M d, Y')); ?></dd>
                    </div>
                    <?php if($shipment->estimated_delivery): ?>
                        <div class="flex justify-between gap-4 pb-2">
                            <dt class="text-slate-400">Estimated Delivery</dt>
                            <dd class="font-semibold text-emerald-400 text-right"><?php echo e($shipment->estimated_delivery->format('M d, Y')); ?></dd>
                        </div>
                    <?php endif; ?>
                </dl>
            </div>

            <div class="neon-card rounded-2xl p-6" style="background: rgba(26, 31, 55, 0.6); border: 1px solid rgba(255, 255, 255, 0.1);">
                <h2 class="text-lg font-bold text-white mb-4">Carrier Tracking</h2>
                <?php if(!empty($shipment->carrier_tracking_number)): ?>
                    <p class="text-sm text-slate-400 mb-2"><?php echo e($shipment->carrier_name ?: 'Carrier'); ?> reference</p>
                    <a href="<?php echo e($shipment->carrier_tracking_url); ?>" target="_blank" rel="noopener"
                       class="inline-flex items-center gap-2 text-sm font-semibold text-violet-400 hover:text-violet-300 transition-colors">
                        Open carrier tracking
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 3h7m0 0v7m0-7L10 14"/>
                        </svg>
                    </a>
                    <p class="text-xs text-slate-400 mt-2 font-mono break-all bg-gray-900 rounded p-2 border border-gray-700"><?php echo e($shipment->carrier_tracking_number); ?></p>
                <?php else: ?>
                    <p class="text-sm text-slate-400 bg-gray-900 rounded p-3 border border-gray-700 text-center">Carrier tracking has not been assigned yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const results = document.getElementById('dashboard-tracking-result');
            if (results) {
                results.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    </script>
<?php endif; ?>
<?php /**PATH D:\projects\expresspeek_app\expresspeek_app\resources\views/components/dashboard-tracking-results.blade.php ENDPATH**/ ?>