@props([
    'action',
    'trackingNumber' => '',
    'shipment' => null,
    'error' => null,
    'lookupUnavailable' => false,
])

<section id="track" class="bg-white border border-slate-200 rounded-xl p-5 sm:p-6 scroll-mt-24" aria-labelledby="dashboard-tracking-title">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div>
            <h2 id="dashboard-tracking-title" class="text-base font-bold text-[#0B1A3B]">Track a Shipment</h2>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Enter an Express Peek or carrier tracking number for live status.</p>
        </div>
        <form method="GET" action="{{ $action }}" class="flex flex-col sm:flex-row gap-2 w-full lg:w-auto lg:min-w-[420px]">
            <input
                name="tracking"
                value="{{ $trackingNumber }}"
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

    <x-dashboard-tracking-results
        :shipment="$shipment"
        :error="$error"
        :lookup-unavailable="$lookupUnavailable"
    />
</section>
