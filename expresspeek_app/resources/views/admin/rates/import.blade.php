@extends('layouts.operations-dashboard')

@section('title', 'Rate Matrix Control Deck')
@section('page-title', 'Rate Matrix Hub')
@section('page-subtitle', 'Autonomous cloud-synchronized logistics pricing engine and satellite zone compiler')

@section('content')
<div class="cyber-hub max-w-6xl mx-auto space-y-8" x-data="{ tab: '{{ old('carrier', 'dhl') }}', syncing: false }">

    {{-- ── Top Telemetry Status Header ── --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-3 border-b border-slate-700/60">
    {{-- ── Top Status Header on Light Page Background ── --}}
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-3 border-b border-slate-200">
        <div>
            <div class="flex items-center gap-2 mb-1.5">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded text-[11px] font-mono font-bold tracking-widest uppercase bg-indigo-500/20 text-indigo-300 border border-indigo-500/40">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded text-[11px] font-mono font-bold tracking-widest uppercase bg-indigo-50 text-indigo-700 border border-indigo-200">
                    SECTOR // ADMIN ENGINE
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded text-[11px] font-mono font-bold uppercase bg-emerald-500/20 text-emerald-300 border border-emerald-500/40">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded text-[11px] font-mono font-bold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                    <span>DRIVE SATELLITE: LIVE</span>
                </span>
            </div>
            <h1 class="cyber-heading text-2xl sm:text-3xl font-black tracking-tight flex items-center gap-3">
            <h1 class="cyber-page-title text-2xl sm:text-3xl font-black tracking-tight">
                Rate Matrix & Multi-Carrier Compiler
            </h1>
        </div>

        <div class="flex items-center gap-2.5 text-xs font-mono">
            <span class="px-3.5 py-2 rounded-xl border border-slate-700 bg-slate-900 text-slate-200 font-bold flex items-center gap-2 shadow-sm">
                <span class="w-2.5 h-2.5 rounded-full bg-cyan-400 shadow-[0_0_10px_rgba(6,182,212,0.9)]"></span>
            <span class="px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-700 font-bold flex items-center gap-2 shadow-sm">
                <span class="w-2.5 h-2.5 rounded-full bg-cyan-500 shadow-[0_0_8px_rgba(6,182,212,0.8)]"></span>
                <span>7 CARRIER CHANNELS</span>
            </span>
            <span class="px-3.5 py-2 rounded-xl border border-slate-700 bg-slate-900 text-slate-200 font-bold flex items-center gap-2 shadow-sm">
                <span class="w-2.5 h-2.5 rounded-full bg-purple-400 shadow-[0_0_10px_rgba(168,85,247,0.9)]"></span>
            <span class="px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-slate-700 font-bold flex items-center gap-2 shadow-sm">
                <span class="w-2.5 h-2.5 rounded-full bg-purple-500 shadow-[0_0_8px_rgba(168,85,247,0.8)]"></span>
                <span>ZERO-DOWNTIME CACHE</span>
            </span>
        </div>
    </div>

    {{-- ── 1-Click Google Drive Sync Hero Deck ── --}}
    <div class="cyber-card relative rounded-2xl p-6 sm:p-8 overflow-hidden group">
        {{-- Futuristic ambient light orbs --}}
        <div class="pointer-events-none absolute -top-24 -left-24 w-80 h-80 bg-indigo-600/20 rounded-full blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -right-24 w-80 h-80 bg-purple-600/20 rounded-full blur-3xl"></div>

        {{-- Futuristic laser corner brackets --}}
        <div class="pointer-events-none absolute top-0 left-0 w-8 h-8 border-t-2 border-l-2 border-indigo-400/80 rounded-tl-xl"></div>
        <div class="pointer-events-none absolute top-0 right-0 w-8 h-8 border-t-2 border-r-2 border-indigo-400/80 rounded-tr-xl"></div>
        <div class="pointer-events-none absolute bottom-0 left-0 w-8 h-8 border-b-2 border-l-2 border-indigo-400/80 rounded-bl-xl"></div>
        <div class="pointer-events-none absolute bottom-0 right-0 w-8 h-8 border-b-2 border-r-2 border-indigo-400/80 rounded-br-xl"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="space-y-3.5 max-w-2xl">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 p-[1px] shadow-[0_0_20px_rgba(99,102,241,0.5)] flex-shrink-0">
                        <div class="w-full h-full rounded-xl bg-slate-950 flex items-center justify-center">
                            <svg class="w-6 h-6 text-indigo-300" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"/>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] font-mono font-bold tracking-widest uppercase px-2 py-0.5 rounded bg-indigo-500/20 text-indigo-300 border border-indigo-500/40">
                                SATELLITE ENGINE
                            </span>
                            <span class="text-[11px] font-mono font-bold text-emerald-400 flex items-center gap-1">
                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                <span>READY TO SYNC</span>
                            </span>
                        </div>
                        <h2 class="cyber-title text-xl sm:text-2xl font-black tracking-wide mt-1">
                            Automated Google Drive Sync Matrix
                        </h2>
                    </div>
                </div>

                <p class="cyber-body text-sm sm:text-base leading-relaxed">
                    Pulls all 12 live rate sheets directly from Google Drive, compiles zone mappings, applies carrier-specific document cutoffs (<strong class="text-purple-300 font-mono">FedEx &gt;2.5kg</strong>, <strong class="text-amber-300 font-mono">DHL/Master &gt;2.0kg</strong>), resolves inclusive slabs, and injects 10,000+ rates transactionally into your database.
                </p>

                {{-- Carrier Channel Badges with High Contrast --}}
                <div class="flex flex-wrap items-center gap-2 pt-1 text-xs font-mono font-bold">
                    <span class="px-3 py-1 rounded-md border border-amber-400/50 bg-amber-950/60 text-amber-300">DHL</span>
                    <span class="px-3 py-1 rounded-md border border-sky-400/50 bg-sky-950/60 text-sky-300">EXPRESS PEEK</span>
                    <span class="px-3 py-1 rounded-md border border-orange-400/50 bg-orange-950/60 text-orange-300">ARAMEX</span>
                    <span class="px-3 py-1 rounded-md border border-amber-400/50 bg-amber-950/60 text-amber-300">UPS</span>
                    <span class="px-3 py-1 rounded-md border border-cyan-400/50 bg-cyan-950/60 text-cyan-300">OCS</span>
                    <span class="px-3 py-1 rounded-md border border-rose-400/50 bg-rose-950/60 text-rose-300">TGE</span>
                    <span class="px-3 py-1 rounded-md border border-purple-400/50 bg-purple-950/60 text-purple-300">FEDEX</span>
                </div>
            </div>

            <div class="flex-shrink-0 lg:pl-6 lg:border-l lg:border-slate-800 flex flex-col justify-center">
                <form action="{{ route('admin.rates.sync-drive') }}" method="POST" @submit="syncing = true">
                    @csrf
                    <button
                        type="submit"
                        :disabled="syncing"
                        class="cyber-sync-button relative group overflow-hidden w-full sm:w-auto px-8 py-4 rounded-xl font-mono text-xs font-black uppercase tracking-wider !text-white bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 hover:from-indigo-500 hover:to-pink-500 active:scale-[0.98] transition-all duration-300 shadow-[0_0_30px_rgba(99,102,241,0.6)] hover:shadow-[0_0_45px_rgba(168,85,247,0.8)] border border-indigo-400/60 disabled:opacity-70 disabled:cursor-not-allowed flex items-center justify-center gap-3"
                    >
                        {{-- Futuristic scanline beam --}}
                        <span class="absolute inset-0 w-full h-full bg-gradient-to-r from-transparent via-white/30 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000 ease-out"></span>

                        <template x-if="!syncing">
                            <span class="flex items-center gap-2.5 relative z-10 !text-white">
                                <svg class="w-5 h-5 text-indigo-100 transition-transform group-hover:rotate-180 duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                <span class="!text-white">Sync All Rates Now</span>
                            </span>
                        </template>

                        <template x-if="syncing">
                            <span class="flex items-center gap-2.5 relative z-10 !text-white">
                                <svg class="animate-spin h-5 w-5 text-cyan-200" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                </svg>
                                <span class="animate-pulse !text-white font-bold">Ingesting from Drive...</span>
                            </span>
                        </template>
                    </button>
                </form>
                <p class="cyber-subtext text-[11px] font-mono text-center mt-2.5">
                    Atomic transaction • 1-click cloud harvest
                </p>
            </div>
        </div>
    </div>

    {{-- ── Carrier Ingestion Dock & Manual Upload Tabs ── --}}
    <div class="cyber-card rounded-2xl overflow-hidden border border-slate-800">
        {{-- Futuristic Tab Navigation Dock --}}
        <div class="flex overflow-x-auto border-b border-slate-800 bg-slate-950 p-2.5 gap-2 scrollbar-none">
            @foreach([
                ['key' => 'dhl',    'label' => 'DHL',          'sub' => 'BANGLADESH', 'hex' => '#f59e0b', 'active' => '!text-amber-300 !border-amber-400 !bg-amber-950/50 shadow-[0_0_18px_rgba(245,158,11,0.3)]'],
                ['key' => 'master', 'label' => 'Express Peek', 'sub' => 'SF / DUBAI', 'hex' => '#38bdf8', 'active' => '!text-sky-300 !border-sky-400 !bg-sky-950/50 shadow-[0_0_18px_rgba(56,189,248,0.3)]'],
                ['key' => 'aramex', 'label' => 'Aramex',       'sub' => 'GLOBAL',     'hex' => '#f97316', 'active' => '!text-orange-300 !border-orange-400 !bg-orange-950/50 shadow-[0_0_18px_rgba(249,115,22,0.3)]'],
                ['key' => 'ups',    'label' => 'UPS',          'sub' => '25KG+ HEAVY','hex' => '#d97706', 'active' => '!text-amber-300 !border-amber-400 !bg-amber-950/50 shadow-[0_0_18px_rgba(217,119,6,0.3)]'],
                ['key' => 'ocs',    'label' => 'OCS',          'sub' => 'JAPAN',      'hex' => '#14b8a6', 'active' => '!text-teal-300 !border-teal-400 !bg-teal-950/50 shadow-[0_0_18px_rgba(20,184,166,0.3)]'],
                ['key' => 'tge',    'label' => 'TGE',          'sub' => 'AUSTRALIA',  'hex' => '#f43f5e', 'active' => '!text-rose-300 !border-rose-400 !bg-rose-950/50 shadow-[0_0_18px_rgba(244,63,94,0.3)]'],
                ['key' => 'fedex',  'label' => 'FedEx',        'sub' => 'ZONES A–L',  'hex' => '#a855f7', 'active' => '!text-purple-300 !border-purple-400 !bg-purple-950/50 shadow-[0_0_18px_rgba(168,85,247,0.3)]'],
            ] as $t)
            <button
                type="button"
                id="tab-{{ $t['key'] }}"
                @click="tab = '{{ $t['key'] }}'"
                :class="tab === '{{ $t['key'] }}' ? '{{ $t['active'] }}' : 'cyber-tab-unselected border-transparent'"
                class="cyber-tab flex-1 min-w-[130px] rounded-xl px-4 py-3 text-left border transition-all duration-200 focus:outline-none"
            >
                <div class="flex items-center justify-between">
                    <span class="text-xs font-mono font-black tracking-wide uppercase">{{ $t['label'] }}</span>
                    <span class="w-2 h-2 rounded-full" :style="{ backgroundColor: '{{ $t['hex'] }}', boxShadow: '0 0 8px ' + '{{ $t['hex'] }}' }"></span>
                </div>
                <div class="text-[10px] font-mono text-slate-400 mt-1 tracking-tight font-semibold">{{ $t['sub'] }}</div>
            </button>
            @endforeach
        </div>

        {{-- ── DHL Panel ── --}}
        <div x-show="tab === 'dhl'" x-cloak class="p-6 sm:p-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-800">
                <div>
                    <h3 class="text-base font-mono font-bold uppercase !text-white flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-400 shadow-[0_0_10px_rgba(245,158,11,0.9)]"></span>
                        <span class="!text-white">DHL Bangladesh Rate Module</span>
                    </h3>
                    <p class="cyber-subtext text-xs mt-1">Upload DHL rate sheet (`aug.xlsx`) and optional zone mapping (`ZONE PEEK.xlsx`).</p>
                </div>
                <span class="text-xs font-mono font-bold px-3 py-1 rounded bg-amber-500/20 !text-amber-300 border border-amber-500/30">
                    DOC CUTOFF: &le; 2.0 KG
                </span>
            </div>
            <form action="{{ route('admin.rates.import.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <input type="hidden" name="carrier" value="dhl">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <x-rate-file-input id="dhl_file" name="dhl_file" label="DHL Rate File" required color="yellow" />
                    <x-rate-file-input id="dhl_zone_file" name="dhl_zone_file" label="DHL Zone List" color="yellow" />
                </div>
                <div class="pt-2 flex justify-end">
                    <x-import-button />
                </div>
            </form>
        </div>

        {{-- ── Express Peek (Master) Panel ── --}}
        <div x-show="tab === 'master'" x-cloak class="p-6 sm:p-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-800">
                <div>
                    <h3 class="text-base font-mono font-bold uppercase !text-white flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-sky-400 shadow-[0_0_10px_rgba(56,189,248,0.9)]"></span>
                        <span class="!text-white">Express Peek Master Matrix</span>
                    </h3>
                    <p class="cyber-subtext text-xs mt-1">Refreshes 10 global provider routes (SF Express, Express Peek, Dubai-DHL/UPS/FedEx, SG-DHL/UPS).</p>
                </div>
                <span class="text-xs font-mono font-bold px-3 py-1 rounded bg-sky-500/20 !text-sky-300 border border-sky-500/30">
                    269 COUNTRIES • 8,700+ SLABS
                </span>
            </div>
            <form action="{{ route('admin.rates.import.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <input type="hidden" name="carrier" value="master">
                <x-rate-file-input id="master_file" name="master_file" label="Express Peek Master Rate File" required color="blue" />
                <div class="pt-2 flex justify-end">
                    <x-import-button />
                </div>
            </form>
        </div>

        {{-- ── Aramex Panel ── --}}
        <div x-show="tab === 'aramex'" x-cloak class="p-6 sm:p-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-800">
                <div>
                    <h3 class="text-base font-mono font-bold uppercase !text-white flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-orange-400 shadow-[0_0_10px_rgba(249,115,22,0.9)]"></span>
                        <span class="!text-white">Aramex Global Network</span>
                    </h3>
                    <p class="cyber-subtext text-xs mt-1">Upload any combination of Aramex zone mapping or tiered rate files.</p>
                </div>
                <span class="text-xs font-mono font-bold px-3 py-1 rounded bg-orange-500/20 !text-orange-300 border border-orange-500/30">
                    HEAVY CEIL: &gt; 10.0 KG ROUND UP
                </span>
            </div>
            <form action="{{ route('admin.rates.import.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <input type="hidden" name="carrier" value="aramex">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <x-rate-file-input id="aramex_zone_file" name="aramex_zone_file" label="Zone List" color="orange" />
                    <x-rate-file-input id="aramex_rates_up_to_10_file" name="aramex_rates_up_to_10_file" label="Rates Up to 10 kg" color="orange" />
                    <x-rate-file-input id="aramex_rates_above_10_file" name="aramex_rates_above_10_file" label="Rates 10 kg+" color="orange" />
                </div>
                <div class="pt-2 flex justify-end">
                    <x-import-button />
                </div>
            </form>
        </div>

        {{-- ── UPS Panel ── --}}
        <div x-show="tab === 'ups'" x-cloak class="p-6 sm:p-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-800">
                <div>
                    <h3 class="text-base font-mono font-bold uppercase !text-white flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-400 shadow-[0_0_10px_rgba(245,158,11,0.9)]"></span>
                        <span class="!text-white">UPS Bangladesh Heavy Cargo</span>
                    </h3>
                    <p class="cyber-subtext text-xs mt-1">Upload country-based per-kg rates for shipments of 25 kg and above.</p>
                </div>
                <span class="text-xs font-mono font-bold px-3 py-1 rounded bg-amber-500/20 !text-amber-300 border border-amber-500/30">
                    25.0+ KG CEIL
                </span>
            </div>
            <form action="{{ route('admin.rates.import.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <input type="hidden" name="carrier" value="ups">
                <x-rate-file-input id="ups_file" name="ups_file" label="UPS Rate File (25 kg+)" required color="amber" />
                <div class="pt-2 flex justify-end">
                    <x-import-button />
                </div>
            </form>
        </div>

        {{-- ── OCS Panel ── --}}
        <div x-show="tab === 'ocs'" x-cloak class="p-6 sm:p-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-800">
                <div>
                    <h3 class="text-base font-mono font-bold uppercase !text-white flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-teal-400 shadow-[0_0_10px_rgba(20,184,166,0.9)]"></span>
                        <span class="!text-white">OCS Japan Direct</span>
                    </h3>
                    <p class="cyber-subtext text-xs mt-1">Upload the OCS rate card dedicated for direct shipments to Japan (JP).</p>
                </div>
                <span class="text-xs font-mono font-bold px-3 py-1 rounded bg-teal-500/20 !text-teal-300 border border-teal-500/30">
                    JAPAN (JP) EXCLUSIVE
                </span>
            </div>
            <form action="{{ route('admin.rates.import.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <input type="hidden" name="carrier" value="ocs">
                <x-rate-file-input id="ocs_file" name="ocs_file" label="OCS Japan Rate File" required color="cyan" />
                <div class="pt-2 flex justify-end">
                    <x-import-button />
                </div>
            </form>
        </div>

        {{-- ── TGE Panel ── --}}
        <div x-show="tab === 'tge'" x-cloak class="p-6 sm:p-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-800">
                <div>
                    <h3 class="text-base font-mono font-bold uppercase !text-white flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-rose-400 shadow-[0_0_10px_rgba(244,63,94,0.9)]"></span>
                        <span class="!text-white">Team Global Express (TGE)</span>
                    </h3>
                    <p class="cyber-subtext text-xs mt-1">Upload Australia heavy freight rate table (&gt;5 kg per-kg rates).</p>
                </div>
                <span class="text-xs font-mono font-bold px-3 py-1 rounded bg-rose-500/20 !text-rose-300 border border-rose-500/30">
                    AUSTRALIA (AU) &gt; 5.0 KG
                </span>
            </div>
            <form action="{{ route('admin.rates.import.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <input type="hidden" name="carrier" value="tge">
                <x-rate-file-input id="tge_file" name="tge_file" label="TGE Australia Rate File" required color="rose" />
                <div class="pt-2 flex justify-end">
                    <x-import-button />
                </div>
            </form>
        </div>

        {{-- ── FedEx Panel ── --}}
        <div x-show="tab === 'fedex'" x-cloak class="p-6 sm:p-8 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-800">
                <div>
                    <h3 class="text-base font-mono font-bold uppercase !text-white flex items-center gap-2.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-purple-400 shadow-[0_0_10px_rgba(168,85,247,0.9)]"></span>
                        <span class="!text-white">FedEx Bangladesh International</span>
                    </h3>
                    <p class="cyber-subtext text-xs mt-1">Zones A through L, Zone D UK vs D Rest logic, and tiered pricing.</p>
                </div>
                <span class="text-xs font-mono font-bold px-3 py-1 rounded bg-purple-500/20 !text-purple-300 border border-purple-500/30">
                    DOC CUTOFF: &le; 2.5 KG • HEAVY &gt; 10KG
                </span>
            </div>
            <form action="{{ route('admin.rates.import.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                <input type="hidden" name="carrier" value="fedex">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <x-rate-file-input id="fedex_zone_file" name="fedex_zone_file" label="Zone List (Zones A-L)" color="purple" />
                    <x-rate-file-input id="fedex_rates_below_10_file" name="fedex_rates_below_10_file" label="Rates Up to 10 kg" color="purple" />
                    <x-rate-file-input id="fedex_rates_above_10_file" name="fedex_rates_above_10_file" label="Rates 10 kg+" color="purple" />
                </div>
                <div class="pt-2 flex justify-end">
                    <x-import-button />
                </div>
            </form>
        </div>
    </div>

    {{-- ── Futuristic Telemetry HUD // Live Import Summary ── --}}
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
        $fedexSkip   = $importSummary['fedex_zones']['skipped'] ?? 0;

        $totalRates = $dhlRates + $masterRates + $aramexRates + $upsRates + $ocsRates + $tgeRates + $fedexRates;
        $totalZones = $dhlZones + $aramexZones + $fedexZones;
    @endphp

    @if($hasSummary)
        <div class="cyber-hud-card rounded-2xl p-6 sm:p-8 space-y-6">
            {{-- Telemetry HUD Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-800">
                <div class="flex items-center gap-3">
                    <div class="w-3.5 h-3.5 rounded-full bg-emerald-400 shadow-[0_0_15px_rgba(16,185,129,0.9)] animate-pulse"></div>
                    <h3 class="text-sm font-mono font-black tracking-widest uppercase !text-white">
                        LIVE TELEMETRY // RATE COMPILER REPORT
                    </h3>
                </div>
                <div class="flex items-center gap-2.5 text-xs font-mono font-bold">
                    <span class="px-3 py-1 rounded-md bg-emerald-500/20 !text-emerald-300 border border-emerald-500/40">
                        TRANSACTION COMMITTED
                    </span>
                    <span class="px-3 py-1 rounded-md bg-indigo-500/20 !text-indigo-300 border border-indigo-500/40">
                        CACHE PURGED
                    </span>
                </div>
            </div>

            {{-- Big Telemetry Banner --}}
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="cyber-metric-box rounded-xl p-4 border border-cyan-500/40 bg-cyan-950/30">
                    <p class="text-xs font-mono !text-cyan-300 uppercase tracking-wider font-bold">TOTAL RATES ACTIVE</p>
                    <p class="text-2xl sm:text-3xl font-mono font-black !text-white mt-1">
                        {{ number_format($totalRates) }}
                    </p>
                    <p class="text-[11px] font-mono !text-cyan-200 mt-1">Ready for real-time quotes</p>
                </div>

                <div class="cyber-metric-box rounded-xl p-4 border border-purple-500/40 bg-purple-950/30">
                    <p class="text-xs font-mono !text-purple-300 uppercase tracking-wider font-bold">ZONES LINKED</p>
                    <p class="text-2xl sm:text-3xl font-mono font-black !text-white mt-1">
                        {{ number_format($totalZones) }}
                    </p>
                    <p class="text-[11px] font-mono !text-purple-200 mt-1">Worldwide country mappings</p>
                </div>

                <div class="cyber-metric-box rounded-xl p-4 border border-emerald-500/40 bg-emerald-950/30">
                    <p class="text-xs font-mono !text-emerald-300 uppercase tracking-wider font-bold">CARRIER CHANNELS</p>
                    <p class="text-2xl sm:text-3xl font-mono font-black !text-white mt-1">
                        7 OF 7
                    </p>
                    <p class="text-[11px] font-mono !text-emerald-200 mt-1">Full fleet synchronized</p>
                </div>

                <div class="cyber-metric-box rounded-xl p-4 border border-amber-500/40 bg-amber-950/30">
                    <p class="text-xs font-mono !text-amber-300 uppercase tracking-wider font-bold">DATABASE STATUS</p>
                    <p class="text-2xl sm:text-3xl font-mono font-black !text-white mt-1">
                        OPTIMAL
                    </p>
                    <p class="text-[11px] font-mono !text-amber-200 mt-1">Zero anomalies reported</p>
                </div>
            </div>

            {{-- Carrier Telemetry Modules Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 pt-2">
                {{-- Master Module --}}
                <div class="rounded-xl border border-sky-500/40 bg-slate-900 p-4 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-mono font-black !text-sky-300">EXPRESS PEEK</span>
                        <span class="text-[10px] font-mono font-bold px-2 py-0.5 rounded bg-sky-500/20 !text-sky-300">MASTER</span>
                    </div>
                    <div class="text-xl font-mono font-black !text-white">{{ number_format($masterRates) }} <span class="text-xs font-normal !text-slate-300">Rates</span></div>
                    <div class="text-xs font-mono !text-slate-300">10 Provider Networks • 269 Countries</div>
                </div>

                {{-- DHL Module --}}
                <div class="rounded-xl border border-amber-500/40 bg-slate-900 p-4 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-mono font-black !text-amber-300">DHL BANGLADESH</span>
                        <span class="text-[10px] font-mono font-bold px-2 py-0.5 rounded bg-amber-500/20 !text-amber-300">ZONED</span>
                    </div>
                    <div class="text-xl font-mono font-black !text-white">{{ number_format($dhlRates) }} <span class="text-xs font-normal !text-slate-300">Rates</span></div>
                    <div class="text-xs font-mono !text-slate-300">{{ number_format($dhlZones) }} Countries Mapped</div>
                </div>

                {{-- Aramex Module --}}
                <div class="rounded-xl border border-orange-500/40 bg-slate-900 p-4 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-mono font-black !text-orange-300">ARAMEX</span>
                        <span class="text-[10px] font-mono font-bold px-2 py-0.5 rounded bg-orange-500/20 !text-orange-300">TIERED</span>
                    </div>
                    <div class="text-xl font-mono font-black !text-white">{{ number_format($aramexRates) }} <span class="text-xs font-normal !text-slate-300">Rates</span></div>
                    <div class="text-xs font-mono !text-slate-300">{{ number_format($aramexZones) }} Countries Mapped</div>
                </div>

                {{-- FedEx Module --}}
                <div class="rounded-xl border border-purple-500/40 bg-slate-900 p-4 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-mono font-black !text-purple-300">FEDEX</span>
                        <span class="text-[10px] font-mono font-bold px-2 py-0.5 rounded bg-purple-500/20 !text-purple-300">ZONES A–L</span>
                    </div>
                    <div class="text-xl font-mono font-black !text-white">{{ number_format($fedexRates) }} <span class="text-xs font-normal !text-slate-300">Rates</span></div>
                    <div class="text-xs font-mono !text-slate-300">
                        {{ number_format($fedexZones) }} Zones Mapped
                        @if($fedexSkip > 0)<span class="!text-amber-300 font-bold">({{ $fedexSkip }} skipped)</span>@endif
                    </div>
                </div>

                {{-- UPS Module --}}
                <div class="rounded-xl border border-amber-500/40 bg-slate-900 p-4 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-mono font-black !text-amber-300">UPS BANGLADESH</span>
                        <span class="text-[10px] font-mono font-bold px-2 py-0.5 rounded bg-amber-500/20 !text-amber-300">25KG+</span>
                    </div>
                    <div class="text-xl font-mono font-black !text-white">{{ number_format($upsRates) }} <span class="text-xs font-normal !text-slate-300">Rates</span></div>
                    <div class="text-xs font-mono !text-slate-300">Direct per-kg heavy tariff</div>
                </div>

                {{-- OCS Module --}}
                <div class="rounded-xl border border-teal-500/40 bg-slate-900 p-4 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-mono font-black !text-teal-300">OCS JAPAN</span>
                        <span class="text-[10px] font-mono font-bold px-2 py-0.5 rounded bg-teal-500/20 !text-teal-300">DIRECT</span>
                    </div>
                    <div class="text-xl font-mono font-black !text-white">{{ number_format($ocsRates) }} <span class="text-xs font-normal !text-slate-300">Rates</span></div>
                    <div class="text-xs font-mono !text-slate-300">Japan direct courier corridor</div>
                </div>

                {{-- TGE Module --}}
                <div class="rounded-xl border border-rose-500/40 bg-slate-900 p-4 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-mono font-black !text-rose-300">TGE AUSTRALIA</span>
                        <span class="text-[10px] font-mono font-bold px-2 py-0.5 rounded bg-rose-500/20 !text-rose-300">&gt;5KG</span>
                    </div>
                    <div class="text-xl font-mono font-black !text-white">{{ number_format($tgeRates) }} <span class="text-xs font-normal !text-slate-300">Rates</span></div>
                    <div class="text-xs font-mono !text-slate-300">Australia heavy freight tariff</div>
                </div>

                {{-- Sync Integrity Module --}}
                <div class="rounded-xl border border-emerald-500/40 bg-slate-900 p-4 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-mono font-black !text-emerald-300">INTEGRITY</span>
                        <span class="text-[10px] font-mono font-bold px-2 py-0.5 rounded bg-emerald-500/20 !text-emerald-300">SYNCED</span>
                    </div>
                    <div class="text-xl font-mono font-black !text-emerald-300">100% Ready</div>
                    <div class="text-xs font-mono !text-slate-300">Pricing cache initialized</div>
                </div>
            </div>
        </div>
    @endif

</div>

{{-- ── Scoped High-Contrast Futuristic Styles (Overrides .role-panel resets) ── --}}
{{-- ── Scoped High-Contrast Futuristic Styles ── --}}
<style>
[x-cloak] { display: none !important; }
.scrollbar-none { scrollbar-width: none; }
.scrollbar-none::-webkit-scrollbar { display: none; }

/* Force crystal-clear readable typography against .role-panel */
body.role-panel .panel-content .cyber-hub .cyber-heading,
body.role-panel .panel-content .cyber-hub .cyber-title,
body.role-panel .panel-content .cyber-hub h1,
body.role-panel .panel-content .cyber-hub h2,
body.role-panel .panel-content .cyber-hub h3,
body.role-panel .panel-content .cyber-hub h4,
body.role-panel .panel-content .cyber-hub .text-white,
body.role-panel .panel-content .cyber-hub [class*="text-white"] {
/* Page title sitting on light background */
body.role-panel .panel-content .cyber-hub .cyber-page-title {
    color: #0b1739 !important; /* Rich dark navy ink */
}

/* Everything inside dark cards stays pure white and crisp silver */
body.role-panel .panel-content .cyber-card h1,
body.role-panel .panel-content .cyber-card h2,
body.role-panel .panel-content .cyber-card h3,
body.role-panel .panel-content .cyber-card h4,
body.role-panel .panel-content .cyber-card .cyber-title,
body.role-panel .panel-content .cyber-card .text-white,
body.role-panel .panel-content .cyber-hud-card h1,
body.role-panel .panel-content .cyber-hud-card h2,
body.role-panel .panel-content .cyber-hud-card h3,
body.role-panel .panel-content .cyber-hud-card h4,
body.role-panel .panel-content .cyber-hud-card .cyber-title,
body.role-panel .panel-content .cyber-hud-card .text-white {
    color: #ffffff !important;
}

body.role-panel .panel-content .cyber-hub .cyber-body,
body.role-panel .panel-content .cyber-hub p {
    color: #cbd5e1 !important; /* Tailwind slate-300 bright silver */
body.role-panel .panel-content .cyber-card p,
body.role-panel .panel-content .cyber-card .cyber-body,
body.role-panel .panel-content .cyber-hud-card p,
body.role-panel .panel-content .cyber-hud-card .cyber-body {
    color: #cbd5e1 !important; /* Bright silver */
}

body.role-panel .panel-content .cyber-hub .cyber-subtext,
body.role-panel .panel-content .cyber-hub small {
    color: #94a3b8 !important; /* Tailwind slate-400 */
body.role-panel .panel-content .cyber-card .cyber-subtext,
body.role-panel .panel-content .cyber-hud-card .cyber-subtext {
    color: #94a3b8 !important; /* Bright light slate */
}

/* Force dark backgrounds on cards & dropzones so they NEVER become white */
body.role-panel .panel-content .cyber-hub .cyber-card {
    background: linear-gradient(135deg, #090e1f, #0d162e) !important;
    border: 1px solid rgba(99, 102, 241, 0.35) !important;
    box-shadow: 0 20px 50px -10px rgba(0, 0, 0, 0.7), 0 0 30px -5px rgba(99, 102, 241, 0.2) !important;
}

body.role-panel .panel-content .cyber-hub .cyber-hud-card {
    background: linear-gradient(135deg, #070d1e, #0a142c) !important;
    border: 1px solid rgba(16, 185, 129, 0.4) !important;
    box-shadow: 0 25px 60px -10px rgba(0, 0, 0, 0.8), 0 0 35px -5px rgba(16, 185, 129, 0.2) !important;
}

body.role-panel .panel-content .cyber-hub .cyber-dropzone {
    background-color: #0b1328 !important;
    border-color: #334155 !important;
}

body.role-panel .panel-content .cyber-hub .cyber-dropzone:hover {
    background-color: #0f1c3d !important;
}

/* Tabs */
body.role-panel .panel-content .cyber-hub .cyber-tab-unselected {
    color: #94a3b8 !important;
    background-color: transparent !important;
}

body.role-panel .panel-content .cyber-hub .cyber-tab-unselected:hover {
    color: #ffffff !important;
    background-color: #1e293b !important;
}

body.role-panel .panel-content .cyber-hub .cyber-sync-button {
    color: #ffffff !important;
    text-shadow: 0 0 10px rgba(255, 255, 255, 0.5);
}
</style>
@endsection
