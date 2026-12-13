@php
    $isBn = app()->getLocale() === 'bn';
    $navShipRoute = auth()->check()
        ? route(auth()->user()->shipmentCreateRouteName())
        : route('shipment.guest.create');
@endphp

{{-- ===== MINIMALISTIC STICKY NAVIGATION ===== --}}
<header x-data="{ mobileMenuOpen: false }" class="bg-white/95 backdrop-blur-md sticky top-0 z-50 border-b border-slate-200/80">
    <div class="ep-container h-16 flex items-center justify-between gap-4">

        {{-- Brand Logo --}}
        <a href="{{ route('home') }}" class="flex items-center shrink-0 focus:outline-none" aria-label="{{ $isBn ? 'এক্সপ্রেসপিক হোম' : 'Express Peek Home' }}">
            <img src="/images/express-peek-logo.webp" alt="Express Peek" class="h-9 sm:h-10 w-auto">
        </a>

        {{-- Clean Primary Navigation (Desktop) --}}
        <nav class="hidden lg:flex items-center gap-1" aria-label="{{ $isBn ? 'মূল নেভিগেশন' : 'Main navigation' }}">
            <a href="{{ route('home') }}"
               class="px-3.5 py-2 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('home', 'bn.home') ? 'text-[#1652C5] bg-[#EFF5FF]' : 'text-slate-600 hover:text-[#0B1A3B] hover:bg-slate-50' }}">
                {{ $isBn ? 'হোম' : 'Home' }}
            </a>

            <a href="{{ route('track') }}"
               class="px-3.5 py-2 rounded-md text-sm font-medium whitespace-nowrap transition-colors {{ request()->routeIs('track', 'bn.track') ? 'text-[#1652C5] bg-[#EFF5FF]' : 'text-slate-600 hover:text-[#0B1A3B] hover:bg-slate-50' }}">
                {{ $isBn ? 'পার্সেল ট্র্যাক করুন' : 'Track Shipment' }}
            </a>

            <a href="{{ route('quote') }}"
               class="px-3.5 py-2 rounded-md text-sm font-medium whitespace-nowrap transition-colors {{ request()->routeIs('quote', 'bn.quote') ? 'text-[#1652C5] bg-[#EFF5FF]' : 'text-slate-600 hover:text-[#0B1A3B] hover:bg-slate-50' }}">
                {{ $isBn ? 'খরচ জানুন' : 'Check Delivery Cost' }}
            </a>

            <a href="{{ $navShipRoute }}"
               class="px-3.5 py-2 rounded-md text-sm font-medium whitespace-nowrap transition-colors {{ request()->routeIs('shipment.*', '*.shipments.create') ? 'text-[#1652C5] bg-[#EFF5FF]' : 'text-slate-600 hover:text-[#0B1A3B] hover:bg-slate-50' }}">
                {{ $isBn ? 'পার্সেল পাঠান' : 'Ship Now' }}
            </a>

            <a href="{{ route('sourcing.create') }}"
               class="px-3.5 py-2 rounded-md text-sm font-medium whitespace-nowrap transition-colors {{ request()->routeIs('sourcing.*', 'bn.sourcing.create') ? 'text-[#C2610C] bg-[#FFF8EE]' : 'text-slate-600 hover:text-[#C2610C] hover:bg-[#FFF8EE]/60' }}">
                {{ $isBn ? 'বাংলাদেশ থেকে কেনাকাটা' : 'Shop from Bangladesh' }}
            </a>

            <a href="{{ route('help') }}"
               class="px-3.5 py-2 rounded-md text-sm font-medium whitespace-nowrap transition-colors {{ request()->routeIs('help', 'bn.help', 'customer-service', 'bn.customer-service') ? 'text-[#1652C5] bg-[#EFF5FF]' : 'text-slate-600 hover:text-[#0B1A3B] hover:bg-slate-50' }}">
                {{ $isBn ? 'সহায়তা' : 'Help' }}
            </a>
        </nav>

        {{-- Right Actions: Language Switcher + Account / Sign In + Mobile Menu --}}
        <div class="flex items-center gap-2.5 shrink-0">
            <x-language-switcher variant="compact" />

            @auth
                <div class="relative hidden lg:block" x-data="{ open: false, timer: null }" @mouseenter="clearTimeout(timer); open = true" @mouseleave="timer = setTimeout(() => open = false, 150)">
                    <button type="button" @click="open = !open"
                            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-md border border-slate-200 bg-slate-50 hover:border-slate-300 transition-colors text-sm font-medium text-[#0B1A3B] cursor-pointer">
                        @if(auth()->user()->avatarUrl())
                            <img src="{{ auth()->user()->avatarUrl() }}" alt="{{ auth()->user()->name }}" class="w-6 h-6 rounded-full object-cover">
                        @else
                            <span class="w-6 h-6 rounded-full bg-[#0B1A3B] flex items-center justify-center text-white text-xs font-bold select-none">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        @endif
                        <span class="max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="open" x-cloak
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="opacity-0 translate-y-1"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         class="absolute right-0 top-full mt-1.5 w-52 bg-white border border-slate-200 rounded-lg shadow-lg py-1.5 z-50">
                        <div class="px-3.5 py-2 border-b border-slate-100">
                            <p class="text-xs font-semibold text-[#0B1A3B] truncate">{{ auth()->user()->name }}</p>
                            <p class="text-[11px] text-slate-500 mt-0.5 truncate">{{ auth()->user()->email }}</p>
                        </div>
                        @if(auth()->user()->primaryRoleName() === 'customer')
                            <a href="{{ route('customer.dashboard') }}" class="block px-3.5 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-[#1652C5]">{{ $isBn ? 'ড্যাশবোর্ড' : 'Dashboard' }}</a>
                            <a href="{{ route('customer.shipments.index') }}" class="block px-3.5 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-[#1652C5]">{{ $isBn ? 'আমার পার্সেলসমূহ' : 'My Shipments' }}</a>
                        @endif
                        @if(auth()->user()->primaryRoleName() === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="block px-3.5 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-[#1652C5]">{{ $isBn ? 'অ্যাডমিন প্যানেল' : 'Admin Panel' }}</a>
                        @endif
                        @if(auth()->user()->primaryRoleName() === 'agent')
                            <a href="{{ route('agent.dashboard') }}" class="block px-3.5 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-[#1652C5]">{{ $isBn ? 'এজেন্ট প্যানেল' : 'Agent Panel' }}</a>
                        @endif
                        <a href="{{ route('profile.edit') }}" class="block px-3.5 py-2 text-sm text-slate-700 hover:bg-slate-50 hover:text-[#1652C5]">{{ $isBn ? 'প্রোফাইল সেটিংস' : 'Profile Settings' }}</a>
                        <div class="border-t border-slate-100 mt-1 pt-1">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-3.5 py-2 text-sm font-medium text-red-600 hover:bg-red-50 transition-colors cursor-pointer">
                                    {{ $isBn ? 'লগ আউট' : 'Sign Out' }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="hidden lg:inline-flex items-center justify-center px-4 py-2 rounded-md bg-[#0B1A3B] hover:bg-[#162B5A] text-white text-sm font-semibold transition-colors">
                    {{ $isBn ? 'লগইন' : 'Sign In' }}
                </a>
            @endauth

            {{-- Mobile Menu Button --}}
            <button type="button" @click="mobileMenuOpen = !mobileMenuOpen"
                    class="lg:hidden p-2 -mr-2 text-[#0B1A3B] hover:bg-slate-100 rounded-md transition-colors focus:outline-none"
                    aria-label="{{ $isBn ? 'মেনু খুলুন বা বন্ধ করুন' : 'Toggle navigation menu' }}" :aria-expanded="mobileMenuOpen.toString()">
                <svg x-show="!mobileMenuOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                <svg x-show="mobileMenuOpen" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    </div>

    {{-- Mobile Drawer --}}
    <div x-show="mobileMenuOpen" x-cloak
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         class="lg:hidden border-t border-slate-200 bg-white absolute left-0 right-0 shadow-lg z-50 max-h-[calc(100vh-64px)] overflow-y-auto">
        <div class="ep-container py-4 space-y-1">
            <a href="{{ route('home') }}" class="block px-3 py-2.5 text-sm font-medium rounded-md {{ request()->routeIs('home', 'bn.home') ? 'bg-[#EFF5FF] text-[#1652C5]' : 'text-[#0B1A3B] hover:bg-slate-50' }}">{{ $isBn ? 'হোম' : 'Home' }}</a>
            <a href="{{ route('track') }}" class="block px-3 py-2.5 text-sm font-medium rounded-md {{ request()->routeIs('track', 'bn.track') ? 'bg-[#EFF5FF] text-[#1652C5]' : 'text-[#0B1A3B] hover:bg-slate-50' }}">{{ $isBn ? 'পার্সেল ট্র্যাক করুন' : 'Track Shipment' }}</a>
            <a href="{{ route('quote') }}" class="block px-3 py-2.5 text-sm font-medium rounded-md {{ request()->routeIs('quote', 'bn.quote') ? 'bg-[#EFF5FF] text-[#1652C5]' : 'text-[#0B1A3B] hover:bg-slate-50' }}">{{ $isBn ? 'ডেলিভারি খরচ জানুন' : 'Check Delivery Cost' }}</a>
            <a href="{{ $navShipRoute }}" class="block px-3 py-2.5 text-sm font-medium text-[#0B1A3B] hover:bg-slate-50 rounded-md">{{ $isBn ? 'পার্সেল পাঠান' : 'Ship Now' }}</a>
            <a href="{{ route('sourcing.create') }}" class="block px-3 py-2.5 text-sm font-medium rounded-md {{ request()->routeIs('sourcing.*', 'bn.sourcing.create') ? 'bg-[#FFF8EE] text-[#C2610C]' : 'text-[#C2610C] hover:bg-[#FFF8EE]' }}">{{ $isBn ? 'বাংলাদেশ থেকে কেনাকাটা' : 'Shop from Bangladesh' }}</a>
            <a href="{{ route('business.index') }}" class="block px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50 rounded-md">{{ $isBn ? 'ব্যবসায়িক কুরিয়ার সেবা' : 'ExpressPeek for Business' }}</a>
            <a href="{{ route('help') }}" class="block px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50 rounded-md">{{ $isBn ? 'হেল্প সেন্টার' : 'Help Center' }}</a>
            <a href="{{ route('customer-service') }}" class="block px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50 rounded-md">{{ $isBn ? 'গ্রাহক সেবা' : 'Customer Service' }}</a>

            <div class="border-t border-slate-100 pt-3 mt-3">
                @auth
                    <div class="px-3 py-2 mb-2 bg-slate-50 rounded-md">
                        <p class="text-sm font-semibold text-[#0B1A3B]">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-500">{{ auth()->user()->email }}</p>
                    </div>
                    @if(auth()->user()->primaryRoleName() === 'customer')
                        <a href="{{ route('customer.dashboard') }}" class="block px-3 py-2 text-sm font-medium text-[#0B1A3B] hover:bg-slate-50 rounded-md">{{ $isBn ? 'ড্যাশবোর্ড' : 'Dashboard' }}</a>
                        <a href="{{ route('customer.shipments.index') }}" class="block px-3 py-2 text-sm font-medium text-[#0B1A3B] hover:bg-slate-50 rounded-md">{{ $isBn ? 'আমার পার্সেলসমূহ' : 'My Shipments' }}</a>
                    @elseif(auth()->user()->primaryRoleName() === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 text-sm font-medium text-[#0B1A3B] hover:bg-slate-50 rounded-md">{{ $isBn ? 'অ্যাডমিন প্যানেল' : 'Admin Panel' }}</a>
                    @elseif(auth()->user()->primaryRoleName() === 'agent')
                        <a href="{{ route('agent.dashboard') }}" class="block px-3 py-2 text-sm font-medium text-[#0B1A3B] hover:bg-slate-50 rounded-md">{{ $isBn ? 'এজেন্ট প্যানেল' : 'Agent Panel' }}</a>
                    @endif
                    <a href="{{ route('profile.edit') }}" class="block px-3 py-2 text-sm text-slate-600 hover:bg-slate-50 rounded-md">{{ $isBn ? 'প্রোফাইল সেটিংস' : 'Profile Settings' }}</a>
                    <form method="POST" action="{{ route('logout') }}" class="mt-1">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50 rounded-md">{{ $isBn ? 'লগ আউট' : 'Sign Out' }}</button>
                    </form>
                @else
                    <div class="grid grid-cols-2 gap-2.5 pt-1">
                        <a href="{{ route('login') }}" class="ep-btn ep-btn-navy text-center py-2.5 text-sm">{{ $isBn ? 'লগইন' : 'Sign In' }}</a>
                        <a href="{{ route('register') }}" class="ep-btn ep-btn-outline text-center py-2.5 text-sm">{{ $isBn ? 'অ্যাকাউন্ট খুলুন' : 'Create Account' }}</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</header>
