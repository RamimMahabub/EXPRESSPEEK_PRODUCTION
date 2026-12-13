<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="ep-public">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Dynamic SEO Meta Tags --}}
    <title>@yield('seo_title', 'ExpressPeek | International Courier & Cargo from Bangladesh to 220+ Countries')</title>
    <meta name="description" content="@yield('seo_description', 'Ship parcels, documents, and cargo from Bangladesh to the USA, UK, Canada & 220+ countries. Trusted courier service for Bangladeshi expats and businesses. Get an instant quote.')">
    <meta name="robots" content="@yield('robots', 'index, follow')">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    {{-- Open Graph --}}
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('seo_title', 'ExpressPeek | International Courier & Cargo from Bangladesh to 220+ Countries')">
    <meta property="og:description" content="@yield('seo_description', 'Ship parcels, documents, and cargo from Bangladesh to the USA, UK, Canada & 220+ countries. Trusted courier service for Bangladeshi expats and businesses.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="ExpressPeek">
    <meta property="og:locale" content="{{ app()->getLocale() === 'bn' ? 'bn_BD' : 'en_US' }}">
    <meta property="og:image" content="@yield('og_image', asset('images/express-peek-logo.webp'))">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('seo_title', 'ExpressPeek | International Courier & Cargo from Bangladesh to 220+ Countries')">
    <meta name="twitter:description" content="@yield('seo_description', 'Ship parcels, documents, and cargo from Bangladesh to the USA, UK, Canada & 220+ countries.')">

    {{-- Geo Meta Tags for Bangladesh --}}
    <meta name="geo.region" content="BD">
    <meta name="geo.placename" content="Dhaka">
    <meta name="geo.position" content="23.7276;90.4178">
    <meta name="ICBM" content="23.7276, 90.4178">

    {{-- hreflang for multilingual SEO --}}
    @hasSection('hreflang')
        @yield('hreflang')
    @else
        <link rel="alternate" hreflang="en" href="{{ url()->current() }}">
        <link rel="alternate" hreflang="x-default" href="{{ url()->current() }}">
    @endif

    @stack('seo')

    @include('partials.favicon')

    {{-- Typography: Plus Jakarta Sans + Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('head')
    @include('partials.locale-fonts')
    @include('partials.meta-pixel')
</head>
<body class="bg-white text-[#0B1A3B] antialiased selection:bg-[#1652C5]/15 selection:text-[#0B1A3B]">

{{-- ===== MAIN HEADER ===== --}}
@include('partials.header')

{{-- Page Content --}}
<main>
    @yield('content')
</main>

{{-- ===== FOOTER ===== --}}
@include('partials.footer')

@stack('scripts')
@include('components.quote-modal')

{{-- Schema.org Structured Data --}}
@include('partials.schema')
@stack('schema')
</body>
</html>
