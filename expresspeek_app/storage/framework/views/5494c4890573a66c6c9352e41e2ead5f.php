<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'variant' => 'light', // 'light', 'dark', 'compact'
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
    'variant' => 'light', // 'light', 'dark', 'compact'
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $currentLocale = app()->getLocale();
    $isBn = $currentLocale === 'bn';

    $wrapperClasses = match ($variant) {
        'dark' => 'inline-flex items-center rounded bg-white/10 border border-white/15 p-0.5 text-[11px] font-semibold',
        'compact' => 'inline-flex items-center rounded bg-slate-100 border border-slate-300 p-0.5 text-[11px] font-semibold',
        default => 'inline-flex items-center rounded bg-slate-100 border border-slate-300 p-0.5 text-xs font-semibold',
    };

    $activeClasses = match ($variant) {
        'dark' => 'bg-white !text-[#0B1A3B]',
        default => 'bg-[#0B1A3B] !text-white',
    };

    $inactiveClasses = match ($variant) {
        'dark' => 'text-slate-300 hover:text-white',
        default => 'text-slate-600 hover:text-[#0B1A3B]',
    };

    $itemPad = match ($variant) {
        'dark' => 'px-2 py-0.5 rounded-[3px]',
        'compact' => 'px-2 py-1 rounded-[3px]',
        default => 'px-2.5 py-1 rounded-[3px]',
    };
?>

<div <?php echo e($attributes->merge(['class' => $wrapperClasses])); ?> role="group" aria-label="Language switcher" data-no-translate>
    <a href="<?php echo e(url('/locale/en')); ?>"
       class="<?php echo e($itemPad); ?> transition-all leading-none <?php echo e(!$isBn ? $activeClasses : $inactiveClasses); ?>"
       <?php if(!$isBn): ?> aria-current="true" <?php endif; ?>
       title="Switch to English">
        EN
    </a>
    <a href="<?php echo e(url('/locale/bn')); ?>"
       class="<?php echo e($itemPad); ?> transition-all leading-none <?php echo e($isBn ? $activeClasses : $inactiveClasses); ?>"
       <?php if($isBn): ?> aria-current="true" <?php endif; ?>
       title="বাংলায় পরিবর্তন করুন"
       style="font-family: 'Hind Siliguri', sans-serif;">
        বাংলা
    </a>
</div>
<?php /**PATH D:\projects\expresspeek_app\expresspeek_app\resources\views/components/language-switcher.blade.php ENDPATH**/ ?>