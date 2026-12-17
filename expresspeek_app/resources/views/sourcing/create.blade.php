@extends('layouts.customer')
@php $isBn = app()->getLocale() === 'bn'; @endphp

@section('seo_title', $isBn ? 'বাংলাদেশ থেকে কেনাকাটা | এক্সপ্রেসপিক' : 'Shop from Bangladesh | Personal Shopping & International Delivery | ExpressPeek')
@section('seo_description', $isBn ? 'বিদেশে বসেই বাংলাদেশের যেকোনো দোকান বা অনলাইন থেকে পছন্দের পণ্য অর্ডার করুন। আমরা কিনে প্যাক করে আপনার ঠিকানায় পৌঁছে দেব।' : 'Living in the UK, USA, Australia, or Europe? We source any product from Bangladesh — traditional clothing, dry foods, local goods — and ship it to your door worldwide.')

@section('content')

{{-- ===== MINIMAL HEADER ===== --}}
<section class="bg-[#061026] text-white border-b border-white/10">
    <div class="ep-container py-10">
        <span class="inline-block text-xs font-semibold text-[#F5B056] mb-2">{{ $isBn ? 'বাংলাদেশ থেকে কেনাকাটা' : 'Shop from Bangladesh' }}</span>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white leading-tight mb-2">
            {{ $isBn ? 'বাংলাদেশের যেকোনো পণ্য কিনে পৌঁছে দেব আপনার বিদেশের ঠিকানায়।' : 'Order Bangladeshi Products, Delivered Abroad.' }}
        </h1>
        <p class="text-slate-300 text-sm sm:text-base max-w-xl">
            {{ $isBn ? 'আপনার কী প্রয়োজন জানান। কোনো অগ্রিম পেমেন্ট ছাড়াই হোয়াটসঅ্যাপে মোট খরচ নিশ্চিত করে পণ্য কিনে পাঠিয়ে দেব।' : 'Tell us what you need. We confirm the price on WhatsApp with no upfront payment, then buy and ship it to you.' }}
        </p>
    </div>
</section>

