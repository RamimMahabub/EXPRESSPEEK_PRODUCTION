@extends('layouts.customer')
@php $isBn = app()->getLocale() === 'bn'; @endphp

@section('seo_title', $isBn ? 'হেল্প সেন্টার ও সাধারণ জিজ্ঞাসা | এক্সপ্রেসপিক' : 'Help Center & FAQ | ExpressPeek Bangladesh Shipping Support')
@section('seo_description', $isBn ? 'বাংলাদেশ থেকে বিদেশে পার্সেল পাঠানো, ট্র্যাকিং, কাস্টমস নিয়ম ও কেনাকাটা সেবা সম্পর্কে সাধারণ প্রশ্নের উত্তর।' : 'Find answers to frequently asked questions about shipping from Bangladesh, tracking parcels, customs rules, sourcing products, and getting quotes. ExpressPeek help center.')

@section('content')
<main class="min-h-screen bg-slate-50">
    <section class="bg-[#061026] text-white border-b border-white/10">
        <div class="ep-container py-10">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white mb-2">{{ $isBn ? 'হেল্প সেন্টার' : 'Help Center' }}</h1>
            <p class="text-slate-300 text-sm sm:text-base max-w-xl">{{ $isBn ? 'পার্সেল পাঠানো, ট্র্যাকিং, খরচ এবং বাংলাদেশ থেকে কেনাকাটা সম্পর্কে সাধারণ প্রশ্নের উত্তর।' : 'Quick answers about shipping, tracking, rates, and shopping from Bangladesh.' }}</p>
        </div>
    </section>

    <section class="max-w-4xl mx-auto px-6 py-14">
        <h2 class="text-xl sm:text-2xl font-bold text-[#0B1A3B] mb-6">{{ $isBn ? 'সাধারণ জিজ্ঞাসা' : 'Frequently Asked Questions' }}</h2>

        @php
            $faqItems = $isBn ? [
                ['q' => 'বাংলাদেশ থেকে বিদেশে পার্সেল পাঠাব কীভাবে?', 'a' => 'এক্সপ্রেসপিকে একটি ফ্রি অ্যাকাউন্ট খুলুন, আপনার পার্সেলের গন্তব্য, ওজন ও ধরন দিন, বিভিন্ন কুরিয়ারের খরচ তুলনা করুন এবং বুকিং করুন। আমরা ঢাকা, সিলেট ও চট্টগ্রাম থেকে পিকআপ নিয়ে ২২০+ দেশে পৌঁছে দিই।'],
                ['q' => 'বাংলাদেশ থেকে পার্সেল পাঠানোর খরচ কত?', 'a' => 'খরচ গন্তব্য দেশ, ওজন এবং পার্সেলের ধরন (ডকুমেন্ট বা নন-ডকুমেন্ট) অনুযায়ী নির্ধারিত হয়। আমাদের <a href="' . route('quote') . '" class="text-[#1652C5] font-semibold hover:underline">ডেলিভারি খরচ ক্যালকুলেটর</a> ব্যবহার করে কয়েক সেকেন্ডেই লাইভ রেট দেখে নিন।'],
                ['q' => 'পার্সেল পৌঁছাতে কতদিন সময় লাগে?', 'a' => 'গন্তব্য অনুযায়ী সময় ভিন্ন হয়: যুক্তরাজ্য/যুক্তরাষ্ট্র/কানাডা ৫–৮ কর্মদিবস, মধ্যপ্রাচ্য (ইউএই, সৌদি আরব) ৪–৬ কর্মদিবস এবং অস্ট্রেলিয়া/ইউরোপ ৬–১০ কর্মদিবস। আমাদের <a href="' . route('track') . '" class="text-[#1652C5] font-semibold hover:underline">ট্র্যাকিং পেজে</a> রিয়েল-টাইম আপডেট দেখতে পারবেন।'],
                ['q' => 'বাংলাদেশ থেকে কী কী পণ্য পাঠানো যায়?', 'a' => 'ডকুমেন্ট, পোশাক, টেক্সটাইল, শুকনো খাবার, হস্তশিল্প, ইলেকট্রনিক্স ও বাণিজ্যিক স্যাম্পলসহ অধিকাংশ বৈধ পণ্য পাঠানো যায়। মাদক, আগ্নেয়াস্ত্র, বিপজ্জনক রাসায়নিক ও পচনশীল খাবার নিষিদ্ধ।'],
                ['q' => '“বাংলাদেশ থেকে কেনাকাটা” সেবাটি কীভাবে কাজ করে?', 'a' => 'আপনি বিদেশে বসে বাংলাদেশের যেকোনো দোকান বা অনলাইন থেকে পণ্য কিনতে চাইলে <a href="' . route('sourcing.create') . '" class="text-[#1652C5] font-semibold hover:underline">কেনাকাটার অনুরোধ পাঠান</a>। আমরা হোয়াটসঅ্যাপে মোট খরচ জানাব এবং আপনার অনুমোদনের পর পণ্য কিনে আপনার ঠিকানায় পৌঁছে দেব।'],
                ['q' => 'আমার পার্সেল কীভাবে ট্র্যাক করব?', 'a' => 'আমাদের <a href="' . route('track') . '" class="text-[#1652C5] font-semibold hover:underline">ট্র্যাকিং পেজে</a> আপনার ট্র্যাকিং নম্বর লিখুন। কোনো অ্যাকাউন্ট ছাড়াই লাইভ অবস্থান ও ডেলিভারি আপডেট দেখতে পারবেন।'],
                ['q' => 'আপনারা কি বাসা বা অফিস থেকে পিকআপ করেন?', 'a' => 'হ্যাঁ! আমরা ঢাকা (মতিঝিল, গুলশান, ধানমন্ডি, উত্তরা সহ), সিলেট ও চট্টগ্রামে পিকআপ সেবা দিই। চাইলে সরাসরি আমাদের মতিঝিল অফিসেও পার্সেল জমা দিতে পারেন।'],
                ['q' => 'পেমেন্ট করার মাধ্যমগুলো কী কী?', 'a' => 'আমরা নগদ, মোবাইল ব্যাংকিং (বিকাশ, নগদ) এবং ব্যাংক ট্রান্সফার গ্রহণ করি। পিকআপের আগে পেমেন্ট সম্পন্ন করতে হয়।'],
            ] : [
                ['q' => 'How do I ship a parcel from Bangladesh?', 'a' => 'Create a free account on ExpressPeek, enter your package details (destination, weight, type), compare carrier rates, and book your shipment. We handle pickup from your location in Dhaka, Sylhet, or Chittagong and deliver to 220+ countries worldwide.'],
                ['q' => 'What are your shipping rates from Bangladesh?', 'a' => 'Rates depend on the destination country, package weight, and shipment type (document or non-document). Use our <a href="' . route('quote') . '" class="text-[#1652C5] font-semibold hover:underline">instant delivery cost calculator</a> to compare rates from multiple carriers in seconds.'],
                ['q' => 'How long does shipping from Bangladesh take?', 'a' => 'Transit times vary by destination: UK/USA/Canada: 5-8 business days, Middle East (UAE, Saudi Arabia): 4-6 business days, Australia/Europe: 6-10 business days. Track your shipment in real-time on our <a href="' . route('track') . '" class="text-[#1652C5] font-semibold hover:underline">tracking page</a>.'],
                ['q' => 'What items can I ship from Bangladesh?', 'a' => 'You can ship most legal goods including documents, clothing, textiles, dry foods, handicrafts, electronics, and commercial samples. Prohibited items include narcotics, firearms, hazardous chemicals, and perishable food.'],
                ['q' => 'How does the "Shop from Bangladesh" sourcing service work?', 'a' => 'If you live abroad and want products from Bangladesh, simply <a href="' . route('sourcing.create') . '" class="text-[#1652C5] font-semibold hover:underline">submit a shopping request</a>. We confirm the total cost on WhatsApp, purchase the items, and ship them to your door.'],
                ['q' => 'How do I track my shipment?', 'a' => 'Enter your ExpressPeek tracking number on our <a href="' . route('track') . '" class="text-[#1652C5] font-semibold hover:underline">tracking page</a> to see live status updates and delivery milestones. No account required.'],
                ['q' => 'Do you offer pickup from my location in Bangladesh?', 'a' => 'Yes! We offer pickup services in Dhaka (including Motijheel, Gulshan, Dhanmondi, Uttara), Sylhet, and Chittagong, or you can drop off at our Motijheel office.'],
                ['q' => 'What payment methods do you accept?', 'a' => 'We accept cash, mobile banking (bKash, Nagad), and bank transfer. Payment is required before shipment pickup.'],
            ];
        @endphp

        <div x-data="{ open: null }" class="space-y-3">
            @foreach($faqItems as $i => $faq)
            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden" id="faq-{{ $i }}">
                <button @click="open = open === {{ $i }} ? null : {{ $i }}" class="w-full flex items-center justify-between p-5 text-left group cursor-pointer">
                    <h3 class="font-semibold text-[#0B1A3B] text-base pr-4 group-hover:text-[#1652C5] transition-colors">{{ $faq['q'] }}</h3>
                    <svg class="w-5 h-5 text-slate-400 shrink-0 transition-transform duration-200" :class="open === {{ $i }} ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open === {{ $i }}" x-collapse x-cloak class="px-5 pb-5">
                    <p class="text-slate-600 text-sm leading-relaxed">{!! $faq['a'] !!}</p>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    <section class="max-w-4xl mx-auto px-6 pb-16">
        <div class="bg-[#0B1A3B] rounded-2xl p-8 text-center">
            <h2 class="text-xl sm:text-2xl font-bold text-white mb-2">{{ $isBn ? 'আরও সাহায্য প্রয়োজন?' : 'Still Need Help?' }}</h2>
            <p class="text-slate-300 max-w-md mx-auto mb-6 text-sm">{{ $isBn ? 'যেকোনো সময় হোয়াটসঅ্যাপ বা ফোনে আমাদের ঢাকা সাপোর্ট টিমের সাথে যোগাযোগ করুন।' : 'Reach our Dhaka support team anytime on WhatsApp or phone.' }}</p>
            <div class="flex flex-wrap items-center justify-center gap-3">
                <a href="https://wa.me/8801400659902" target="_blank" rel="noopener noreferrer"
                   class="ep-btn ep-btn-primary px-5 py-2.5 text-sm">
                    {{ $isBn ? 'হোয়াটসঅ্যাপে যোগাযোগ করুন' : 'Chat on WhatsApp' }}
                </a>
                <a href="tel:+8801400659902"
                   class="ep-btn ep-btn-outline-light px-5 py-2.5 text-sm">
                    {{ $isBn ? 'কল করুন +880 1400-659902' : 'Call +880 1400-659902' }}
                </a>
            </div>
        </div>
    </section>
</main>
@endsection
