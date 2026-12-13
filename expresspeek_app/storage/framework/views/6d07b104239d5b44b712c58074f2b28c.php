<?php
    $isBn = app()->getLocale() === 'bn';
    $shipNowLink = auth()->check()
        ? route(auth()->user()->shipmentCreateRouteName())
        : route('shipment.guest.create');
?>

<?php $__env->startSection('seo_title', $isBn ? 'এক্সপ্রেসপিক | বাংলাদেশ থেকে ২২০+ দেশে আন্তর্জাতিক কুরিয়ার ও পার্সেল সেবা' : 'ExpressPeek | Send Parcels & Courier from Bangladesh to 220+ Countries'); ?>
<?php $__env->startSection('seo_description', $isBn ? 'বাংলাদেশ থেকে যুক্তরাষ্ট্র, যুক্তরাজ্য, কানাডাসহ ২২০টিরও বেশি দেশে পার্সেল, ডকুমেন্ট ও পণ্য পাঠান। স্বচ্ছ রেট ও সহজ ট্র্যাকিং।' : 'Ship parcels, documents, and cargo from Bangladesh to the USA, UK, Canada & 220+ countries. Trusted courier service for Bangladeshi expats and businesses. Get an instant quote.'); ?>
<?php $__env->startSection('canonical', url('/')); ?>

<?php $__env->startSection('content'); ?>


<section id="track" class="relative bg-[#061026] text-white overflow-hidden">
    
    <div class="lg:hidden relative w-full h-48 sm:h-64 overflow-hidden bg-[#061026]">
        <img src="/images/hero-air-cargo.jpg"
             alt="Express Peek international air cargo"
             class="w-full h-full object-cover object-center">
        <div class="absolute inset-x-0 bottom-0 h-20"
             style="background: linear-gradient(180deg, rgba(6,16,38,0) 0%, #061026 100%);"></div>
    </div>

    
    <div class="hidden lg:block absolute inset-y-0 left-[32%] w-[68%]">
        <img src="/images/hero-air-cargo.jpg"
             alt="Express Peek international air cargo"
             class="w-full h-full object-cover object-center opacity-55">
        <div class="absolute inset-0"
             style="background: linear-gradient(90deg, #061026 0%, rgba(6,16,38,0.88) 25%, rgba(6,16,38,0.4) 65%, rgba(6,16,38,0.25) 100%);"></div>
    </div>

    <div class="relative ep-container pt-4 pb-12 sm:pt-6 sm:pb-16 lg:py-24">
        <div class="max-w-xl">
            <h1 class="text-3xl sm:text-5xl font-extrabold text-white leading-[1.15] tracking-tight mb-4">
                <?php echo e($isBn ? 'বাংলাদেশ থেকে বিদেশে সহজ কুরিয়ার সেবা।' : 'Simple Global Shipping from Bangladesh.'); ?>

            </h1>
            <p class="text-slate-300 text-base sm:text-lg leading-relaxed mb-8">
                <?php echo e($isBn ? 'স্বচ্ছ রেট এবং সহজ ট্র্যাকিংসহ ২২০টিরও বেশি দেশে ডকুমেন্ট ও পার্সেল পাঠান।' : 'Send documents and parcels to 220+ countries with clear rates and easy tracking.'); ?>

            </p>

            
            <div class="bg-white p-1.5 rounded-lg shadow-xl">
                <form action="<?php echo e(route('track')); ?>" method="GET" class="flex flex-col sm:flex-row gap-1.5">
                    <label for="tracking_number_input" class="sr-only"><?php echo e($isBn ? 'ট্র্যাকিং নম্বর' : 'Tracking number'); ?></label>
                    <div class="relative flex-1">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input
                            id="tracking_number_input"
                            type="text"
                            name="tracking"
                            placeholder="<?php echo e($isBn ? 'আপনার ট্র্যাকিং নম্বর লিখুন...' : 'Enter tracking number...'); ?>"
                            class="w-full h-12 pl-10 pr-4 bg-white text-[#0B1A3B] text-sm font-medium placeholder:text-slate-400 border-0 rounded-md focus:outline-none focus:ring-0"
                        >
                    </div>
                    <button type="submit" class="ep-btn ep-btn-primary h-12 px-6 text-sm font-semibold rounded-md shrink-0">
                        <?php echo e($isBn ? 'পার্সেল ট্র্যাক করুন' : 'Track Shipment'); ?>

                    </button>
                </form>
            </div>

            <?php if(session('error')): ?>
                <div class="mt-4 bg-red-950/80 border border-red-500/50 text-red-100 px-4 py-3 rounded-md text-sm">
                    <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>

            <?php if(auth()->guard()->check()): ?>
                <?php if($recentShipments->count() > 0): ?>
                    <div class="mt-4 flex flex-wrap items-center gap-2">
                        <span class="text-xs text-slate-400"><?php echo e($isBn ? 'সাম্প্রতিক:' : 'Recent:'); ?></span>
                        <?php $__currentLoopData = $recentShipments->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <button type="button"
                                    onclick="document.getElementById('tracking_number_input').value='<?php echo e($s->tracking_number); ?>'"
                                    class="px-2.5 py-1 rounded bg-white/10 hover:bg-white/20 text-white text-xs font-mono transition-colors cursor-pointer">
                                <?php echo e($s->tracking_number); ?>

                            </button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            
            <div class="mt-7 flex flex-wrap items-center gap-3">
                <a href="<?php echo e(route('quote')); ?>" class="ep-btn ep-btn-primary px-5 py-2.5 text-sm">
                    <?php echo e($isBn ? 'ডেলিভারি খরচ জানুন' : 'Check Delivery Cost'); ?>

                </a>
                <a href="<?php echo e($shipNowLink); ?>" class="ep-btn ep-btn-outline-light px-5 py-2.5 text-sm">
                    <?php echo e($isBn ? 'পার্সেল পাঠান' : 'Ship Now'); ?>

                </a>
            </div>
        </div>
    </div>