{{-- ===== SHOPPING REQUEST WORKSPACE ===== --}}
<section class="bg-[#F5F7FA] py-10 sm:py-14">
    <div class="ep-container">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            {{-- Main Form Column --}}
            <div class="lg:col-span-8">
                <div class="ep-panel-elevated overflow-visible">

                    {{-- Form Header --}}
                    <div class="bg-white border-b border-[#DCE2EC] rounded-t-[7px] px-6 sm:px-8 py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div>
                            <h2 class="text-lg font-extrabold text-[#0B1A3B]">Shopping Request Form</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Fields marked with <span class="text-red-600 font-bold">*</span> are required. Your draft is saved automatically.</p>
                        </div>
                        <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-1 rounded self-start sm:self-auto">
                            WhatsApp Confirmation
                        </span>
                    </div>

                    {{-- Success Flash --}}
                    @if(session('success'))
                        <div class="mx-6 sm:mx-8 mt-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3.5 rounded text-sm flex items-center gap-3">
                            <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>{{ session('success') }}</span>
                        </div>
                        <script>
                            localStorage.removeItem('sourcing_form_data');
                            localStorage.removeItem('sourcing_cart');
                        </script>
                    @endif

                    <form action="{{ route('sourcing.store') }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8 space-y-10" id="sourcing-form">
                        @csrf

                        {{-- ===== SECTION 01: CONTACT & DELIVERY DESTINATION ===== --}}
                        <div>
                            <div class="flex items-center gap-3 pb-3 mb-6 border-b border-[#EAEFF6]">
                                <span class="w-6 h-6 rounded bg-[#0B1A3B] text-white text-xs font-bold flex items-center justify-center ep-tabular">01</span>
                                <div>
                                    <h3 class="text-sm font-extrabold uppercase tracking-wider text-[#0B1A3B]">Contact &amp; Delivery Destination</h3>
                                </div>
                            </div>

                            {{-- Individual / Business Contact Selection --}}
                            <div class="mb-6 bg-[#F5F7FA] border border-[#DCE2EC] rounded p-4">
                                <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                                    <input type="checkbox" name="customer_is_business" value="1" id="customer_is_business_check"
                                        class="w-4 h-4 rounded border-slate-300 text-[#1652C5] focus:ring-[#1652C5]"
                                        onchange="document.getElementById('customer_business_section').classList.toggle('hidden', !this.checked)"
                                        {{ old('customer_is_business') ? 'checked' : '' }}>
                                    <span class="text-sm font-semibold text-[#0B1A3B]">This is a Business / Commercial Contact</span>
                                </label>
                                <p class="text-xs text-slate-500 mt-1 pl-6.5">Leave unchecked for individual / personal shopping orders.</p>
                            </div>

                            {{-- Full Name & Company --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
                                <div class="sm:col-span-2" id="customer_name_col">
                                    <label for="customer_name" class="ep-label">Full Name <span class="text-red-600">*</span></label>
                                    <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name') }}" placeholder="Enter your full name" class="ep-input @error('customer_name') ep-input-error @enderror" required>
                                    @error('customer_name') <p class="ep-error-text">{{ $message }}</p> @enderror
                                </div>

                                <div id="customer_business_section" class="{{ old('customer_is_business') ? '' : 'hidden' }} sm:col-span-2">
                                    <label for="customer_company" class="ep-label">Company Name</label>
                                    <input id="customer_company" type="text" name="customer_company" value="{{ old('customer_company') }}" placeholder="Enter company or organization name" class="ep-input @error('customer_company') ep-input-error @enderror">
                                    @error('customer_company') <p class="ep-error-text">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            {{-- Destination Country --}}
                            <div class="mb-5">
                                <div
                                    x-data="{
                                        open: false, q: '', hi: -1,
                                        selectedCode: '{{ old('destination_country_code', '') }}',
                                        selectedName: '{{ old('destination_country', '') }}',
                                        init() {
                                            if (this.selectedName) this.q = this.selectedName;
                                        },
                                        get opts() {
                                            const all = window.SOURCING_COUNTRIES || [];
                                            if (!this.q) return all;
                                            const s = this.q.toLowerCase().trim();
                                            const byStart = [], byContains = [];
                                            for (const c of all) {
                                                const name = c.name.toLowerCase();
                                                const code = c.code.toLowerCase();
                                                let matchesAlias = false;
                                                if (s === 'us' || s === 'usa') {
                                                    if (code === 'us' || name === 'united states') matchesAlias = true;
                                                } else if (s === 'uk') {
                                                    if (code === 'gb' || name === 'united kingdom') matchesAlias = true;
                                                } else if (s === 'uae') {
                                                    if (code === 'ae' || name === 'united arab emirates') matchesAlias = true;
                                                }
                                                if (name.startsWith(s) || matchesAlias || code === s) { byStart.push(c); continue; }
                                                if (name.includes(s) || code.startsWith(s)) byContains.push(c);
                                            }
                                            return [...byStart, ...byContains];
                                        },
                                        pick(c) {
                                            this.selectedCode = c.code;
                                            this.selectedName = c.name;
                                            this.q = c.name;
                                            this.open = false;
                                            this.hi = -1;
                                            $dispatch('update-phone-country', c.code);
                                        },
                                        clear() { this.selectedCode = ''; this.selectedName = ''; this.q = ''; },
                                        onFocus() { this.open = true; if (this.selectedCode) this.q = ''; },
                                        onKey(e) {
                                            if (!this.open) return;
                                            if (e.key === 'ArrowDown') { e.preventDefault(); this.hi = Math.min(this.hi + 1, this.opts.length - 1); }
                                            else if (e.key === 'ArrowUp') { e.preventDefault(); this.hi = Math.max(this.hi - 1, 0); }
                                            else if (e.key === 'Enter') { e.preventDefault(); if (this.hi >= 0) this.pick(this.opts[this.hi]); }
                                            else if (e.key === 'Escape') { this.open = false; }
                                        }
                                    }"
                                    @click.away="open = false; if (!selectedCode) q = ''; else q = selectedName;"
                                    class="relative"
                                >
                                    <label for="destination_country_search" class="ep-label">Destination Country <span class="text-red-600">*</span></label>
                                    <div class="relative">
                                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                        <input
                                            type="text"
                                            x-model="q"
                                            :placeholder="selectedName || 'Search destination country...'"
                                            @focus="onFocus()"
                                            @keydown="onKey($event)"
                                            autocomplete="off"
                                            class="ep-input pl-9 pr-8 @error('destination_country') ep-input-error @enderror"
                                            id="destination_country_search"
                                            required
                                        >
                                        <button x-show="selectedCode" type="button" @click="clear()" aria-label="Clear destination country" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </div>
                                    <div x-show="open" x-cloak class="absolute top-full left-0 right-0 mt-1.5 bg-white border border-[#C5D0E0] rounded shadow-xl z-50 max-h-80 overflow-y-auto">
                                        <template x-for="(c, i) in opts" :key="c.code">
                                            <div @click="pick(c)" :class="hi === i ? 'bg-[#EFF5FF] text-[#1652C5]' : 'text-[#0B1A3B] hover:bg-[#F5F7FA]'"
                                                class="flex items-center justify-between px-3.5 py-2.5 text-sm cursor-pointer transition-colors">
                                                <span x-text="c.name" class="font-medium"></span>
                                                <span x-text="c.code" class="text-xs font-mono text-slate-400 ml-2 shrink-0"></span>
                                            </div>
                                        </template>
                                        <div x-show="opts.length === 0" class="px-3.5 py-3 text-sm text-slate-500">No matching countries found.</div>
                                    </div>

                                    <input type="hidden" name="destination_country" :value="selectedName">
                                    <input type="hidden" name="destination_country_code" :value="selectedCode">

                                    @error('destination_country') <p class="ep-error-text">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            {{-- Street Address Lines --}}
                            <div class="space-y-3 mb-5">
                                <div>
                                    <label for="destination_address" class="ep-label">Delivery Address <span class="text-red-600">*</span></label>
                                    <input type="text" id="destination_address" name="destination_address" value="{{ old('destination_address') }}" placeholder="Street address, building, house number" class="ep-input @error('destination_address') ep-input-error @enderror" required>
                                    @error('destination_address') <p class="ep-error-text">{{ $message }}</p> @enderror
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <input type="text" name="destination_address2" value="{{ old('destination_address2') }}" placeholder="Apartment, suite, floor (optional)" aria-label="Address line 2" class="ep-input">
                                    <input type="text" name="destination_address3" value="{{ old('destination_address3') }}" placeholder="Landmark or district (optional)" aria-label="Address line 3" class="ep-input">
                                </div>
                            </div>

                            {{-- Postal Code, City, State --}}
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-5">
                                <div>
                                    <label for="destination_postal_code" class="ep-label">Postal Code</label>
                                    <input type="text" id="destination_postal_code" name="destination_postal_code" value="{{ old('destination_postal_code') }}" placeholder="ZIP / Postcode" class="ep-input @error('destination_postal_code') ep-input-error @enderror">
                                    @error('destination_postal_code') <p class="ep-error-text">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="destination_city" class="ep-label">City <span class="text-red-600">*</span></label>
                                    <input type="text" id="destination_city" name="destination_city" value="{{ old('destination_city') }}" placeholder="City" class="ep-input @error('destination_city') ep-input-error @enderror" required>
                                    @error('destination_city') <p class="ep-error-text">{{ $message }}</p> @enderror
                                </div>
                                <div>
                                    <label for="destination_state" class="ep-label">State / Province</label>
                                    <input type="text" id="destination_state" name="destination_state" value="{{ old('destination_state') }}" placeholder="State or county" class="ep-input @error('destination_state') ep-input-error @enderror">
                                    @error('destination_state') <p class="ep-error-text">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            {{-- Email --}}
                            <div class="mb-5">
                                <label for="customer_email" class="ep-label">Email Address</label>
                                <input id="customer_email" type="email" name="customer_email" value="{{ old('customer_email') }}" placeholder="name@example.com" class="ep-input @error('customer_email') ep-input-error @enderror">
                                @error('customer_email') <p class="ep-error-text">{{ $message }}</p> @enderror
                            </div>

                            {{-- Phone Type & WhatsApp Number --}}
                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                                <div class="sm:col-span-4">
                                    <label for="customer_phone_type" class="ep-label">Phone Type</label>
                                    <select id="customer_phone_type" name="customer_phone_type" class="ep-select">
                                        <option @selected(old('customer_phone_type') === 'Office')>Office</option>
                                        <option @selected(old('customer_phone_type', 'Mobile') === 'Mobile')>Mobile</option>
                                        <option @selected(old('customer_phone_type') === 'Home')>Home</option>
                                        <option @selected(old('customer_phone_type') === 'Fax')>Fax</option>
                                    </select>
                                </div>
                                <div class="sm:col-span-8">
                                    <label for="whatsapp_number" class="ep-label">WhatsApp Number <span class="text-red-600">*</span></label>
                                    <div
                                        x-data="{
                                            openPhone: false, qPhone: '', hiPhone: -1,
                                            selectedCode: '{{ old('whatsapp_country_code', '+880') }}',
                                            get allCodes() {
                                                return [
                                                    {iso:'BD', c:'+880',n:'Bangladesh',f:'BD'}, {iso:'US', c:'+1',n:'United States/Canada',f:'US'},
                                                    {iso:'GB', c:'+44',n:'United Kingdom',f:'GB'}, {iso:'AU', c:'+61',n:'Australia',f:'AU'},
                                                    {iso:'DE', c:'+49',n:'Germany',f:'DE'}, {iso:'FR', c:'+33',n:'France',f:'FR'},
                                                    {iso:'IT', c:'+39',n:'Italy',f:'IT'}, {iso:'ES', c:'+34',n:'Spain',f:'ES'},
                                                    {iso:'NL', c:'+31',n:'Netherlands',f:'NL'}, {iso:'SE', c:'+46',n:'Sweden',f:'SE'},
                                                    {iso:'NO', c:'+47',n:'Norway',f:'NO'}, {iso:'DK', c:'+45',n:'Denmark',f:'DK'},
                                                    {iso:'CH', c:'+41',n:'Switzerland',f:'CH'}, {iso:'AE', c:'+971',n:'UAE',f:'AE'},
                                                    {iso:'QA', c:'+974',n:'Qatar',f:'QA'}, {iso:'SA', c:'+966',n:'Saudi Arabia',f:'SA'},
                                                    {iso:'SG', c:'+65',n:'Singapore',f:'SG'}, {iso:'MY', c:'+60',n:'Malaysia',f:'MY'},
                                                    {iso:'JP', c:'+81',n:'Japan',f:'JP'}, {iso:'KR', c:'+82',n:'South Korea',f:'KR'},
                                                    {iso:'IN', c:'+91',n:'India',f:'IN'}, {iso:'PK', c:'+92',n:'Pakistan',f:'PK'},
                                                    {iso:'LK', c:'+94',n:'Sri Lanka',f:'LK'}, {iso:'NZ', c:'+64',n:'New Zealand',f:'NZ'},
                                                    {iso:'ZA', c:'+27',n:'South Africa',f:'ZA'}, {iso:'BR', c:'+55',n:'Brazil',f:'BR'},
                                                    {iso:'MX', c:'+52',n:'Mexico',f:'MX'}, {iso:'AR', c:'+54',n:'Argentina',f:'AR'},
                                                    {iso:'CL', c:'+56',n:'Chile',f:'CL'}, {iso:'CO', c:'+57',n:'Colombia',f:'CO'},
                                                    {iso:'PE', c:'+51',n:'Peru',f:'PE'}, {iso:'VE', c:'+58',n:'Venezuela',f:'VE'},
                                                    {iso:'PT', c:'+351',n:'Portugal',f:'PT'}, {iso:'BE', c:'+32',n:'Belgium',f:'BE'},
                                                    {iso:'AT', c:'+43',n:'Austria',f:'AT'}, {iso:'IE', c:'+353',n:'Ireland',f:'IE'},
                                                    {iso:'FI', c:'+358',n:'Finland',f:'FI'}, {iso:'PL', c:'+48',n:'Poland',f:'PL'},
                                                    {iso:'CZ', c:'+420',n:'Czech Republic',f:'CZ'}, {iso:'HU', c:'+36',n:'Hungary',f:'HU'},
                                                    {iso:'RO', c:'+40',n:'Romania',f:'RO'}, {iso:'BG', c:'+359',n:'Bulgaria',f:'BG'},
                                                    {iso:'GR', c:'+30',n:'Greece',f:'GR'}, {iso:'TR', c:'+90',n:'Turkey',f:'TR'},
                                                    {iso:'EG', c:'+20',n:'Egypt',f:'EG'}, {iso:'MA', c:'+212',n:'Morocco',f:'MA'},
                                                    {iso:'NG', c:'+234',n:'Nigeria',f:'NG'}, {iso:'KE', c:'+254',n:'Kenya',f:'KE'},
                                                    {iso:'GH', c:'+233',n:'Ghana',f:'GH'}, {iso:'TZ', c:'+255',n:'Tanzania',f:'TZ'},
                                                    {iso:'UG', c:'+256',n:'Uganda',f:'UG'}, {iso:'CN', c:'+86',n:'China',f:'CN'},
                                                    {iso:'HK', c:'+852',n:'Hong Kong',f:'HK'}, {iso:'TW', c:'+886',n:'Taiwan',f:'TW'},
                                                    {iso:'TH', c:'+66',n:'Thailand',f:'TH'}, {iso:'VN', c:'+84',n:'Vietnam',f:'VN'},
                                                    {iso:'ID', c:'+62',n:'Indonesia',f:'ID'}, {iso:'PH', c:'+63',n:'Philippines',f:'PH'},
                                                    {iso:'MM', c:'+95',n:'Myanmar',f:'MM'}, {iso:'KH', c:'+855',n:'Cambodia',f:'KH'},
                                                    {iso:'IL', c:'+972',n:'Israel',f:'IL'}, {iso:'JO', c:'+962',n:'Jordan',f:'JO'},
                                                    {iso:'LB', c:'+961',n:'Lebanon',f:'LB'}, {iso:'KW', c:'+965',n:'Kuwait',f:'KW'},
                                                    {iso:'OM', c:'+968',n:'Oman',f:'OM'}, {iso:'BH', c:'+973',n:'Bahrain',f:'BH'},
                                                    {iso:'RU', c:'+7',n:'Russia/Kazakhstan',f:'RU'}, {iso:'CA', c:'+1',n:'Canada',f:'CA'}
                                                ];
                                            },
                                            get opts() {
                                                if (!this.qPhone) return this.allCodes;
                                                const s = this.qPhone.toLowerCase();
                                                return this.allCodes.filter(c => c.n.toLowerCase().includes(s) || c.c.includes(s) || c.iso.toLowerCase().includes(s));
                                            },
                                            pick(c) { this.selectedCode = c.c; this.qPhone = ''; this.openPhone = false; this.hiPhone = -1; },
                                            getSelected() { return this.allCodes.find(c => c.c === this.selectedCode) || this.allCodes[0]; }
                                        }"
                                        @click.away="openPhone = false; qPhone = '';"
                                        @update-phone-country.window="
                                            let match = allCodes.find(x => x.iso === $event.detail);
                                            if (match) selectedCode = match.c;
                                        "
                                        class="relative flex border border-[#C5D0E0] rounded bg-white focus-within:border-[#1652C5] focus-within:ring-3 focus-within:ring-[#1652C5]/15 transition-all @error('whatsapp_number') border-red-600 @enderror"
                                    >
                                        <div class="relative shrink-0 border-r border-[#DCE2EC] bg-[#F5F7FA]">
                                            <button type="button" @click="openPhone = !openPhone" class="h-full px-3 flex items-center gap-1.5 text-sm font-semibold text-[#0B1A3B] hover:text-[#1652C5] cursor-pointer">
                                                <span x-text="getSelected().f" class="text-[11px] font-mono text-slate-500"></span>
                                                <span x-text="getSelected().c" class="ep-tabular"></span>
                                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                            </button>

                                            <div x-show="openPhone" x-cloak class="absolute top-full left-0 mt-1.5 w-64 bg-white border border-[#C5D0E0] rounded shadow-xl z-40 overflow-hidden flex flex-col max-h-72">
                                                <div class="p-2 border-b border-[#EAEFF6] bg-white sticky top-0 z-10">
                                                    <input type="text" x-model="qPhone" placeholder="Search country or dial code..." class="ep-input py-1.5 text-xs" @click.stop>
                                                </div>
                                                <div class="overflow-y-auto flex-1 p-1">
                                                    <template x-for="(c, i) in opts" :key="c.c + c.n">
                                                        <button type="button" @click="pick(c)" :class="c.c === selectedCode ? 'bg-[#EFF5FF] text-[#1652C5]' : 'text-[#0B1A3B] hover:bg-[#F5F7FA]'" class="w-full text-left flex items-center gap-2.5 px-2.5 py-2 rounded text-xs transition-colors cursor-pointer">
                                                            <span x-text="c.f" class="font-mono text-[10px] text-slate-400 w-5"></span>
                                                            <span x-text="c.n" class="truncate flex-1 font-medium"></span>
                                                            <span x-text="c.c" class="font-mono text-slate-500"></span>
                                                        </button>
                                                    </template>
                                                    <div x-show="opts.length === 0" class="px-3 py-3 text-xs text-slate-500 text-center">No countries found</div>
                                                </div>
                                            </div>
                                        </div>

                                        <input type="hidden" name="whatsapp_country_code" :value="selectedCode">

                                        <input
                                            type="tel"
                                            id="whatsapp_number"
                                            name="whatsapp_number"
                                            value="{{ old('whatsapp_number') }}"
                                            placeholder="Phone number without leading 0"
                                            class="w-full bg-transparent border-none px-3.5 py-2.5 text-sm text-[#0B1A3B] focus:ring-0 outline-none placeholder:text-slate-400 ep-tabular"
                                            required
                                        >
                                    </div>
                                    @error('whatsapp_number') <p class="ep-error-text">{{ $message }}</p> @enderror
                                    <p class="text-xs text-slate-500 mt-1.5">Our sourcing team will send your quote and product photos to this WhatsApp number.</p>
                                </div>
                            </div>
                        </div>

                        {{-- ===== SECTION 02: PRODUCT CART ===== --}}
                        <div class="pt-2 border-t border-[#DCE2EC]">
                            @php
                                $oldProducts = old('products', [['description' => '', 'quantity' => 1, 'link' => '']]);
                                if (!is_array($oldProducts)) { $oldProducts = [['description' => '', 'quantity' => 1, 'link' => '']]; }
                                $mappedProducts = array_map(function($p) {
                                    return [
                                        'id' => uniqid(),
                                        'desc' => $p['description'] ?? '',
                                        'quantity' => max((int) ($p['quantity'] ?? 1), 1),
                                        'link' => $p['link'] ?? '',
                                        'imagePreview' => null
                                    ];
                                }, $oldProducts);
                            @endphp
                            <div x-data='{
                                products: @json($mappedProducts),
                                editingId: null,
                                guidedProductId: null,
                                init() {
                                    const hasOld = {{ count(old('products', [])) > 0 ? 'true' : 'false' }};
                                    if (!hasOld) {
                                        const saved = localStorage.getItem("sourcing_cart");
                                        if (saved) {
                                            try {
                                                const parsed = JSON.parse(saved);
                                                if (Array.isArray(parsed) && parsed.length > 0) {
                                                    this.products = parsed.map(p => ({ ...p, quantity: Math.max(parseInt(p.quantity || 1, 10) || 1, 1) }));
                                                }
                                            } catch (e) {}
                                        }
                                    }

                                    if (this.products.length > 0 && !this.products[0].desc && !hasOld) {
                                        this.editingId = this.products[0].id;
                                    }

                                    const form = document.getElementById("sourcing-form");
                                    if (form) {
                                        form.addEventListener("submit", (e) => {
                                            const missingIdx = this.products.findIndex(p => !String(p.desc || "").trim());
                                            if (missingIdx !== -1) {
                                                e.preventDefault();
                                                e.stopImmediatePropagation();
                                                this.guideToDescription(missingIdx);
                                            }
                                        }, true);
                                    }

                                    this.$watch("products", value => {
                                        try {
                                            const toSave = value.map(p => ({
                                                id: p.id,
                                                desc: p.desc,
                                                quantity: Math.max(parseInt(p.quantity || 1, 10) || 1, 1),
                                                link: p.link,
                                                imagePreview: null
                                            }));
                                            localStorage.setItem("sourcing_cart", JSON.stringify(toSave));
                                        } catch(e) {}
                                    }, { deep: true });
                                },
                                guideToDescription(idx) {
                                    const item = this.products[idx];
                                    if (!item) return;
                                    this.editingId = item.id;
                                    this.guidedProductId = item.id;
                                    this.$nextTick(() => {
                                        const el = document.getElementById("product_desc_" + idx);
                                        if (el) {
                                            el.scrollIntoView({ behavior: "smooth", block: "center" });
                                            setTimeout(() => el.focus(), 200);
                                        }
                                    });
                                },
                                addProduct() {
                                    const id = Date.now().toString();
                                    this.products.push({ id, desc: "", quantity: 1, link: "", imagePreview: null });
                                    this.editingId = id;
                                    this.guidedProductId = null;
                                },
                                editProduct(id) {
                                    this.editingId = id;
                                },
                                removeProduct(id) {
                                    if (this.products.length > 1) {
                                        this.products = this.products.filter(p => p.id !== id);
                                    }
                                },
                                copyProduct(product) {
                                    const id = Date.now().toString();
                                    this.products.push({ id, desc: product.desc, quantity: Math.max(parseInt(product.quantity || 1, 10) || 1, 1), link: product.link, imagePreview: null });
                                },
                                closeProduct(idx) {
                                    const item = this.products[idx];
                                    if (item && !String(item.desc || "").trim()) {
                                        this.guideToDescription(idx);
                                        return;
                                    }
                                    this.guidedProductId = null;
                                    this.editingId = null;
                                },
                                previewImg(e, idx) {
                                    const file = e.target.files[0];
                                    if (file) {
                                        const reader = new FileReader();
                                        reader.onload = (evt) => {
                                            const ph = document.getElementById("upload-placeholder-"+idx);
                                            const pv = document.getElementById("upload-preview-"+idx);
                                            if (ph) ph.classList.add("hidden");
                                            if (pv) pv.classList.remove("hidden");
                                            const img = document.getElementById("preview-img-"+idx);
                                            const nm = document.getElementById("preview-name-"+idx);
                                            if (img) img.src = evt.target.result;
                                            if (nm) nm.textContent = file.name;
                                            this.products[idx].imagePreview = evt.target.result;
                                        };
                                        reader.readAsDataURL(file);
                                    }
                                },
                                clearImg(idx) {
                                    const inp = document.getElementById("product_image_"+idx);
                                    if (inp) inp.value = "";
                                    const ph = document.getElementById("upload-placeholder-"+idx);
                                    const pv = document.getElementById("upload-preview-"+idx);
                                    if (ph) ph.classList.remove("hidden");
                                    if (pv) pv.classList.add("hidden");
                                    this.products[idx].imagePreview = null;
                                }
                            }'>
                                <div class="flex items-center justify-between pb-3 mb-6 border-b border-[#EAEFF6]">
                                    <div class="flex items-center gap-3">
                                        <span class="w-6 h-6 rounded bg-[#0B1A3B] text-white text-xs font-bold flex items-center justify-center ep-tabular">02</span>
                                        <h3 class="text-sm font-extrabold uppercase tracking-wider text-[#0B1A3B]">Requested Products</h3>
                                    </div>
                                    <span class="text-xs font-semibold text-slate-500 ep-tabular" x-text="products.length + (products.length === 1 ? ' item in cart' : ' items in cart')"></span>
                                </div>

                                @if($errors->has('products.*') || $errors->has('products'))
                                    <div class="mb-5 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded text-sm">
                                        <ul class="list-disc list-inside space-y-1">
                                            @foreach($errors->get('products.*') as $messages)
                                                @foreach($messages as $message)
                                                    <li>{{ $message }}</li>
                                                @endforeach
                                            @endforeach
                                            @foreach($errors->get('products') as $message)
                                                <li>{{ $message }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <div class="space-y-4">
                                    <template x-for="(product, index) in products" :key="product.id">
                                        <div class="bg-white border border-[#DCE2EC] rounded-md overflow-hidden">

                                            {{-- SUMMARY VIEW (Collapsed Cart Row) --}}
                                            <div x-show="editingId !== product.id" class="p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                                <div class="flex items-start sm:items-center gap-3.5 min-w-0 flex-1">
                                                    <span class="text-xs font-bold text-slate-400 ep-tabular pt-1 sm:pt-0" x-text="'#' + (index + 1)"></span>

                                                    <div class="w-14 h-14 shrink-0 bg-[#F5F7FA] rounded border border-[#DCE2EC] flex items-center justify-center overflow-hidden">
                                                        <template x-if="product.imagePreview">
                                                            <img :src="product.imagePreview" alt="Uploaded product reference" class="w-full h-full object-cover">
                                                        </template>
                                                        <template x-if="!product.imagePreview">
                                                            <svg class="w-5 h-5 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                        </template>
                                                    </div>

                                                    <div class="min-w-0 flex-1">
                                                        <div class="flex flex-wrap items-center gap-2">
                                                            <p class="text-sm font-bold text-[#0B1A3B] line-clamp-2" x-text="product.desc || 'Untitled product item'"></p>
                                                            <span class="inline-flex items-center px-2 py-0.5 rounded bg-[#EFF5FF] text-[#1652C5] text-[11px] font-bold ep-tabular shrink-0" x-text="'Qty: ' + (product.quantity || 1)"></span>
                                                        </div>
                                                        <template x-if="product.link">
                                                            <a :href="product.link" target="_blank" rel="noopener noreferrer" class="text-xs text-[#1652C5] hover:underline truncate mt-1 inline-flex items-center gap-1 max-w-full">
                                                                <span x-text="product.link" class="truncate"></span>
                                                            </a>
                                                        </template>
                                                    </div>
                                                </div>

                                                <div class="flex items-center gap-2 shrink-0 border-t sm:border-t-0 border-[#EAEFF6] pt-3 sm:pt-0 justify-end">
                                                    <button type="button" @click="editProduct(product.id)" class="px-3 py-1.5 text-xs font-semibold text-[#0B1A3B] bg-[#F5F7FA] hover:bg-[#EAEFF6] border border-[#DCE2EC] rounded cursor-pointer">Edit</button>
                                                    <button type="button" @click="copyProduct(product)" class="px-3 py-1.5 text-xs font-semibold text-[#1652C5] bg-[#EFF5FF] hover:bg-blue-100 border border-[#BFD6FF] rounded cursor-pointer">Copy</button>
                                                    <button type="button" x-show="products.length > 1" @click="removeProduct(product.id)" class="px-3 py-1.5 text-xs font-semibold text-red-700 bg-red-50 hover:bg-red-100 border border-red-200 rounded cursor-pointer">Remove</button>
                                                </div>
                                            </div>

                                            {{-- EDIT VIEW (Expanded Item Form) --}}
                                            <div x-show="editingId === product.id" class="p-5 bg-[#F5F7FA]">
                                                <div class="flex items-center justify-between mb-4">
                                                    <span class="text-xs font-bold uppercase tracking-wider text-[#0B1A3B]">Item <span x-text="index + 1"></span> Details</span>
                                                    <button type="button" x-show="products.length > 1" @click="removeProduct(product.id)" class="text-xs font-semibold text-red-700 hover:underline cursor-pointer">
                                                        Remove item
                                                    </button>
                                                </div>

                                                <div class="mb-4">
                                                    <label class="ep-label" :for="'product_desc_'+index">{{ $isBn ? 'পণ্যের বিবরণ' : 'Product Description' }} <span class="text-red-600">*</span></label>
                                                    <textarea
                                                        :id="'product_desc_'+index"
                                                        :name="'products['+index+'][description]'"
                                                        x-model="product.desc"
                                                        @input="if (String(product.desc || '').trim()) guidedProductId = null"
                                                        rows="3"
                                                        placeholder="{{ $isBn ? 'পণ্যের নাম, ব্র্যান্ড, সাইজ, রঙ বা দোকানের নাম লিখুন (যেমন: ২টি আড়ং কটন পাঞ্জাবি, সাইজ L, নেভি ব্লু)' : 'Include brand, size, color, or store name (e.g. Aarong cotton panjabi, size L, navy blue)' }}"
                                                        :class="guidedProductId === product.id ? 'border-[#1652C5] ring-2 ring-[#1652C5]/20 bg-white' : ''"
                                                        class="ep-textarea resize-none transition-all"
                                                    ></textarea>
                                                    <div x-show="guidedProductId === product.id" x-cloak class="mt-2 flex items-start gap-2 rounded-lg border border-[#BFD6FF] bg-[#EFF5FF] px-3.5 py-2.5 text-xs text-[#0B1A3B]">
                                                        <svg class="w-4 h-4 text-[#1652C5] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                                        <span>{{ $isBn ? 'এগিয়ে যাওয়ার আগে আপনি কোন পণ্যটি কিনতে চান তা সংক্ষেপে লিখুন (যেমন: নাম, ব্র্যান্ড, সাইজ বা রঙ), যাতে আমাদের টিম সঠিক পণ্যটি খুঁজে বের করতে পারে।' : 'Please add a short description of the product (name, brand, size, or color) before continuing so our team can find the exact item for you.' }}</span>
                                                    </div>
                                                </div>

                                                <div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
                                                    <div class="sm:col-span-3">
                                                        <label class="ep-label" :for="'product_qty_'+index">{{ $isBn ? 'পরিমাণ' : 'Quantity' }} <span class="text-red-600">*</span></label>
                                                        <input
                                                            :id="'product_qty_'+index"
                                                            type="number"
                                                            min="1"
                                                            step="1"
                                                            :name="'products['+index+'][quantity]'"
                                                            x-model.number="product.quantity"
                                                            required
                                                            class="ep-input ep-tabular"
                                                        >
                                                    </div>

                                                    <div class="sm:col-span-5">
                                                        <label class="ep-label" :for="'product_link_'+index">Product URL <span class="text-slate-400 font-normal normal-case">(optional)</span></label>
                                                        <input
                                                            :id="'product_link_'+index"
                                                            type="text"
                                                            :name="'products['+index+'][link]'"
                                                            x-model="product.link"
                                                            placeholder="https://..."
                                                            class="ep-input"
                                                        >
                                                    </div>

                                                    <div class="sm:col-span-4">
                                                        <label class="ep-label">Reference Image <span class="text-slate-400 font-normal normal-case">(optional)</span></label>
                                                        <div
                                                            class="border border-dashed border-[#C5D0E0] rounded bg-white hover:border-[#1652C5] px-3.5 py-2.5 text-center cursor-pointer transition-colors"
                                                            @click="document.getElementById('product_image_'+index).click()"
                                                        >
                                                            <div :id="'upload-placeholder-'+index" class="py-0.5">
                                                                <p class="text-xs font-semibold text-slate-600 inline-flex items-center gap-1.5">
                                                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                                    Upload JPG, PNG, or WebP
                                                                </p>
                                                            </div>
                                                            <div :id="'upload-preview-'+index" class="hidden flex items-center justify-between gap-2.5 text-left">
                                                                <img :id="'preview-img-'+index" src="" alt="Preview" class="w-8 h-8 rounded object-cover border border-[#DCE2EC]">
                                                                <p :id="'preview-name-'+index" class="text-xs text-slate-600 truncate flex-1"></p>
                                                                <button type="button" @click.stop="clearImg(index)" class="text-xs font-semibold text-red-700 hover:underline cursor-pointer">Clear</button>
                                                            </div>
                                                        </div>
                                                        <input type="file" :id="'product_image_'+index" :name="'products['+index+'][image]'" accept="image/*" class="hidden" @change="previewImg($event, index)">
                                                    </div>
                                                </div>

                                                <div class="mt-4 pt-3 border-t border-[#DCE2EC] flex justify-end">
                                                    <button type="button" @click="closeProduct(index)" class="ep-btn ep-btn-navy py-2 px-4 text-xs">
                                                        Save Item to Cart
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>

                                <div class="mt-4">
                                    <button type="button" @click="addProduct()" class="ep-btn ep-btn-outline text-xs py-2.5 px-4">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                        Add Another Item to Cart
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- ===== SUBMIT ===== --}}
                        <div class="pt-6 border-t border-[#DCE2EC]">
                            <button type="submit" id="submit-btn" class="ep-btn ep-btn-primary w-full py-3.5 text-sm font-bold">
                                Submit Shopping Request
                            </button>
                            <p class="text-center text-xs text-slate-500 mt-3">
                                By submitting this request, you authorize Express Peek to contact you on WhatsApp with item pricing and shipping options.
                            </p>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Right Support & Assurance Column --}}
            <aside class="lg:col-span-4 space-y-5 lg:sticky lg:top-24">
                <div class="ep-panel p-6">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#C2610C] mb-2">Service Guarantee</p>
                    <h3 class="text-base font-extrabold text-[#0B1A3B] mb-4">What Happens After You Submit</h3>
                    <ul class="space-y-3.5 text-xs text-slate-600 leading-relaxed">
                        <li class="flex items-start gap-2.5">
                            <span class="font-bold text-[#0B1A3B] ep-tabular">1.</span>
                            <span>Our Dhaka sourcing specialists verify local stock and store pricing.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="font-bold text-[#0B1A3B] ep-tabular">2.</span>
                            <span>You receive a full breakdown (item price + international shipping) on WhatsApp within 24 hours.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="font-bold text-[#0B1A3B] ep-tabular">3.</span>
                            <span>Nothing is charged until you review and approve the final quote.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="font-bold text-[#0B1A3B] ep-tabular">4.</span>
                            <span>Once approved, we purchase, inspect, repack for export, and share your tracking number.</span>
                        </li>
                    </ul>
                </div>

                <div class="ep-panel p-6 bg-white">
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Need Help Before Ordering?</p>
                    <p class="text-sm text-slate-600 leading-relaxed mb-4">
                        Unsure whether an item can be shipped to your country or want to check customs rules first? Message our Dhaka desk directly.
                    </p>
                    <div class="space-y-2.5">
                        <a href="https://wa.me/8801400659902" target="_blank" rel="noopener noreferrer" class="ep-btn ep-btn-outline w-full text-xs">
                            Chat on WhatsApp (+880 1400-659902)
                        </a>
                        <a href="{{ route('quote') }}" class="block text-center text-xs font-semibold text-[#1652C5] hover:underline py-1">
                            Estimate shipping rates first &rarr;
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('sourcing-form');
    if (!form) return;

    const hasOld = {{ count(old()) > 0 ? 'true' : 'false' }};
    if (!hasOld) {
        const saved = localStorage.getItem('sourcing_form_data');
        if (saved) {
            try {
                const data = JSON.parse(saved);
                for (const key in data) {
                    const field = form.querySelector(`[name="${key}"]`);
                    if (field && field.type !== 'file' && field.type !== 'hidden') {
                        if (field.type === 'checkbox' || field.type === 'radio') {
                            field.checked = data[key];
                            field.dispatchEvent(new Event('change', { bubbles: true }));
                        } else {
                            field.value = data[key];
                            field.dispatchEvent(new Event('input', { bubbles: true }));
                        }
                    }
                }
            } catch (e) {}
        }
    }

    let draftTimeout;
    function saveForm() {
        const formData = new FormData(form);
        const data = {};
        for (let [key, value] of formData.entries()) {
            if (typeof value === 'string' && key.indexOf('[') === -1 && key !== '_token') {
                data[key] = value;
            }
        }
        localStorage.setItem('sourcing_form_data', JSON.stringify(data));

        @if(auth()->check())
        clearTimeout(draftTimeout);
        draftTimeout = setTimeout(() => {
            fetch("{{ route('customer.sourcing-requests.draft.store') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json'
                },
                body: new FormData(form)
            })
            .then(res => res.json())
            .then(res => {
                if (res.sourcing_request_id) {
                    let idInput = document.getElementById('sourcing_request_id_input');
                    if (!idInput) {
                        idInput = document.createElement('input');
                        idInput.type = 'hidden';
                        idInput.id = 'sourcing_request_id_input';
                        idInput.name = 'sourcing_request_id';
                        form.appendChild(idInput);
                    }
                    idInput.value = res.sourcing_request_id;
                }
            })
            .catch(err => console.error('Draft save error', err));
        }, 1500);
        @endif
    }

    form.addEventListener('input', saveForm);
    form.addEventListener('change', saveForm);
});

window.SOURCING_COUNTRIES = @json($countries->map(fn($c) => ['name' => $c->country_name, 'code' => $c->country_code])->values());

document.getElementById('sourcing-form').addEventListener('submit', function(e) {
    if (e.defaultPrevented) return;
    const btn = document.getElementById('submit-btn');
    btn.disabled = true;
    btn.innerHTML = `<svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Submitting Request...`;
});
</script>
@endpush

@endsection
