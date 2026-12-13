<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'action',
    'trackingNumber' => '',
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
    'action',
    'trackingNumber' => '',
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

<section id="track" class="bg-white border border-slate-200 rounded-xl p-5 sm:p-6 scroll-mt-24" aria-labelledby="dashboard-tracking-title">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <h2 id="dashboard-tracking-title" class="text-base font-bold text-[#0B1A3B]">Track a Shipment</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Enter an Express Peek or carrier tracking number for live status.</p>
        </div>
        <form method="GET" action="<?php echo e($action); ?>" class="flex flex-col sm:flex-row gap-2 w-full lg:w-auto lg:min-w-[420px]">
            <input
                name="tracking"
                value="<?php echo e($trackingNumber); ?>"
                required
                autocomplete="off"
                placeholder="Enter tracking number"
                aria-label="Tracking number"
                class="flex-1 h-10 px-3.5 rounded-lg border border-slate-300 bg-white text-sm text-[#0B1A3B] placeholder:text-slate-400 focus:outline-none focus:border-[#1652C5]"
            >
            <button type="submit" class="h-10 px-5 rounded-lg bg-[#1652C5] hover:bg-[#103F9A] text-white text-sm font-semibold transition-colors cursor-pointer shrink-0">
                Track Shipment
            </button>
        </form>
    </div>

    <?php if (isset($component)) { $__componentOriginal6ff5d16f58c02c30890b2792c2830637 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6ff5d16f58c02c30890b2792c2830637 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard-tracking-results','data' => ['shipment' => $shipment,'error' => $error,'lookupUnavailable' => $lookupUnavailable]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dashboard-tracking-results'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['shipment' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($shipment),'error' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($error),'lookup-unavailable' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($lookupUnavailable)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6ff5d16f58c02c30890b2792c2830637)): ?>
<?php $attributes = $__attributesOriginal6ff5d16f58c02c30890b2792c2830637; ?>
<?php unset($__attributesOriginal6ff5d16f58c02c30890b2792c2830637); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6ff5d16f58c02c30890b2792c2830637)): ?>
<?php $component = $__componentOriginal6ff5d16f58c02c30890b2792c2830637; ?>
<?php unset($__componentOriginal6ff5d16f58c02c30890b2792c2830637); ?>
<?php endif; ?>
</section>
<?php /**PATH D:\projects\expresspeek_app\expresspeek_app\resources\views/components/dashboard-tracking-search.blade.php ENDPATH**/ ?>