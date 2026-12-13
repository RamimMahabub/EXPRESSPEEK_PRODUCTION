@extends('layouts.operations-dashboard')

@section('title', 'Rate Upload')

@section('content')
<div class="space-y-6" x-data="{ tab: '{{ old('carrier', 'dhl') }}', syncing: false }">

    {{-- Executive Header --}}
    <header class="ops-header-bar">
        <div class="ops-header-copy">
            <h1>Rate Upload</h1>
            <p>Sync all carrier rate sheets from Google Drive or upload individual Excel files manually.</p>
        </div>
        <div class="ops-header-actions">
            <form action="{{ route('admin.rates.sync-drive') }}" method="POST" @submit="syncing = true" style="margin:0;">
                @csrf
                <button type="submit" :disabled="syncing" class="ops-btn ops-btn-primary">
                    <template x-if="!syncing">
                        <span class="inline-flex items-center gap-2">
                            <svg class="ops-icon" viewBox="0 0 24 24"><path d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                            <span>Sync All Rates from Drive</span>
                        </span>
                    </template>
                    <template x-if="syncing">
                        <span class="inline-flex items-center gap-2">
                            <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"/></svg>
                            <span>Syncing from Drive...</span>
                        </span>
                    </template>
                </button>
            </form>
        </div>
    </header>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="ops-flash error">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Import Summary --}}
    @php
        $importSummary = session('import_summary');
        $hasSummary = is_array($importSummary) && !empty($importSummary);
        $dhlRates    = $importSummary['dhl']['inserted'] ?? 0;
        $dhlZones    = $importSummary['dhl_zones']['inserted'] ?? 0;
        $masterRates = $importSummary['master']['inserted'] ?? 0;
        $aramexRates = $importSummary['aramex']['inserted'] ?? 0;
        $aramexZones = $importSummary['aramex_zones']['inserted'] ?? 0;
        $upsRates    = $importSummary['ups']['inserted'] ?? 0;
        $ocsRates    = $importSummary['ocs']['inserted'] ?? 0;
        $tgeRates    = $importSummary['tge']['inserted'] ?? 0;
        $fedexRates  = $importSummary['fedex']['inserted'] ?? 0;
        $fedexZones  = $importSummary['fedex_zones']['inserted'] ?? 0;
        $totalRates  = $dhlRates + $masterRates + $aramexRates + $upsRates + $ocsRates + $tgeRates + $fedexRates;
        $totalZones  = $dhlZones + $aramexZones + $fedexZones;
    @endphp

    @if($hasSummary)
        <div class="ops-card ops-panel" style="border-left: 3px solid #059669;">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="ops-title" style="color:#065F46;">Import Completed</h2>
                    <p class="text-xs text-slate-600 mt-1">
                        Updated <strong>{{ number_format($totalRates) }}</strong> rate rows and <strong>{{ number_format($totalZones) }}</strong> zone mappings.
                    </p>
                </div>
                <div class="flex flex-wrap gap-2 text-xs text-slate-600">
                    @if($dhlRates) <span class="px-2.5 py-1 rounded bg-slate-100 font-semibold">DHL: {{ number_format($dhlRates) }}</span> @endif
                    @if($masterRates) <span class="px-2.5 py-1 rounded bg-slate-100 font-semibold">Master: {{ number_format($masterRates) }}</span> @endif
                    @if($aramexRates) <span class="px-2.5 py-1 rounded bg-slate-100 font-semibold">Aramex: {{ number_format($aramexRates) }}</span> @endif
                    @if($upsRates) <span class="px-2.5 py-1 rounded bg-slate-100 font-semibold">UPS: {{ number_format($upsRates) }}</span> @endif
                    @if($ocsRates) <span class="px-2.5 py-1 rounded bg-slate-100 font-semibold">OCS: {{ number_format($ocsRates) }}</span> @endif
                    @if($tgeRates) <span class="px-2.5 py-1 rounded bg-slate-100 font-semibold">TGE: {{ number_format($tgeRates) }}</span> @endif
                    @if($fedexRates) <span class="px-2.5 py-1 rounded bg-slate-100 font-semibold">FedEx: {{ number_format($fedexRates) }}</span> @endif
                </div>
            </div>
        </div>
    @endif

    {{-- Manual Carrier Upload Card --}}
    <div class="ops-card overflow-hidden">
        {{-- Carrier Tabs --}}
        <div class="flex overflow-x-auto border-b border-slate-200 bg-slate-50 px-4 gap-1">
            @foreach([
                ['key' => 'dhl',    'label' => 'DHL',          'sub' => 'Bangladesh'],
                ['key' => 'master', 'label' => 'Express Peek', 'sub' => 'Master / SF'],
                ['key' => 'aramex', 'label' => 'Aramex',       'sub' => 'Global'],
                ['key' => 'ups',    'label' => 'UPS',          'sub' => '25kg+ Heavy'],
                ['key' => 'ocs',    'label' => 'OCS',          'sub' => 'Japan'],
                ['key' => 'tge',    'label' => 'TGE',          'sub' => 'Australia'],
                ['key' => 'fedex',  'label' => 'FedEx',        'sub' => 'Zones A–L'],
            ] as $t)
                <button
                    type="button"
                    id="tab-{{ $t['key'] }}"
                    @click="tab = '{{ $t['key'] }}'"
                    :class="tab === '{{ $t['key'] }}' ? 'border-[#1652C5] text-[#1652C5] bg-white' : 'border-transparent text-slate-600 hover:text-[#0B1A3B]'"
                    class="px-4 py-3.5 text-left border-b-2 transition-colors whitespace-nowrap cursor-pointer focus:outline-none"
                >
                    <span class="block text-sm font-semibold">{{ $t['label'] }}</span>
                    <span class="block text-[11px] text-slate-400">{{ $t['sub'] }}</span>
                </button>
            @endforeach
        </div>

        {{-- DHL --}}
        <div x-show="tab === 'dhl'" x-cloak class="p-6 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-bold text-[#0B1A3B]">DHL Bangladesh Rates</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Upload DHL rate sheet (`aug.xlsx`) and optional zone mapping (`ZONE PEEK.xlsx`).</p>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 rounded bg-slate-100 text-slate-700 self-start">Doc cutoff: &le; 2.0 kg</span>
            </div>
            <form action="{{ route('admin.rates.import.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                <input type="hidden" name="carrier" value="dhl">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-rate-file-input id="dhl_file" name="dhl_file" label="DHL Rate File" required color="blue" />
                    <x-rate-file-input id="dhl_zone_file" name="dhl_zone_file" label="DHL Zone List" color="blue" />
                </div>
                <div class="flex justify-end"><button type="submit" class="ops-btn ops-btn-primary">Upload &amp; Import Rates</button></div>
            </form>
        </div>

        {{-- Express Peek Master --}}
        <div x-show="tab === 'master'" x-cloak class="p-6 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-bold text-[#0B1A3B]">Express Peek Master Rate File</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Updates SF Express, Express Peek, Dubai-DHL/UPS/FedEx, and SG-DHL/UPS routes.</p>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 rounded bg-slate-100 text-slate-700 self-start">269 Countries</span>
            </div>
            <form action="{{ route('admin.rates.import.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                <input type="hidden" name="carrier" value="master">
                <x-rate-file-input id="master_file" name="master_file" label="Express Peek Master Rate File" required color="blue" />
                <div class="flex justify-end"><button type="submit" class="ops-btn ops-btn-primary">Upload &amp; Import Rates</button></div>
            </form>
        </div>

        {{-- Aramex --}}
        <div x-show="tab === 'aramex'" x-cloak class="p-6 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-bold text-[#0B1A3B]">Aramex Global Rates</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Upload any combination of Aramex zone mapping and tiered rate files.</p>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 rounded bg-slate-100 text-slate-700 self-start">&gt; 10.0 kg ceil</span>
            </div>
            <form action="{{ route('admin.rates.import.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                <input type="hidden" name="carrier" value="aramex">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <x-rate-file-input id="aramex_zone_file" name="aramex_zone_file" label="Zone List" color="blue" />
                    <x-rate-file-input id="aramex_rates_up_to_10_file" name="aramex_rates_up_to_10_file" label="Rates Up to 10 kg" color="blue" />
                    <x-rate-file-input id="aramex_rates_above_10_file" name="aramex_rates_above_10_file" label="Rates 10 kg+" color="blue" />
                </div>
                <div class="flex justify-end"><button type="submit" class="ops-btn ops-btn-primary">Upload &amp; Import Rates</button></div>
            </form>
        </div>

        {{-- UPS --}}
        <div x-show="tab === 'ups'" x-cloak class="p-6 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-bold text-[#0B1A3B]">UPS Bangladesh Heavy Cargo</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Upload country-based per-kg rates for shipments of 25 kg and above.</p>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 rounded bg-slate-100 text-slate-700 self-start">25 kg+</span>
            </div>
            <form action="{{ route('admin.rates.import.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                <input type="hidden" name="carrier" value="ups">
                <x-rate-file-input id="ups_file" name="ups_file" label="UPS Rate File (25 kg+)" required color="blue" />
                <div class="flex justify-end"><button type="submit" class="ops-btn ops-btn-primary">Upload &amp; Import Rates</button></div>
            </form>
        </div>

        {{-- OCS --}}
        <div x-show="tab === 'ocs'" x-cloak class="p-6 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-bold text-[#0B1A3B]">OCS Japan Direct</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Upload the OCS rate card for direct shipments to Japan (JP).</p>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 rounded bg-slate-100 text-slate-700 self-start">Japan (JP)</span>
            </div>
            <form action="{{ route('admin.rates.import.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                <input type="hidden" name="carrier" value="ocs">
                <x-rate-file-input id="ocs_file" name="ocs_file" label="OCS Japan Rate File" required color="blue" />
                <div class="flex justify-end"><button type="submit" class="ops-btn ops-btn-primary">Upload &amp; Import Rates</button></div>
            </form>
        </div>

        {{-- TGE --}}
        <div x-show="tab === 'tge'" x-cloak class="p-6 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-bold text-[#0B1A3B]">Team Global Express (TGE)</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Upload Australia heavy freight rate table (&gt; 5 kg per-kg rates).</p>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 rounded bg-slate-100 text-slate-700 self-start">Australia (AU) &gt; 5 kg</span>
            </div>
            <form action="{{ route('admin.rates.import.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                <input type="hidden" name="carrier" value="tge">
                <x-rate-file-input id="tge_file" name="tge_file" label="TGE Australia Rate File" required color="blue" />
                <div class="flex justify-end"><button type="submit" class="ops-btn ops-btn-primary">Upload &amp; Import Rates</button></div>
            </form>
        </div>

        {{-- FedEx --}}
        <div x-show="tab === 'fedex'" x-cloak class="p-6 space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-100">
                <div>
                    <h3 class="text-base font-bold text-[#0B1A3B]">FedEx Bangladesh International</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Zones A–L, Zone D UK vs D Rest logic, and tiered pricing.</p>
                </div>
                <span class="text-xs font-semibold px-2.5 py-1 rounded bg-slate-100 text-slate-700 self-start">Doc cutoff: &le; 2.5 kg</span>
            </div>
            <form action="{{ route('admin.rates.import.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                <input type="hidden" name="carrier" value="fedex">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <x-rate-file-input id="fedex_zone_file" name="fedex_zone_file" label="Zone List (Zones A-L)" color="blue" />
                    <x-rate-file-input id="fedex_rates_below_10_file" name="fedex_rates_below_10_file" label="Rates Up to 10 kg" color="blue" />
                    <x-rate-file-input id="fedex_rates_above_10_file" name="fedex_rates_above_10_file" label="Rates 10 kg+" color="blue" />
                </div>
                <div class="flex justify-end"><button type="submit" class="ops-btn ops-btn-primary">Upload &amp; Import Rates</button></div>
            </form>
        </div>
    </div>
</div>
@endsection
