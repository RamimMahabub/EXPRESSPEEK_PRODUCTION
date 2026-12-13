@php
    if (!isset($countries)) {
        $countries = \App\Models\CountryZone::query()
            ->select('country_code', \Illuminate\Support\Facades\DB::raw('MAX(country_name) as original_name'))
            ->whereNotNull('country_code')
            ->groupBy('country_code')
            ->get()
            ->map(function ($c) {
                return (object) [
                    'country_code' => $c->country_code,
                    'country_name' => \App\Helpers\CountryHelper::getCanonicalName($c->country_code)
                ];
            })
            ->filter(fn ($c) => !empty($c->country_name))
            ->sortBy('country_name')
            ->values();
    }
@endphp
{{-- ===== Check Delivery Cost MODAL (Alpine.js) ===== --}}
<div
    x-data="quoteEngine()"
    @open-quote-modal.window="open = true"
    @quote-clear="results = { options: [], cheapest: null }; error = null"
    x-show="open"
    class="fixed inset-0 z-[100] overflow-y-auto"
    style="display: none;"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
>
    {{-- Backdrop --}}
    <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm" @click="open = false"></div>

    {{-- Modal Content --}}
    <div class="relative min-h-screen flex items-center justify-center p-4 pb-32">
        <div
            class="relative bg-white w-full max-w-3xl rounded-xl shadow-2xl overflow-visible border border-slate-200"
            x-transition:enter="transition ease-out duration-200 transform"
            x-transition:enter-start="scale-95 translate-y-4"
            x-transition:enter-end="scale-100 translate-y-0"
        >
            {{-- Header (Matches Homepage / Quote Page Navy) --}}
            <div class="bg-[#061026] px-6 py-5 text-white flex items-center justify-between gap-4 border-b border-white/10 rounded-t-[11px]">
                <div>
                    <h2 class="text-lg font-extrabold tracking-tight text-white">Check Delivery Cost</h2>
                    <p class="text-slate-300 text-xs sm:text-sm mt-0.5">Compare live international shipping rates from Bangladesh.</p>
                </div>
                <button @click="open = false" class="rounded-lg p-2 text-slate-300 hover:text-white hover:bg-white/10 transition-colors cursor-pointer" aria-label="Close">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="p-6">
                {{-- Product rows --}}
                <div class="space-y-4 mb-6">
                    <template x-for="(product, index) in form.products" :key="index">
                        <div class="rounded-lg border border-slate-200 bg-slate-50/70 p-4">
                            <div class="flex items-center justify-between mb-3">
                                <p class="text-xs font-bold text-[#0B1A3B] uppercase tracking-wider" x-text="'Package ' + (index + 1)"></p>
                                <button
                                    type="button"
                                    @click="removeProduct(index)"
                                    x-show="form.products.length > 1"
                                    class="text-xs text-red-600 font-semibold hover:underline cursor-pointer"
                                >
                                    Remove
                                </button>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                                <div class="md:col-span-5">
                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Destination Country</label>
                                    <div x-data="{
                                        open:false, q:'', hi:-1,
                                        get opts(){ const all=window.SITE_COUNTRIES||[]; if(!this.q) return all.slice(0,60); const s=this.q.toLowerCase().trim(); const byCode=[],byStart=[],byContains=[]; for(const c of all){ const code=c.code.toLowerCase(),name=c.name.toLowerCase(); let alias=false; if(s==='us'||s==='usa'){alias=(code==='us'||name==='united states');}else if(s==='uk'){alias=(code==='gb'||name==='united kingdom');}else if(s==='uae'){alias=(code==='ae'||name==='united arab emirates');} if(code===s||alias){byCode.push(c);continue;} if(name.startsWith(s)){byStart.push(c);continue;} if(name.includes(s)||code.startsWith(s)){byContains.push(c);} } return [...byCode,...byStart,...byContains].slice(0,15); },
                                        get label(){ return (window.SITE_COUNTRIES||[]).find(c=>c.code===product.country)?.name||''; },
                                        pick(c){ product.country=c.code; this.q=c.name; this.open=false; this.hi=-1; },
                                        clear(){ product.country=''; this.q=''; },
                                        onFocus(){ this.open=true; if(product.country){this.q='';} },
                                        onKey(e){ if(!this.open)return; if(e.key==='ArrowDown'){e.preventDefault();this.hi=Math.min(this.hi+1,this.opts.length-1);} else if(e.key==='ArrowUp'){e.preventDefault();this.hi=Math.max(this.hi-1,0);} else if(e.key==='Enter'){e.preventDefault();if(this.hi>=0)this.pick(this.opts[this.hi]);} else if(e.key==='Escape'){this.open=false;} }
                                    }" class="relative" @click.away="open=false; q=label">
                                        <div class="relative">
                                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                            <input type="text" x-model="q" :placeholder="label || 'Search country...'" @focus="onFocus(); $dispatch('quote-clear')" @keydown="onKey($event)" autocomplete="off" class="w-full bg-white border border-slate-300 rounded-lg pl-9 pr-8 py-2.5 text-sm focus:border-[#1652C5] focus:ring-2 focus:ring-[#1652C5]/15 transition-all outline-none text-[#0B1A3B]">
                                            <button x-show="product.country" type="button" @click="clear()" class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 cursor-pointer"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg></button>
                                        </div>
                                        <div x-show="open" x-transition class="absolute top-full left-0 right-0 mt-1.5 bg-white border border-slate-300 rounded-lg shadow-2xl z-50 max-h-80 overflow-y-auto">
                                            <template x-for="(c,i) in opts" :key="c.code">
                                                <div @click="pick(c)" :class="hi===i?'bg-[#EFF5FF] text-[#1652C5]':'text-[#0B1A3B] hover:bg-slate-50'" class="flex items-center justify-between px-3.5 py-2.5 text-sm cursor-pointer transition-colors"><span x-text="c.name"></span><span x-text="c.code" class="text-xs font-mono text-slate-400 ml-2 shrink-0"></span></div>
                                            </template>
                                            <div x-show="opts.length===0" class="px-3.5 py-2.5 text-sm text-slate-500">No matching countries found.</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="md:col-span-4">
                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Shipment Type</label>
                                    <select x-model="product.type" class="w-full bg-white border border-slate-300 rounded-lg px-3 py-2.5 text-sm focus:border-[#1652C5] focus:ring-2 focus:ring-[#1652C5]/15 transition-all outline-none text-[#0B1A3B]">
                                        <option value="">Select shipment type</option>
                                        <option value="document">Document</option>
                                        <option value="non_document">Non-document</option>
                                    </select>
                                </div>
                                <div class="md:col-span-3">
                                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Weight (KG)</label>
                                    <div class="relative">
                                        <input
                                            type="number"
                                            step="0.5"
                                            min="0"
                                            x-model="product.weight"
                                            placeholder="e.g. 2.5"
                                            class="w-full bg-white border border-slate-300 rounded-lg pl-3.5 pr-11 py-2.5 text-sm focus:border-[#1652C5] focus:ring-2 focus:ring-[#1652C5]/15 transition-all outline-none text-[#0B1A3B]"
                                        >
                                        <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs uppercase">KG</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>

                    <div class="flex items-center justify-between gap-3 pt-1">
                        <button
                            type="button"
                            @click="addProduct()"
                            class="px-3.5 py-2 bg-white border border-slate-300 text-[#0B1A3B] font-semibold text-xs rounded-lg hover:bg-slate-50 transition-colors cursor-pointer"
                        >
                            + Add Another Package
                        </button>

                        <button
                            @click="getQuotes()"
                            :disabled="loading || !canSubmit()"
                            class="px-6 py-2.5 bg-[#1652C5] hover:bg-[#103F9A] text-white text-sm font-semibold rounded-lg disabled:opacity-50 transition-colors flex items-center gap-2 cursor-pointer"
                        >
                            <template x-if="loading">
                                <svg class="animate-spin h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </template>
                            <span x-text="loading ? 'Calculating...' : 'Compare All Carriers'"></span>
                        </button>
                    </div>
                </div>

                {{-- Results --}}
                <div x-show="results?.options?.length > 0" x-cloak class="mt-6 pt-5 border-t border-slate-200">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Carrier Rate Comparison</span>
                        <button type="button" @click="showSheetModal = true" class="text-xs font-semibold text-[#1652C5] hover:underline cursor-pointer">
                            View Full Pricing Sheet
                        </button>
                    </div>

                    {{-- Recommended Option --}}
                    <template x-if="results && results.recommended">
                        <div class="bg-[#EFF5FF] border border-[#BFD6FF] border-l-4 border-l-[#1652C5] rounded-lg p-4 mb-3">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <div class="flex items-center gap-2 mb-0.5">
                                        <span class="bg-[#1652C5] text-white text-[10px] px-2 py-0.5 rounded font-bold uppercase">Recommended</span>
                                        <p class="text-[#0B1A3B] font-bold text-base" x-text="results.recommended.carrier"></p>
                                    </div>
                                    <p class="text-slate-600 text-xs">Standard International Express</p>
                                </div>
                                <div class="text-left sm:text-right">
                                    <p class="text-2xl font-extrabold text-[#0B1A3B] leading-none" x-text="formatPrice(results.recommended.total_price) + ' ' + results.recommended.currency"></p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Estimated total rate</p>
                                </div>
                            </div>
                        </div>
                    </template>

                    {{-- Full Options List --}}
                    <div class="bg-white rounded-lg border border-slate-200 divide-y divide-slate-100 overflow-hidden">
                        <template x-if="results">
                            <template x-for="option in results.options" :key="option.carrier">
                                <button type="button" @click="openShipment(option)" class="w-full px-4 py-3.5 flex items-center justify-between gap-3 hover:bg-slate-50 transition-colors text-left cursor-pointer">
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <p class="text-sm font-bold text-[#0B1A3B]" x-text="option.carrier"></p>
                                            <span x-show="option.carrier === results.recommended?.carrier" class="bg-[#EFF5FF] text-[#1652C5] text-[10px] px-1.5 py-0.5 rounded font-semibold">Recommended</span>
                                        </div>
                                        <p class="text-xs text-slate-500 mt-0.5" x-text="'Base rate: ' + formatPrice(option.base_price) + ' ' + option.currency"></p>
                                    </div>
                                    <div class="text-right shrink-0">
                                        <p class="text-base font-extrabold text-[#0B1A3B] whitespace-nowrap" x-text="formatPrice(option.total_price)"></p>
                                        <p class="text-[10px] text-slate-400 font-semibold uppercase" x-text="option.currency"></p>
                                    </div>
                                </button>
                            </template>
                        </template>
                    </div>

                    <p class="mt-3 text-xs text-slate-500">
                        Rates are live estimates including standard fuel and handling charges.
                    </p>
                </div>

                {{-- Error State --}}
                <div x-show="error" x-cloak class="mt-5 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm flex items-center gap-2.5">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span x-text="error"></span>
                </div>
            </div>
        </div>
    </div>

    {{-- Spreadsheet Full-Screen Modal --}}
    <div
        x-show="showSheetModal"
        x-cloak
        class="fixed inset-0 flex items-center justify-center p-4 sm:p-6"
        style="z-index: 9999;"
    >
        <div class="fixed inset-0 bg-gray-900/80 backdrop-blur-sm" @click="showSheetModal = false"></div>
        <div
            class="relative bg-white w-full h-full max-w-6xl max-h-[90vh] rounded-xl shadow-2xl flex flex-col overflow-hidden border border-slate-200"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="scale-95 opacity-0 translate-y-4"
            x-transition:enter-end="scale-100 opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="scale-100 opacity-100 translate-y-0"
            x-transition:leave-end="scale-95 opacity-0 translate-y-4"
        >
            {{-- Header --}}
            <div class="bg-[#061026] px-6 py-4 text-white flex items-center justify-between shrink-0">
                <h3 class="font-bold text-base">Shipping Charges Breakdown</h3>
                <button @click="showSheetModal = false" class="rounded-lg p-1.5 text-slate-300 hover:text-white hover:bg-white/10 transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            {{-- Iframe Content --}}
            <div class="flex-1 w-full bg-white relative">
                <template x-if="showSheetModal">
                    <iframe 
                        src="https://docs.google.com/spreadsheets/d/1CVVKPDfll82XGVdO6Pu9B5jhSHixGq4p/htmlembed?gid=224840013&widget=true&headers=false" 
                        class="absolute inset-0 w-full h-full border-0"
                        title="Shipping Charges Breakdown">
                    </iframe>
                </template>
            </div>
        </div>
    </div>
