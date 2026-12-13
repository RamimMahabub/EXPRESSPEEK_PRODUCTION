@extends('layouts.customer')

@section('seo_title', 'Shopping Request Confirmed | Shop from Bangladesh | ExpressPeek')

@section('content')
@php
    $summary = session('sourcing_summary');
    $waText = urlencode('Hello Express Peek, I just submitted a Shop from Bangladesh request.' . ($ref ? ' Reference: ' . $ref : ''));
@endphp

<section class="bg-[#F5F7FA] py-12 sm:py-16 border-b border-[#DCE2EC]">
    <div class="ep-container max-w-3xl">

        {{-- Confirmation Header Card --}}
        <div class="ep-panel-elevated overflow-hidden mb-6">
            <div class="bg-[#0B1A3B] px-6 sm:px-8 py-7 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-start gap-4">
                    <div class="w-11 h-11 rounded bg-emerald-500/20 border border-emerald-400/40 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-emerald-400 mb-1">Status: Request Received</p>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-white leading-tight">Shopping Request Confirmed</h1>
                    </div>
                </div>

                @if($ref)
                    <div class="bg-white/10 border border-white/15 rounded px-4 py-2.5 text-left sm:text-right shrink-0">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-300">Reference Number</p>
                        <p class="text-lg font-extrabold font-mono text-white tracking-wider mt-0.5">{{ $ref }}</p>
                    </div>
                @endif
            </div>

            <div class="p-6 sm:p-8 bg-white">
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed mb-6">
                    Your Shop from Bangladesh request has been logged with our Dhaka sourcing desk. Our team will verify local product availability and message you on WhatsApp within <strong class="text-[#0B1A3B]">24 hours</strong> with full pricing.
                </p>

                {{-- Submitted Order Summary (when redirected from form submission) --}}
                @if(is_array($summary))
                    <div class="border border-[#DCE2EC] rounded-md overflow-hidden mb-6">
                        <div class="bg-[#F5F7FA] border-b border-[#DCE2EC] px-5 py-3 flex items-center justify-between">
                            <h2 class="text-xs font-bold uppercase tracking-wider text-[#0B1A3B]">Order Summary</h2>
                            <span class="text-xs font-semibold text-slate-500 ep-tabular">{{ count($summary['items'] ?? []) }} item(s)</span>
                        </div>

                        <div class="p-5 space-y-5">
                            {{-- Contact Details --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm pb-4 border-b border-[#EAEFF6]">
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">Customer</p>
                                    <p class="font-bold text-[#0B1A3B]">{{ $summary['customer_name'] }}</p>
                                    @if(!empty($summary['customer_company']))
                                        <p class="text-xs text-slate-500">{{ $summary['customer_company'] }}</p>
                                    @endif
                                    @if(!empty($summary['customer_email']))
                                        <p class="text-xs text-slate-500 mt-0.5">{{ $summary['customer_email'] }}</p>
                                    @endif
                                </div>
                                <div>
                                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1">WhatsApp &amp; Destination</p>
                                    <p class="font-semibold text-[#0B1A3B] ep-tabular">{{ $summary['whatsapp'] }}</p>
                                    @if(!empty($summary['destination']))
                                        <p class="text-xs text-slate-500 mt-0.5">{{ $summary['destination'] }}</p>
                                    @endif
                                </div>
                            </div>

                            {{-- Requested Products --}}
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2.5">Requested Items</p>
                                <ul class="divide-y divide-[#EAEFF6] border border-[#EAEFF6] rounded">
                                    @foreach($summary['items'] ?? [] as $idx => $item)
                                        <li class="px-4 py-3 text-sm">
                                            <div class="flex items-start gap-2.5">
                                                <span class="text-xs font-bold text-slate-400 ep-tabular pt-0.5">{{ $idx + 1 }}.</span>
                                                <div class="min-w-0 flex-1">
                                                    <p class="font-medium text-[#0B1A3B]">{{ $item['description'] }}</p>
                                                    @if(!empty($item['link']))
                                                        <a href="{{ $item['link'] }}" target="_blank" rel="noopener noreferrer" class="text-xs text-[#1652C5] hover:underline truncate block mt-0.5">{{ $item['link'] }}</a>
                                                    @endif
                                                    @if(!empty($item['has_image']))
                                                        <span class="inline-block text-[11px] font-medium text-emerald-700 mt-1">Reference image attached</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Next Steps --}}
                <div class="mb-7">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-[#0B1A3B] mb-4">What Happens Next</h2>
                    <ol class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach([
                            ['step' => '01', 'title' => 'Local Product Sourcing', 'text' => 'Our Dhaka team locates your requested items and checks store availability.'],
                            ['step' => '02', 'title' => 'WhatsApp Price Quote', 'text' => 'We send you the item cost plus international courier fee within 24 hours.'],
                            ['step' => '03', 'title' => 'Approval & Payment', 'text' => 'Once you confirm the quote, you complete payment and we purchase the order.'],
                            ['step' => '04', 'title' => 'Export Packing & Tracking', 'text' => 'Your items are packed securely and dispatched internationally with live tracking.'],
                        ] as $step)
                            <li class="bg-[#F5F7FA] border border-[#DCE2EC] rounded p-4">
                                <span class="text-xs font-extrabold text-[#1652C5] ep-tabular">{{ $step['step'] }}</span>
                                <p class="text-sm font-bold text-[#0B1A3B] mt-1 mb-1">{{ $step['title'] }}</p>
                                <p class="text-xs text-slate-600 leading-relaxed">{{ $step['text'] }}</p>
                            </li>
                        @endforeach
                    </ol>
                </div>

                {{-- Actions --}}
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-4 border-t border-[#EAEFF6]">
                    <a href="https://wa.me/8801400659902?text={{ $waText }}" target="_blank" rel="noopener noreferrer"
                       class="ep-btn ep-btn-primary">
                        Message Us on WhatsApp
                    </a>
                    <a href="{{ route('sourcing.create') }}" class="ep-btn ep-btn-outline">
                        Submit Another Request
                    </a>
                    <a href="{{ route('home') }}" class="ep-btn ep-btn-outline sm:ml-auto">
                        Return to Homepage
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    try {
        localStorage.removeItem('sourcing_form_data');
        localStorage.removeItem('sourcing_cart');
    } catch (e) {}
</script>
@endsection