</section>


<section class="relative z-10 bg-white border-b border-slate-200" aria-label="<?php echo e($isBn ? 'প্রধান সেবাসমূহ' : 'Primary services'); ?>">
    <div class="ep-container lg:-mt-10 pb-8 lg:pb-10 pt-6 lg:pt-0">
        <div class="bg-white border border-slate-200 shadow-lg shadow-slate-900/5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-slate-200">
            <a href="<?php echo e($shipNowLink); ?>" class="group relative flex items-center justify-between gap-4 px-5 py-5 sm:px-6 sm:py-6 hover:bg-slate-50/80 transition-colors">
                <div class="flex items-start gap-3.5 min-w-0">
                    <svg class="w-5 h-5 text-[#1652C5] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    <div class="min-w-0">
                        <h2 class="text-sm font-bold text-[#0B1A3B] group-hover:text-[#1652C5] transition-colors"><?php echo e($isBn ? 'পার্সেল পাঠান' : 'Ship Now'); ?></h2>
                        <p class="text-xs text-slate-500 mt-0.5 leading-snug"><?php echo e($isBn ? 'পিকআপ বুক করুন বা অর্ডার দিন' : 'Book a pickup or create waybill'); ?></p>
                    </div>
                </div>
                <svg class="w-4 h-4 text-slate-400 group-hover:text-[#1652C5] group-hover:translate-x-0.5 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="absolute inset-x-0 bottom-0 h-0.5 bg-[#1652C5] scale-x-0 group-hover:scale-x-100 transition-transform origin-left"></span>
            </a>

            <a href="<?php echo e(route('quote')); ?>" class="group relative flex items-center justify-between gap-4 px-5 py-5 sm:px-6 sm:py-6 hover:bg-slate-50/80 transition-colors">
                <div class="flex items-start gap-3.5 min-w-0">
                    <svg class="w-5 h-5 text-[#1652C5] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    <div class="min-w-0">
                        <h2 class="text-sm font-bold text-[#0B1A3B] group-hover:text-[#1652C5] transition-colors"><?php echo e($isBn ? 'ডেলিভারি খরচ জানুন' : 'Check Delivery Cost'); ?></h2>
                        <p class="text-xs text-slate-500 mt-0.5 leading-snug"><?php echo e($isBn ? 'দেশ ও ওজন অনুযায়ী লাইভ রেট' : 'Live rates by country & weight'); ?></p>
                    </div>
                </div>
                <svg class="w-4 h-4 text-slate-400 group-hover:text-[#1652C5] group-hover:translate-x-0.5 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="absolute inset-x-0 bottom-0 h-0.5 bg-[#1652C5] scale-x-0 group-hover:scale-x-100 transition-transform origin-left"></span>
            </a>

            <a href="<?php echo e(route('sourcing.create')); ?>" id="sourcing-card" class="group relative flex items-center justify-between gap-4 px-5 py-5 sm:px-6 sm:py-6 hover:bg-[#FFFBF5] transition-colors sm:border-t lg:border-t-0 border-slate-200">
                <div class="flex items-start gap-3.5 min-w-0">
                    <svg class="w-5 h-5 text-[#C2610C] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    <div class="min-w-0">
                        <h2 class="text-sm font-bold text-[#0B1A3B] group-hover:text-[#C2610C] transition-colors"><?php echo e($isBn ? 'বাংলাদেশ থেকে কেনাকাটা' : 'Shop from Bangladesh'); ?></h2>
                        <p class="text-xs text-slate-500 mt-0.5 leading-snug"><?php echo e($isBn ? 'পণ্য কিনে বিদেশে ডেলিভারি' : 'Local sourcing & global delivery'); ?></p>
                    </div>
                </div>
                <svg class="w-4 h-4 text-slate-400 group-hover:text-[#C2610C] group-hover:translate-x-0.5 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="absolute inset-x-0 bottom-0 h-0.5 bg-[#C2610C] scale-x-0 group-hover:scale-x-100 transition-transform origin-left"></span>
            </a>

            <a href="<?php echo e(route('business.index')); ?>" class="group relative flex items-center justify-between gap-4 px-5 py-5 sm:px-6 sm:py-6 hover:bg-slate-50/80 transition-colors sm:border-t lg:border-t-0 border-slate-200">
                <div class="flex items-start gap-3.5 min-w-0">
                    <svg class="w-5 h-5 text-[#0B1A3B] shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    <div class="min-w-0">
                        <h2 class="text-sm font-bold text-[#0B1A3B] group-hover:text-[#1652C5] transition-colors"><?php echo e($isBn ? 'ব্যবসায়িক কুরিয়ার সেবা' : 'ExpressPeek for Business'); ?></h2>
                        <p class="text-xs text-slate-500 mt-0.5 leading-snug"><?php echo e($isBn ? 'কর্পোরেট রেট ও বিশেষ সহায়তা' : 'Corporate rates & priority support'); ?></p>
                    </div>
                </div>
                <svg class="w-4 h-4 text-slate-400 group-hover:text-[#0B1A3B] group-hover:translate-x-0.5 transition-all shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="absolute inset-x-0 bottom-0 h-0.5 bg-[#0B1A3B] scale-x-0 group-hover:scale-x-100 transition-transform origin-left"></span>
            </a>
        </div>
    </div>
</section>


<?php if(auth()->guard()->check()): ?>
<?php if($stats['total'] > 0): ?>
<section class="bg-slate-50 border-b border-slate-200/80 py-12">
    <div class="ep-container">
        <div class="flex items-center justify-between gap-4 mb-5">
            <h2 class="text-xl font-bold text-[#0B1A3B]"><?php echo e($isBn ? 'আমার চলমান পার্সেলসমূহ' : 'My Active Shipments'); ?></h2>
            <a href="<?php echo e(route('customer.shipments.index')); ?>" class="text-sm font-semibold text-[#1652C5] hover:underline">
                <?php echo e($isBn ? 'সব দেখুন' : 'View All'); ?>

            </a>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl divide-y divide-slate-100 overflow-hidden">
            <?php $__currentLoopData = $recentShipments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $shipment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('track', ['tracking' => $shipment->tracking_number])); ?>"
                   class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 px-5 py-4 hover:bg-slate-50 transition-colors">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="font-mono text-xs font-bold text-[#1652C5]"><?php echo e($shipment->tracking_number); ?></span>
                            <span class="text-sm font-semibold text-[#0B1A3B] truncate"><?php echo e($shipment->receiver_name); ?></span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] font-medium
                                <?php echo e(in_array($shipment->status, ['connected_to_carrier', 'delivered'], true) ? 'bg-emerald-50 text-emerald-700' : ($shipment->status === 'in_transit' ? 'bg-blue-50 text-blue-700' : 'bg-amber-50 text-amber-800')); ?>">
                                <?php echo e($shipment->status_label); ?>

                            </span>
                        </div>
                        <p class="text-xs text-slate-500 mt-1">
                            <?php echo e($shipment->receiver_city); ?>, <?php echo e($shipment->receiver_country); ?>

                        </p>
                    </div>
                    <span class="text-xs font-semibold text-[#1652C5] shrink-0"><?php echo e($isBn ? 'ট্র্যাক করুন' : 'Track'); ?></span>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php endif; ?>
<?php endif; ?>


<section id="sourcing" class="bg-slate-50 py-16 border-b border-slate-200/80">
    <div class="ep-container">
        <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden grid grid-cols-1 lg:grid-cols-12 items-center">
            <div class="lg:col-span-6 p-8 sm:p-10">
                <span class="inline-block text-xs font-semibold text-[#C2610C] bg-[#FFF8EE] px-3 py-1 rounded-full mb-4">
                    <?php echo e($isBn ? 'বাংলাদেশ থেকে কেনাকাটা' : 'Shop from Bangladesh'); ?>

                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0B1A3B] leading-tight mb-3">
                    <?php echo e($isBn ? 'বাংলাদেশ থেকে কোনো পণ্য কিনতে চান?' : 'Need something from Bangladesh?'); ?>

                </h2>
                <p class="text-slate-600 text-sm sm:text-base leading-relaxed mb-6">
                    <?php echo e($isBn ? 'দেশের যেকোনো দোকান বা অনলাইন পেজ থেকে আপনার পছন্দের পণ্যের তথ্য আমাদের জানান। আমরা হোয়াটসঅ্যাপে মোট খরচ নিশ্চিত করে পণ্য কিনে নিরাপদে প্যাক করে বিদেশে আপনার ঠিকানায় পৌঁছে দেব।' : 'Tell us what you want from any local shop or online store. We confirm the price on WhatsApp, buy it, pack it safely, and deliver it to your door abroad.'); ?>

                </p>
                <div class="flex flex-wrap items-center gap-3">
                    <a href="<?php echo e(route('sourcing.create')); ?>" id="sourcing-cta-btn" class="ep-btn ep-btn-amber px-5 py-2.5 text-sm">
                        <?php echo e($isBn ? 'কেনাকাটার অনুরোধ পাঠান' : 'Submit a Shopping Request'); ?>

                    </a>
                    <a href="https://wa.me/8801400659902" target="_blank" rel="noopener noreferrer" class="ep-btn ep-btn-outline px-5 py-2.5 text-sm">
                        <?php echo e($isBn ? 'হোয়াটসঅ্যাপে যোগাযোগ করুন' : 'Chat on WhatsApp'); ?>

                    </a>
                </div>
            </div>
            <div class="lg:col-span-6 h-64 lg:h-full">
                <img src="<?php echo e(asset('images/Bangladesh Marketplace Hero Banner.webp')); ?>"
                     alt="Bangladeshi products packed for international delivery"
                     class="w-full h-full object-cover">
            </div>
        </div>
    </div>
</section>


<section class="bg-white py-16">
    <div class="ep-container">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-14">
            <div>
                <h3 class="text-base font-bold text-[#0B1A3B] mb-1.5"><?php echo e($isBn ? 'স্বচ্ছ ও নির্ভুল খরচ' : 'Transparent Rates'); ?></h3>
                <p class="text-sm text-slate-500 leading-relaxed"><?php echo e($isBn ? 'কোনো গোপন চার্জ ছাড়াই বুকিংয়ের আগে একাধিক আন্তর্জাতিক কুরিয়ারের খরচ দেখে নিন।' : 'Compare live multi-carrier prices before you book with no hidden charges.'); ?></p>
            </div>
            <div>
                <h3 class="text-base font-bold text-[#0B1A3B] mb-1.5"><?php echo e($isBn ? 'বাসা বা অফিস থেকে পিকআপ' : 'Door-to-Door Pickup'); ?></h3>
                <p class="text-sm text-slate-500 leading-relaxed"><?php echo e($isBn ? 'ঢাকা, সিলেট ও চট্টগ্রামে সরাসরি পিকআপ এবং কাস্টমস প্রক্রিয়ায় সম্পূর্ণ সহায়তা।' : 'Pickup across Dhaka, Sylhet, and Chittagong with customs support included.'); ?></p>
            </div>
            <div>
                <h3 class="text-base font-bold text-[#0B1A3B] mb-1.5"><?php echo e($isBn ? 'সরাসরি গ্রাহক সহায়তা' : 'Direct Support'); ?></h3>
                <p class="text-sm text-slate-500 leading-relaxed"><?php echo e($isBn ? 'যেকোনো প্রয়োজনে ফোন বা হোয়াটসঅ্যাপে সরাসরি আমাদের ঢাকা টিমের সাথে কথা বলুন।' : 'Reach our Dhaka team anytime by phone or WhatsApp for quick help.'); ?></p>
            </div>
        </div>

        <?php if(auth()->guard()->guest()): ?>
        <div class="bg-[#0B1A3B] rounded-2xl px-7 py-9 sm:px-10 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-white mb-1"><?php echo e($isBn ? 'বিদেশে পার্সেল পাঠাতে চান?' : 'Ready to send your parcel?'); ?></h2>
                <p class="text-sm text-slate-300"><?php echo e($isBn ? 'ফ্রি অ্যাকাউন্ট খুলে ঠিকানা সংরক্ষণ করুন এবং আপনার সব পার্সেল এক জায়গা থেকেই ট্র্যাক করুন।' : 'Create a free account to save addresses and track all shipments in one place.'); ?></p>
            </div>
            <div class="flex flex-wrap items-center gap-3 shrink-0">
                <a href="<?php echo e(route('register')); ?>" class="ep-btn ep-btn-primary px-5 py-2.5 text-sm">
                    <?php echo e($isBn ? 'ফ্রি অ্যাকাউন্ট খুলুন' : 'Create Free Account'); ?>

                </a>
                <a href="<?php echo e(route('quote')); ?>" class="ep-btn ep-btn-outline-light px-5 py-2.5 text-sm">
                    <?php echo e($isBn ? 'ডেলিভারি খরচ জানুন' : 'Check Delivery Cost'); ?>

                </a>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.customer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\projects\expresspeek_app\expresspeek_app\resources\views/home.blade.php ENDPATH**/ ?>