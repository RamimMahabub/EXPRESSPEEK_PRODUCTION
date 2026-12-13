@extends('layouts.customer')
@php $isBn = app()->getLocale() === 'bn'; @endphp
@section('seo_title', $isBn ? 'বাংলাদেশ থেকে ডেলিভারি খরচ জানুন | এক্সপ্রেসপিক' : 'Check Delivery Cost from Bangladesh | ExpressPeek')
@section('seo_description', $isBn ? 'বাংলাদেশ থেকে ২২০+ দেশে পার্সেল ও ডকুমেন্ট পাঠানোর লাইভ কুরিয়ার খরচ তুলনা করুন।' : 'Compare instant shipping rates from Bangladesh to 220+ countries. Get transparent delivery costs from multiple carriers — no sign-up required. Ship documents, parcels, and cargo.')

@section('content')

{{-- ===== MINIMAL PAGE HEADER ===== --}}
<section class="bg-[#061026] text-white border-b border-white/10">
    <div class="ep-container py-10">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white leading-tight mb-2">
            {{ $isBn ? 'ডেলিভারি খরচ জানুন' : 'Check Delivery Cost' }}
        </h1>
        <p class="text-slate-300 text-sm sm:text-base max-w-xl">
            {{ $isBn ? 'বাংলাদেশ থেকে ২২০টিরও বেশি দেশে পার্সেল ও ডকুমেন্ট পাঠানোর লাইভ কুরিয়ার খরচ তুলনা করুন।' : 'Compare live international shipping rates from Bangladesh to 220+ countries.' }}
        </p>
    </div>
</section>

