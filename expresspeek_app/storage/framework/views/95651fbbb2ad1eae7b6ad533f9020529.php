<?php
    $isBn = app()->getLocale() === 'bn';
    $footerShipRoute = auth()->check()
        ? route(auth()->user()->shipmentCreateRouteName())
        : route('shipment.guest.create');
?>

<footer class="bg-[#061026] text-slate-300 border-t border-white/10">
    <div class="ep-container py-12">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-8 pb-10 border-b border-white/10">

            
            <div class="lg:col-span-4">
                <a href="<?php echo e(route('home')); ?>" class="inline-block bg-white px-3.5 py-2 rounded mb-4">
                    <img src="/images/express-peek-logo.webp" alt="Express Peek" class="h-8 w-auto object-contain">
                </a>
                <p class="text-sm text-slate-400 leading-relaxed max-w-xs mb-5">
                    <?php echo e($isBn ? 'বাংলাদেশ থেকে ২২০টিরও বেশি দেশে সহজ, নিরাপদ ও নির্ভরযোগ্য আন্তর্জাতিক কুরিয়ার ও কেনাকাটা সেবা।' : 'Simple, reliable international shipping and sourcing from Bangladesh to 220+ countries.'); ?>

                </p>
                <div class="flex items-center gap-2">
                    <a href="https://www.facebook.com/share/1FPx4tcpH3/?mibextid=wwXIfr" target="_blank" rel="noopener noreferrer" aria-label="<?php echo e($isBn ? 'ফেসবুকে এক্সপ্রেসপিক' : 'Express Peek on Facebook'); ?>"
                       class="w-8 h-8 rounded border border-white/15 bg-white/5 flex items-center justify-center text-slate-300 hover:bg-white hover:text-[#061026] transition-colors">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                    </a>
                    <a href="https://www.instagram.com/expresspeek?igsh=bmwwbWNlc2Z2dTc2" target="_blank" rel="noopener noreferrer" aria-label="<?php echo e($isBn ? 'ইনস্টাগ্রামে এক্সপ্রেসপিক' : 'Express Peek on Instagram'); ?>"
                       class="w-8 h-8 rounded border border-white/15 bg-white/5 flex items-center justify-center text-slate-300 hover:bg-white hover:text-[#061026] transition-colors">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                    </a>
                    <a href="https://wa.me/8801400659902" target="_blank" rel="noopener noreferrer" aria-label="<?php echo e($isBn ? 'হোয়াটসঅ্যাপে এক্সপ্রেসপিক' : 'Express Peek on WhatsApp'); ?>"
                       class="w-8 h-8 rounded border border-white/15 bg-white/5 flex items-center justify-center text-slate-300 hover:bg-emerald-500 hover:border-emerald-500 hover:text-white transition-colors">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 0C5.385 0 0 5.385 0 12.031c0 2.126.555 4.2 1.609 6.029L0 24l6.115-1.603a11.98 11.98 0 005.916 1.555h.005c6.645 0 12.031-5.386 12.031-12.032A12.01 12.01 0 0012.031 0zm6.99 17.001c-.292.823-1.712 1.573-2.371 1.671-.615.091-1.391.129-2.244-.143-.516-.164-1.18-.384-2.031-.751-3.575-1.544-5.908-5.146-6.087-5.384-.179-.238-1.454-1.934-1.454-3.688 0-1.755.92-2.617 1.246-2.974.326-.357.712-.446.949-.446.238 0 .475.002.683.012.219.011.513-.083.803.613.297.714 1.01 2.467 1.099 2.646.089.179.149.387.03.625-.119.238-.179.387-.357.595-.179.208-.375.465-.535.625-.179.178-.365.372-.157.729.208.357.926 1.528 1.989 2.476 1.367 1.219 2.52 1.597 2.877 1.776.357.179.565.149.773-.089.208-.238.892-1.041 1.13-1.398.238-.357.475-.297.802-.179.327.119 2.08.981 2.437 1.159.357.179.595.268.684.416.089.149.089.863-.203 1.686z"/></svg>
                    </a>
                    <a href="https://www.linkedin.com/company/143213970/" target="_blank" rel="noopener noreferrer" aria-label="<?php echo e($isBn ? 'লিঙ্কডইনে এক্সপ্রেসপিক' : 'Express Peek on LinkedIn'); ?>"
                       class="w-8 h-8 rounded border border-white/15 bg-white/5 flex items-center justify-center text-slate-300 hover:bg-white hover:text-[#061026] transition-colors">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    </a>
                </div>
            </div>

            
            <div class="lg:col-span-3">
                <h4 class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3.5"><?php echo e($isBn ? 'সেবাসমূহ' : 'Services'); ?></h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="<?php echo e($footerShipRoute); ?>" class="text-slate-300 hover:text-white transition-colors"><?php echo e($isBn ? 'পার্সেল পাঠান' : 'Ship Now'); ?></a></li>
                    <li><a href="<?php echo e(route('quote')); ?>" class="text-slate-300 hover:text-white transition-colors"><?php echo e($isBn ? 'ডেলিভারি খরচ জানুন' : 'Check Delivery Cost'); ?></a></li>
                    <li><a href="<?php echo e(route('track')); ?>" class="text-slate-300 hover:text-white transition-colors"><?php echo e($isBn ? 'পার্সেল ট্র্যাক করুন' : 'Track Shipment'); ?></a></li>
                    <li><a href="<?php echo e(route('sourcing.create')); ?>" class="text-amber-400 hover:text-amber-300 transition-colors"><?php echo e($isBn ? 'বাংলাদেশ থেকে কেনাকাটা' : 'Shop from Bangladesh'); ?></a></li>
                    <li><a href="<?php echo e(route('business.index')); ?>" class="text-slate-300 hover:text-white transition-colors"><?php echo e($isBn ? 'ব্যবসায়িক কুরিয়ার সেবা' : 'ExpressPeek for Business'); ?></a></li>
                    <li><a href="<?php echo e(route('volumetric-weight-calculator')); ?>" class="text-slate-300 hover:text-white transition-colors"><?php echo e($isBn ? 'ওজন ক্যালকুলেটর' : 'Weight Calculator'); ?></a></li>
                </ul>
            </div>

            
            <div class="lg:col-span-2">
                <h4 class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3.5"><?php echo e($isBn ? 'সহায়তা' : 'Support'); ?></h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="<?php echo e(route('help')); ?>" class="text-slate-300 hover:text-white transition-colors"><?php echo e($isBn ? 'হেল্প সেন্টার' : 'Help Center'); ?></a></li>
                    <li><a href="<?php echo e(route('customer-service')); ?>" class="text-slate-300 hover:text-white transition-colors"><?php echo e($isBn ? 'গ্রাহক সেবা' : 'Customer Service'); ?></a></li>
                    <li><a href="<?php echo e(route('terms')); ?>" class="text-slate-300 hover:text-white transition-colors"><?php echo e($isBn ? 'সেবার শর্তাবলী' : 'Terms of Service'); ?></a></li>
                    <li><a href="<?php echo e(route('privacy')); ?>" class="text-slate-300 hover:text-white transition-colors"><?php echo e($isBn ? 'গোপনীয়তা নীতি' : 'Privacy Policy'); ?></a></li>
                </ul>
            </div>

            
            <div class="lg:col-span-3">
                <h4 class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-3.5"><?php echo e($isBn ? 'ঢাকা অফিস' : 'Dhaka Office'); ?></h4>
                <p class="text-sm text-slate-400 leading-relaxed mb-3">
                    <?php echo e($isBn ? '৬২-৬৩ সেনা কল্যাণ বিজনেস সেন্টার, মতিঝিল রোড, ঢাকা' : '62-63 Shena Kollayn Business Centre, Motijheel Rd, Dhaka'); ?>

                </p>
                <div class="flex flex-wrap items-center gap-4 text-sm">
                    <a href="tel:+8801400659902" class="text-white hover:text-[#93B8FF] font-semibold ep-tabular transition-colors">+880 1400-659902</a>
                    <a href="https://wa.me/8801400659902" target="_blank" rel="noopener noreferrer" class="text-emerald-400 hover:text-emerald-300 font-medium transition-colors"><?php echo e($isBn ? 'হোয়াটসঅ্যাপ' : 'WhatsApp'); ?></a>
                </div>
            </div>
        </div>

        
        <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400">
            <p><?php echo e($isBn ? '© ' . date('Y') . ' এক্সপ্রেসপিক লজিস্টিকস। সর্বস্বত্ব সংরক্ষিত।' : '© ' . date('Y') . ' ExpressPeek Logistics. All rights reserved.'); ?></p>
            <div class="flex items-center gap-5">
                <a href="<?php echo e(route('terms')); ?>" class="hover:text-white transition-colors"><?php echo e($isBn ? 'শর্তাবলী' : 'Terms'); ?></a>
                <a href="<?php echo e(route('privacy')); ?>" class="hover:text-white transition-colors"><?php echo e($isBn ? 'গোপনীয়তা' : 'Privacy'); ?></a>
                <a href="<?php echo e(route('customer-service')); ?>" class="hover:text-white transition-colors"><?php echo e($isBn ? 'যোগাযোগ' : 'Contact'); ?></a>
            </div>
        </div>
    </div>
</footer>
<?php /**PATH D:\projects\expresspeek_app\expresspeek_app\resources\views/partials/footer.blade.php ENDPATH**/ ?>