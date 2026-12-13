@extends('layouts.customer')
@php $isBn = app()->getLocale() === 'bn'; @endphp

@section('seo_title', $isBn ? 'ব্যবসায়িক কুরিয়ার সেবা | এক্সপ্রেসপিক' : 'ExpressPeek for Business | Corporate Courier Services')
@section('seo_description', $isBn ? 'নিয়মিত রপ্তানি ও ব্যবসায়িক চালানের জন্য এক্সপ্রেসপিক কর্পোরেট অ্যাকাউন্টের আবেদন করুন।' : 'Apply for an ExpressPeek corporate shipping account. Get discounted volume rates, priority support, and dedicated account management.')

@section('content')
<section class="bg-[#061026] text-white border-b border-white/10">
    <div class="ep-container py-10">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-white leading-tight mb-2">
            {{ $isBn ? 'ব্যবসায়িক কুরিয়ার সেবা' : 'ExpressPeek for Business' }}
        </h1>
        <p class="text-slate-300 text-sm sm:text-base max-w-xl">
            {{ $isBn ? 'নিয়মিত শিপমেন্ট ও ব্যবসায়িক রপ্তানির জন্য বিশেষ কর্পোরেট রেট ও ডেডিকেটেড সাপোর্ট।' : 'Discounted volume rates and dedicated logistics support for regular shippers.' }}
        </p>
    </div>
</section>

<section class="bg-slate-50 py-12">
    <div class="ep-container grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        {{-- Left: Simple Benefits --}}
        <div class="lg:col-span-4 space-y-4">
            <div class="bg-white rounded-xl p-6 border border-slate-200 space-y-5">
                <h2 class="text-base font-bold text-[#0B1A3B]">{{ $isBn ? 'ব্যবসায়িক সুবিধাসমূহ' : 'Business Benefits' }}</h2>
                <div>
                    <h3 class="text-sm font-semibold text-[#0B1A3B]">{{ $isBn ? 'বিশেষ কর্পোরেট রেট' : 'Discounted Corporate Rates' }}</h3>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">{{ $isBn ? 'প্রতিটি আন্তর্জাতিক চালানে পরিমাণ অনুযায়ী সাশ্রয়ী রেট।' : 'Volume-based pricing on every international shipment.' }}</p>
                </div>
                <div class="border-t border-slate-100 pt-4">
                    <h3 class="text-sm font-semibold text-[#0B1A3B]">{{ $isBn ? 'ডেডিকেটেড অ্যাকাউন্ট ম্যানেজার' : 'Dedicated Account Manager' }}</h3>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">{{ $isBn ? 'পিকআপ, কাস্টমস ও বিলিংয়ের জন্য অগ্রাধিকারমূলক সহায়তা।' : 'Priority assistance for pickups, customs, and billing.' }}</p>
                </div>
                <div class="border-t border-slate-100 pt-4">
                    <h3 class="text-sm font-semibold text-[#0B1A3B]">{{ $isBn ? 'বাল্ক শিপিং সহায়তা' : 'Bulk Shipping Support' }}</h3>
                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">{{ $isBn ? 'নিয়মিত বাণিজ্যিক রপ্তানির জন্য সহজ ও ঝামেলামুক্ত প্রক্রিয়া।' : 'Simplified workflow for regular commercial exports.' }}</p>
                </div>
            </div>

            <div class="bg-white rounded-xl p-6 border border-slate-200">
                <h3 class="text-sm font-bold text-[#0B1A3B] mb-1">{{ $isBn ? 'তাৎক্ষণিক সহায়তা প্রয়োজন?' : 'Need immediate assistance?' }}</h3>
                <p class="text-xs text-slate-500 mb-4">{{ $isBn ? 'সরাসরি আমাদের ঢাকা টিমের সাথে কথা বলুন।' : 'Talk directly with our Dhaka team.' }}</p>
                <a href="{{ route('customer-service') }}" class="ep-btn ep-btn-outline text-xs py-2 px-4">
                    {{ $isBn ? 'যোগাযোগ করুন' : 'Contact Sales' }}
                </a>
            </div>
        </div>

        {{-- Right: Application Form --}}
        <div class="lg:col-span-8">
            <div class="bg-white rounded-xl p-6 sm:p-8 border border-slate-200">
                @if(session('success'))
                    <div class="mb-6 bg-emerald-50 border border-emerald-200 rounded-lg p-4 text-sm text-emerald-800">
                        <strong class="block font-semibold">{{ $isBn ? 'আবেদন গৃহীত হয়েছে!' : 'Application Received!' }}</strong>
                        <span class="mt-0.5 block">{{ session('success') }}</span>
                    </div>
                @endif

                <div class="mb-6">
                    <h2 class="text-xl font-bold text-[#0B1A3B]">{{ $isBn ? 'ব্যবসায়িক অ্যাকাউন্টের জন্য আবেদন করুন' : 'Apply for a Business Account' }}</h2>
                    <p class="text-slate-500 text-sm mt-1">{{ $isBn ? 'আমাদের টিম ২৪ ঘণ্টার মধ্যে আপনার সাথে যোগাযোগ করবে।' : 'Our team will contact you within 24 hours.' }}</p>
                </div>

                <form action="{{ route('business.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="ep-label">{{ $isBn ? 'মালিকের নাম' : 'Name (Proprietor)' }} <span class="text-red-500">*</span></label>
                            <input type="text" name="proprietor_name" required value="{{ old('proprietor_name') }}" class="ep-input">
                            @error('proprietor_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="ep-label">{{ $isBn ? 'জাতীয় পরিচয়পত্র নম্বর (এনআইডি)' : 'NID No (Proprietor)' }} <span class="text-red-500">*</span></label>
                            <input type="text" name="nid_no" required value="{{ old('nid_no') }}" class="ep-input">
                            @error('nid_no') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="ep-label">{{ $isBn ? 'প্রতিষ্ঠানের নাম' : 'Name (Company)' }} <span class="text-red-500">*</span></label>
                            <input type="text" name="company_name" required value="{{ old('company_name') }}" class="ep-input">
                            @error('company_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="ep-label">{{ $isBn ? 'ট্রেড লাইসেন্স নম্বর (ঐচ্ছিক)' : 'Trade License (Optional)' }}</label>
                            <input type="text" name="trade_license" value="{{ old('trade_license') }}" placeholder="{{ $isBn ? 'ঐচ্ছিক' : 'Optional' }}" class="ep-input">
                            @error('trade_license') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="ep-label">{{ $isBn ? 'ঠিকানা' : 'Address' }} <span class="text-red-500">*</span></label>
                            <textarea name="address" rows="3" required class="ep-input">{{ old('address') }}</textarea>
                            @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="ep-label">{{ $isBn ? 'মোবাইল নম্বর' : 'Mobile No' }} <span class="text-red-500">*</span></label>
                            <input type="text" name="mobile_no" required value="{{ old('mobile_no') }}" class="ep-input">
                            @error('mobile_no') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="ep-label">{{ $isBn ? 'ইমেইল' : 'Email' }} <span class="text-red-500">*</span></label>
                            <input type="email" name="email" required value="{{ old('email') }}" class="ep-input">
                            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="ep-btn ep-btn-primary w-full py-3 text-sm font-semibold">
                            {{ $isBn ? 'আবেদন জমা দিন' : 'Submit Business Application' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