{{-- ===== CALCULATOR & COMPARISON WORKSPACE ===== --}}
<section class="bg-[#F5F7FA] py-10 sm:py-12 border-b border-[#DCE2EC]">
    <div class="ep-container">
        <div x-data="quoteEnginePage()" class="ep-panel-elevated overflow-visible">

            {{-- Calculator Toolbar --}}
            <div class="bg-white border-b border-[#DCE2EC] rounded-t-[7px] px-6 sm:px-8 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span class="w-2 h-2 rounded-full bg-emerald-500" aria-hidden="true"></span>
                    <h2 class="text-sm font-bold uppercase tracking-wider text-[#0B1A3B]">{{ $isBn ? 'পার্সেলের তথ্য' : 'Shipment Parameters' }}</h2>
                </div>
                <div class="flex items-center gap-4 text-xs text-slate-500">
                    <span>{{ $isBn ? 'প্রেরণ স্থান:' : 'Origin:' }} <strong class="text-[#0B1A3B]">{{ $isBn ? 'বাংলাদেশ (BD)' : 'Bangladesh (BD)' }}</strong></span>
                    <span class="text-slate-300" aria-hidden="true">|</span>
                    <a href="{{ route('volumetric-weight-calculator') }}" class="font-semibold text-[#1652C5] hover:text-[#0B1A3B] transition-colors">
                        {{ $isBn ? 'ভলিউমেট্রিক ওজন হিসাব করুন →' : 'Calculate Volumetric Weight →' }}
                    </a>
                </div>
            </div>

            <div class="p-6 sm:p-8">
                {{-- Package Entry Rows --}}
                <div class="space-y-4 mb-6">
                    <template x-for="(product, index) in form.products" :key="product.id">
                        <div class="bg-[#F5F7FA] border border-[#DCE2EC] rounded-md p-5">
                            <div class="flex items-center justify-between mb-4">
                                <span class="text-xs font-bold uppercase tracking-wider text-[#0B1A3B]" x-text="({{ $isBn ? "'প্যাকেজ '" : "'Package '" }}) + (index + 1)"></span>
                                <button
                                    type="button"
                                    @click="removeProduct(index)"
                                    x-show="form.products.length > 1"
                                    class="text-xs font-semibold text-red-700 hover:text-red-800 hover:underline cursor-pointer"
                                >
                                    {{ $isBn ? 'প্যাকেজ সরান' : 'Remove package' }}
                                </button>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                                {{-- Destination Country --}}
                                <div class="md:col-span-5">
                                    <label class="ep-label" :for="'quote-country-' + index">{{ $isBn ? 'গন্তব্য দেশ' : 'Destination Country' }}</label>
                                    <div x-data="{
                                        open:false, q:'', hi:-1,
                                        init(){ if(product.country) this.q = this.label; },
                                        get opts(){ const all=window.SITE_COUNTRIES||[]; if(!this.q) return all.slice(0,60); const s=this.q.toLowerCase().trim(); const byCode=[],byStart=[],byContains=[]; for(const c of all){ const code=c.code.toLowerCase(),name=c.name.toLowerCase(); let alias=false; if(s==='us'||s==='usa'){alias=(code==='us'||name==='united states');}else if(s==='uk'){alias=(code==='gb'||name==='united kingdom');}else if(s==='uae'){alias=(code==='ae'||name==='united arab emirates');} if(code===s||alias){byCode.push(c);continue;} if(name.startsWith(s)){byStart.push(c);continue;} if(name.includes(s)||code.startsWith(s)){byContains.push(c);} } return [...byCode,...byStart,...byContains].slice(0,15); },
                                        get label(){ return (window.SITE_COUNTRIES||[]).find(c=>c.code===product.country)?.name||''; },
                                        pick(c){ product.country=c.code; this.q=c.name; this.open=false; this.hi=-1; },
                                        clear(){ product.country=''; this.q=''; },
                                        onFocus(){ this.open=true; if(product.country){this.q='';} },
                                        onKey(e){ if(!this.open)return; if(e.key==='ArrowDown'){e.preventDefault();this.hi=Math.min(this.hi+1,this.opts.length-1);} else if(e.key==='ArrowUp'){e.preventDefault();this.hi=Math.max(this.hi-1,0);} else if(e.key==='Enter'){e.preventDefault();if(this.hi>=0)this.pick(this.opts[this.hi]);} else if(e.key==='Escape'){this.open=false;} }
                                    }" class="relative" @click.away="open=false; q=label">
                                        <div class="relative">
                                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                            <input :id="'quote-country-' + index" type="text" x-model="q" :placeholder="label || {{ $isBn ? "'দেশ খুঁজুন (যেমন: UK, USA, UAE)...'" : "'Search country (e.g. UK, USA, UAE)...'" }}" @focus="onFocus()" @keydown="onKey($event)" autocomplete="off" class="ep-input pl-9 pr-8">
                                            <button x-show="product.country" type="button" @click="clear()" aria-label="{{ $isBn ? 'নির্বাচিত দেশ মুছুন' : 'Clear selected country' }}" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 cursor-pointer">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                        </div>
                                        <div x-show="open" x-cloak class="absolute top-full left-0 right-0 mt-1.5 bg-white border border-[#C5D0E0] rounded shadow-xl z-50 max-h-80 overflow-y-auto">
                                            <template x-for="(c,i) in opts" :key="c.code">
                                                <div @click="pick(c)" :class="hi===i ? 'bg-[#EFF5FF] text-[#1652C5]' : 'text-[#0B1A3B] hover:bg-[#F5F7FA]'" class="flex items-center justify-between px-3.5 py-2.5 text-sm cursor-pointer transition-colors">
                                                    <span x-text="c.name" class="font-medium"></span>
                                                    <span x-text="c.code" class="text-xs font-mono text-slate-400 ml-2 shrink-0"></span>
                                                </div>
                                            </template>
                                            <div x-show="opts.length===0" class="px-3.5 py-3 text-sm text-slate-500">{{ $isBn ? 'কোনো দেশ খুঁজে পাওয়া যায়নি।' : 'No matching countries found.' }}</div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Shipment Type --}}
                                <div class="md:col-span-4">
                                    <label class="ep-label" :for="'quote-type-' + index">{{ $isBn ? 'পার্সেলের ধরন' : 'Shipment Type' }}</label>
                                    <select :id="'quote-type-' + index" x-model="product.type" class="ep-select">
                                        <option value="">{{ $isBn ? 'ধরন নির্বাচন করুন' : 'Select shipment type' }}</option>
                                        <option value="document">{{ $isBn ? 'ডকুমেন্ট (কাগজপত্র)' : 'Document' }}</option>
                                        <option value="non_document">{{ $isBn ? 'নন-ডকুমেন্ট (পার্সেল / পণ্য)' : 'Non-document (Parcel / Cargo)' }}</option>
                                    </select>
                                </div>

                                {{-- Weight --}}
                                <div class="md:col-span-3">
                                    <label class="ep-label" :for="'quote-weight-' + index">{{ $isBn ? 'ওজন' : 'Weight' }}</label>
                                    <div class="relative">
                                        <input :id="'quote-weight-' + index" type="number" step="0.5" min="0" x-model="product.weight" placeholder="{{ $isBn ? 'যেমন: 2.5' : 'e.g. 2.5' }}" class="ep-input pr-12 ep-tabular">
                                        <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-500 font-bold text-xs uppercase pointer-events-none">{{ $isBn ? 'কেজি' : 'KG' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                {{-- Action Bar --}}
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-2 border-t border-[#EAEFF6]">
                    <button type="button" @click="addProduct()" class="ep-btn ep-btn-outline text-xs py-2.5 px-4 self-start">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        {{ $isBn ? 'আরেকটি প্যাকেজ যোগ করুন' : 'Add Another Package' }}
                    </button>

                    <button
                        type="button"
                        @click="getQuotes()"
                        :disabled="loading || !canSubmit()"
                        class="ep-btn ep-btn-primary py-3 px-8 text-sm font-bold w-full sm:w-auto"
                    >
                        <template x-if="loading">
                            <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </template>
                        <span x-text="loading ? ({{ $isBn ? "'" . $carrierCount . "টি কুরিয়ার যাচাই হচ্ছে...'" : "'Comparing " . $carrierCount . " Carriers...'" }}) : ({{ $isBn ? "'সব কুরিয়ারের খরচ দেখুন'" : "'Compare All Carriers'" }})"></span>
                    </button>
                </div>

                {{-- Error State --}}
                <div x-show="error" x-cloak role="alert" class="mt-6 bg-red-50 border border-red-200 text-red-800 px-5 py-4 rounded text-sm flex items-start gap-3">
                    <svg class="w-5 h-5 text-red-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span class="font-medium" x-text="error"></span>
                </div>

                {{-- ===== CARRIER COMPARISON RESULTS ===== --}}
                <div x-show="results?.options?.length > 0" x-cloak class="mt-10 pt-8 border-t border-[#DCE2EC]">

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-6">
                        <div>
                            <h3 class="text-lg font-extrabold text-[#0B1A3B]">{{ $isBn ? 'কুরিয়ার রেট তুলনা' : 'Carrier Rate Comparison' }}</h3>
                            <p class="text-xs text-slate-500 mt-0.5">
                                @if($isBn)
                                    <span x-text="results.options.length"></span>টি কুরিয়ার অপশন পাওয়া গেছে (সর্বনিম্ন খরচ অনুযায়ী সাজানো)।
                                    <template x-if="results.summary">
                                        <span x-text="' · ' + results.summary.product_count + 'টি প্যাকেজ · মোট ' + results.summary.total_input_weight + ' কেজি'"></span>
                                    </template>
                                @else
                                    <span x-text="results.options.length"></span> carrier option<span x-show="results.options.length !== 1">s</span> available, sorted by total cost.
                                    <template x-if="results.summary">
                                        <span x-text="' · ' + results.summary.product_count + ' packages · ' + results.summary.total_input_weight + ' KG total'"></span>
                                    </template>
                                @endif
                            </p>
                        </div>
                        <span class="text-xs font-semibold text-slate-500">{{ $isBn ? 'বুকিং করতে পছন্দের কুরিয়ার নির্বাচন করুন' : 'Select a carrier to proceed directly to booking' }}</span>
                    </div>

                    {{-- Recommended Option Highlight --}}
                    <template x-if="results && results.recommended">
                        <div class="mb-6 bg-[#EFF5FF] border border-[#BFD6FF] border-l-4 border-l-[#1652C5] rounded-md p-5 sm:p-6">
                            <div class="flex flex-col md:flex-row md:items-center justify-between gap-5">
                                <div class="flex items-center gap-4">
                                    <div class="w-20 h-[72px] rounded-md border p-1.5 flex items-center justify-center shrink-0 shadow-xs"
                                         :class="isDhlCarrier(results.recommended.carrier) ? 'bg-[#FECC00] border-[#E5B800]' : 'bg-white border-[#BFD6FF]'">
                                        <img :src="getCarrierLogo(results.recommended.carrier)" :alt="results.recommended.carrier" class="w-full h-full object-contain">
                                    </div>
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2.5 mb-1.5">
                                            <span class="text-[11px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-[#1652C5] text-white">{{ $isBn ? 'প্রস্তাবিত' : 'Recommended' }}</span>
                                            <span class="text-[11px] font-semibold uppercase tracking-wider text-[#103F9A]">{{ $isBn ? 'আন্তর্জাতিক এক্সপ্রেস সার্ভিস' : 'Standard International Express' }}</span>
                                        </div>
                                        <p class="text-xl sm:text-2xl font-extrabold text-[#0B1A3B]" x-text="results.recommended.carrier"></p>
                                        <p class="text-xs text-slate-600 mt-1">
                                            <span x-show="results.recommended.weight" x-text="({{ $isBn ? "'বিলযোগ্য ওজন: '" : "'Billable weight: '" }}) + results.recommended.weight + ({{ $isBn ? "' কেজি'" : "' KG'" }})"></span>
                                            <span x-show="results.recommended.shipment_type" x-text="' · ' + (results.recommended.shipment_type === 'document' ? ({{ $isBn ? "'ডকুমেন্ট'" : "'Document'" }}) : ({{ $isBn ? "'নন-ডকুমেন্ট'" : "'Non-document'" }}))"></span>
                                        </p>
                                    </div>
                                </div>
                                <div class="flex flex-col sm:flex-row sm:items-center gap-4 md:gap-6">
                                    <div class="text-left sm:text-right">
                                        <p class="text-3xl font-extrabold text-[#0B1A3B] leading-none ep-tabular">
                                            <span x-text="formatPrice(results.recommended.total_price)"></span>
                                            <span class="text-sm font-bold text-slate-500 ml-1" x-text="results.recommended.currency"></span>
                                        </p>
                                        <p class="text-xs text-slate-500 mt-1">{{ $isBn ? 'আনুমানিক মোট খরচ' : 'Estimated total rate' }}</p>
                                    </div>
                                    <button type="button" @click="openShipment(results.recommended)" class="ep-btn ep-btn-primary px-6 py-3">
                                        {{ $isBn ? 'নির্বাচন করুন ও পাঠান' : 'Select & Ship' }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>

                    {{-- Structured Comparison Table --}}
                    <div class="border border-[#DCE2EC] rounded-md overflow-hidden bg-white">
                        <div class="hidden md:grid md:grid-cols-12 bg-[#F5F7FA] border-b border-[#DCE2EC] px-6 py-3 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                            <div class="col-span-4">{{ $isBn ? 'কুরিয়ার' : 'Carrier' }}</div>
                            <div class="col-span-4">{{ $isBn ? 'সার্ভিস ও রেটের বিবরণ' : 'Service & Rate Details' }}</div>
                            <div class="col-span-2 text-right">{{ $isBn ? 'মোট খরচ' : 'Total Price' }}</div>
                            <div class="col-span-2 text-right">{{ $isBn ? 'অ্যাকশন' : 'Action' }}</div>
                        </div>

                        <div class="divide-y divide-[#EAEFF6]">
                            <template x-if="results">
                                <template x-for="option in results.options" :key="option.carrier">
                                    <div class="px-5 sm:px-6 py-4 grid grid-cols-1 md:grid-cols-12 items-start md:items-center gap-4 hover:bg-[#F8FAFD] transition-colors">
                                        {{-- Carrier Logo & Name --}}
                                        <div class="md:col-span-4 flex items-center gap-3.5 min-w-0">
                                            <div class="w-16 h-14 rounded-md border p-1 flex items-center justify-center shrink-0"
                                                 :class="isDhlCarrier(option.carrier) ? 'bg-[#FECC00] border-[#E5B800]' : 'bg-white border-[#DCE2EC]'">
                                                <img :src="getCarrierLogo(option.carrier)" :alt="option.carrier" class="w-full h-full object-contain">
                                            </div>
                                            <div class="flex flex-wrap items-center gap-2 min-w-0">
                                                <p class="text-base font-bold text-[#0B1A3B]" x-text="option.carrier"></p>
                                                <span x-show="option.carrier === results.recommended?.carrier" class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-[#EFF5FF] text-[#1652C5] border border-[#BFD6FF]">{{ $isBn ? 'প্রস্তাবিত' : 'Recommended' }}</span>
                                                <span x-show="option.carrier === results.cheapest?.carrier && option.carrier !== results.recommended?.carrier" class="text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 border border-emerald-200">{{ $isBn ? 'সর্বনিম্ন রেট' : 'Lowest Rate' }}</span>
                                            </div>
                                        </div>

                                        {{-- Rate Details --}}
                                        <div class="md:col-span-4 text-xs text-slate-600 space-y-1">
                                            <p class="ep-tabular">
                                                {{ $isBn ? 'মূল রেট:' : 'Base rate:' }} <strong class="text-[#0B1A3B]" x-text="formatPrice(option.base_price) + ' ' + option.currency"></strong>
                                            </p>
                                            <p x-show="option.weight && !option.per_product" class="text-slate-500 ep-tabular" x-text="({{ $isBn ? "'বিলযোগ্য ওজন: '" : "'Billable weight: '" }}) + option.weight + ({{ $isBn ? "' কেজি'" : "' KG'" }}) + (option.shipment_type ? ' · ' + (option.shipment_type === 'document' ? ({{ $isBn ? "'ডকুমেন্ট'" : "'Document'" }}) : ({{ $isBn ? "'নন-ডকুমেন্ট'" : "'Non-document'" }})) : '')"></p>
                                            <template x-if="option.per_product && option.per_product.length > 1">
                                                <div class="pt-1 flex flex-wrap gap-x-3 gap-y-1 text-[11px] text-slate-500 ep-tabular">
                                                    <template x-for="pkg in option.per_product" :key="pkg.product_no">
                                                        <span x-text="({{ $isBn ? "'প্যাকেজ '" : "'Pkg '" }}) + pkg.product_no + ': ' + formatPrice(pkg.price) + ' ' + option.currency"></span>
                                                    </template>
                                                </div>
                                            </template>
                                        </div>

                                        {{-- Price --}}
                                        <div class="md:col-span-2 md:text-right">
                                            <p class="text-xl font-extrabold text-[#0B1A3B] ep-tabular leading-none" x-text="formatPrice(option.total_price)"></p>
                                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500 mt-1" x-text="option.currency"></p>
                                        </div>

                                        {{-- Action --}}
                                        <div class="md:col-span-2 md:text-right">
                                            <button type="button" @click="openShipment(option)" class="ep-btn ep-btn-navy py-2 px-4 text-xs w-full md:w-auto">
                                                {{ $isBn ? 'নির্বাচন করুন' : 'Select' }}
                                            </button>
                                        </div>
                                    </div>
                                </template>
                            </template>
                        </div>
                    </div>

                    {{-- Pricing Note --}}
                    <p class="mt-4 text-xs text-slate-500 leading-relaxed">
                        {{ $isBn ? 'প্রদর্শিত খরচগুলো লাইভ আনুমানিক রেট, যাতে সাধারণ ফুয়েল ও হ্যান্ডলিং চার্জ অন্তর্ভুক্ত রয়েছে।' : 'Rates are live estimates including standard fuel and handling charges.' }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    if (!window.SITE_COUNTRIES) {
        window.SITE_COUNTRIES = @json($countries->map(fn($c) => ['name' => $c->country_name, 'code' => $c->country_code])->values());
    }
    if (!window.PUBLIC_SHIPMENT_CREATE_URL) {
        window.PUBLIC_SHIPMENT_CREATE_URL = @json(route('shipment.create'));
    }
    if (!window.LOGIN_URL) {
        window.LOGIN_URL = @json(route('login'));
    }
    if (typeof window.IS_LOGGED_IN === 'undefined') {
        window.IS_LOGGED_IN = @json(auth()->check());
    }

    if (typeof window.quoteEnginePage === 'undefined') {
        window.quoteEnginePage = function() {
            return {
                loading: false,
                error: null,
                results: { options: [], cheapest: null },
                form: { products: [{ id: 1, country: '', type: '', weight: '' }] },
                nextProductId: 2,
                addProduct() { this.form.products.push({ id: this.nextProductId++, country: '', type: '', weight: '' }); },
                removeProduct(index) {
                    this.form.products.splice(index, 1);
                    if (!this.form.products.length) this.form.products.push({ id: this.nextProductId++, country: '', type: '', weight: '' });
                },
                buildProductsPayload() {
                    return (this.form.products || [])
                        .filter(p => p.country && p.type && p.weight)
                        .map(p => ({ country: String(p.country).toUpperCase(), type: p.type, weight: parseFloat(p.weight) }))
                        .filter(p => !Number.isNaN(p.weight) && p.weight > 0);
                },
                canSubmit() {
                    const rows = this.form.products || [];
                    return rows.length && rows.every(p => p.country && p.type && p.weight && !Number.isNaN(parseFloat(p.weight)) && parseFloat(p.weight) > 0);
                },
                formatPrice(price) {
                    return new Intl.NumberFormat('en-US', { style: 'decimal', minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(price);
                },
                isDhlCarrier(carrierName) {
                    return String(carrierName || '').toUpperCase().includes('DHL');
                },
                getCarrierLogo(carrierName) {
                    const name = String(carrierName || '').toUpperCase();
                    if (name.includes('DHL')) return '/images/carriers/dhl.svg';
                    if (name.includes('FEDEX')) return '/images/carriers/fedex.svg';
                    if (name.includes('UPS')) return '/images/carriers/ups.svg';
                    if (name.includes('ARAMEX')) return '/images/carriers/aramex.svg';
                    if (name.includes('SF')) return '/images/carriers/sf.svg';
                    if (name.includes('OCS')) return '/images/carriers/ocs.svg';
                    if (name.includes('TGE') || name.includes('TEAM GLOBAL')) return '/images/carriers/tge.svg';
                    if (name.includes('MASTER')) return '/images/carriers/master.png';
                    return '/images/express-peek-logo.webp';
                },
                openShipment(option) {
                    const product = this.buildProductsPayload()[0] || this.form.products[0] || {};
                    const params = new URLSearchParams();
                    if (option?.carrier_id) params.set('carrier_id', option.carrier_id);
                    if (product.country) params.set('country', product.country);
                    if (product.type) params.set('type', product.type);
                    if (product.weight) params.set('weight', product.weight);
                    const target = `${window.PUBLIC_SHIPMENT_CREATE_URL}?${params.toString()}`;
                    window.location.href = window.IS_LOGGED_IN ? target : `${window.LOGIN_URL}?next=${encodeURIComponent(target)}`;
                },
                async getQuotes() {
                    this.loading = true;
                    this.error = null;
                    this.results = { options: [], cheapest: null };
                    try {
                        const payload = { products: this.buildProductsPayload() };
                        let response;
                        try { response = await axios.post('/api/quote', payload); }
                        catch { response = await axios.post('/quote', payload); }
                        if (response.data.success) {
                            this.results = response.data.data;
                            if (!this.results.options.length) this.error = "No service coverage found for this destination.";
                        } else {
                            this.error = response.data.error || "Failed to calculate quote.";
                        }
                    } catch (err) {
                        this.error = err.response?.data?.message || "An error occurred. Please try again.";
                    } finally {
                        this.loading = false;
                    }
                }
            }
        }
    }
</script>
@endpush
@endsection