</div>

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

    if (typeof window.quoteEngine === 'undefined') {
        window.quoteEngine = function() {
            return {
                open: false,
                showSheetModal: false,
                loading: false,
                error: null,
                results: { options: [], cheapest: null },
                form: {
                    products: [
                        { country: '', type: '', weight: '' }
                    ]
                },
                addProduct() {
                    this.form.products.push({ country: '', type: '', weight: '' });
                },
                removeProduct(index) {
                    this.form.products.splice(index, 1);
                    if (!this.form.products.length) {
                        this.form.products.push({ country: '', type: '', weight: '' });
                    }
                },
                buildProductsPayload() {
                    return (this.form.products || [])
                        .filter(p => p.country && p.type && p.weight)
                        .map(p => ({
                            country: String(p.country).toUpperCase(),
                            type: p.type,
                            weight: parseFloat(p.weight),
                        }))
                        .filter(p => !Number.isNaN(p.weight) && p.weight > 0);
                },
                canSubmit() {
                    const rows = this.form.products || [];
                    if (!rows.length) return false;
    
                    // All visible rows must be complete.
                    return rows.every(p => p.country && p.type && p.weight && !Number.isNaN(parseFloat(p.weight)) && parseFloat(p.weight) > 0);
                },
                formatPrice(price) {
                    return new Intl.NumberFormat('en-US', {
                        style: 'decimal',
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }).format(price);
                },
                openShipment(option) {
                    const product = this.buildProductsPayload()[0] || this.form.products[0] || {};
                    const params = new URLSearchParams();
                    if (option?.carrier_id) params.set('carrier_id', option.carrier_id);
                    if (product.country) params.set('country', product.country);
                    if (product.type) params.set('type', product.type);
                    if (product.weight) params.set('weight', product.weight);
                    
                    const baseUrl = window.INTERNAL_SHIPMENT_CREATE_URL || window.PUBLIC_SHIPMENT_CREATE_URL;
                    const target = `${baseUrl}?${params.toString()}`;
                    
                    window.location.href = window.IS_LOGGED_IN
                        ? target
                        : `${window.LOGIN_URL}?next=${encodeURIComponent(target)}`;
                },
                async getQuotes() {
                    this.loading = true;
                    this.error = null;
                    this.results = { options: [], cheapest: null };
    
                    try {
                        const payload = { products: this.buildProductsPayload() };
                        let response;
                        try {
                            response = await axios.post('/api/quote', payload);
                        } catch {
                            // Compatibility fallback for platforms that remap /api routes.
                            response = await axios.post('/quote', payload);
                        }
                        if (response.data.success) {
                            this.results = response.data.data;
                            if (!this.results.options.length) {
                                 this.error = "No service coverage found for this destination.";
                            }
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
