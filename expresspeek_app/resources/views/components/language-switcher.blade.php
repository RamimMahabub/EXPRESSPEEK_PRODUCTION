@props([
    'variant' => 'light', // 'light', 'dark', 'compact'
])

@php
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
@endphp

<div {{ $attributes->merge(['class' => $wrapperClasses]) }} role="group" aria-label="Language switcher" data-no-translate>
    <a href="{{ url('/locale/en') }}"
       class="{{ $itemPad }} transition-all leading-none {{ !$isBn ? $activeClasses : $inactiveClasses }}"
       @if(!$isBn) aria-current="true" @endif
       title="Switch to English">
        EN
    </a>
    <a href="{{ url('/locale/bn') }}"
       class="{{ $itemPad }} transition-all leading-none {{ $isBn ? $activeClasses : $inactiveClasses }}"
       @if($isBn) aria-current="true" @endif
       title="বাংলায় পরিবর্তন করুন"
       style="font-family: 'Hind Siliguri', sans-serif;">
        বাংলা
    </a>
</div>
