<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Find Your Dream Property in Somalia' }} - {{ config('app.name', 'Real Estate Platform') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Vite Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
    @livewireStyles
</head>
<body class="h-full flex flex-col antialiased text-slate-800 bg-slate-50" x-data="{ mobileMenu: false }">
    <!-- Top Announcement Bar -->
    <div class="bg-slate-900 text-slate-300 text-xs py-2 px-4 sm:px-8 flex items-center justify-between border-b border-slate-800">
        <div class="flex items-center gap-4">
            <span class="flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                <span>Somalia's Premier Real Estate Network</span>
            </span>
            <span class="hidden md:inline text-slate-600">&bull;</span>
            <span class="hidden md:inline">Mogadishu &bull; Hargeisa &bull; Garowe &bull; Kismayo</span>
        </div>
        <div class="flex items-center gap-4 text-xs font-semibold">
            <a href="tel:+252610000000" class="hover:text-white transition flex items-center gap-1">
                <svg class="w-3.5 h-3.5 text-blue-400" fill="currentColor" viewBox="0 0 20 20"><path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"/></svg>
                <span>+252 61 000 0000</span>
            </a>
            <span class="text-slate-600">|</span>
            @auth
                <a href="{{ route('admin.dashboard') }}" class="text-blue-400 hover:text-blue-300 font-bold">Staff Dashboard &rarr;</a>
            @else
                <a href="{{ route('login') }}" class="hover:text-white">Portal Sign In</a>
            @endauth
        </div>
    </div>

    <!-- Main Navigation Header -->
    <header class="bg-white/95 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-40 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 h-20 flex items-center justify-between">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-blue-600 to-indigo-600 flex items-center justify-center text-white shadow-md shadow-blue-500/20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <div>
                    <div class="font-extrabold text-xl tracking-tight text-slate-900 leading-none">REAL ESTATE</div>
                    <div class="text-[10px] uppercase font-bold tracking-widest text-blue-600 mt-1">Management & Marketplace</div>
                </div>
            </a>

            <!-- Desktop Links -->
            <nav class="hidden md:flex items-center gap-8 text-sm font-semibold text-slate-700">
                <a href="{{ route('home') }}" class="hover:text-blue-600 transition {{ request()->routeIs('home') ? 'text-blue-600 font-bold' : '' }}">Home</a>
                <a href="{{ route('properties.index') }}?purpose=for_rent" class="hover:text-blue-600 transition {{ request('purpose') === 'for_rent' ? 'text-blue-600 font-bold' : '' }}">For Rent</a>
                <a href="{{ route('properties.index') }}?purpose=for_sale" class="hover:text-blue-600 transition {{ request('purpose') === 'for_sale' ? 'text-blue-600 font-bold' : '' }}">For Sale</a>
                <a href="{{ route('properties.index') }}" class="hover:text-blue-600 transition {{ !request('purpose') && request()->routeIs('properties.index') ? 'text-blue-600 font-bold' : '' }}">All Properties</a>
                <a href="{{ route('contact') }}" class="hover:text-blue-600 transition {{ request()->routeIs('contact') ? 'text-blue-600 font-bold' : '' }}">Contact & Inquiries</a>
            </nav>

            <!-- Header Right Buttons -->
            <div class="hidden sm:flex items-center gap-3">
                <a href="https://wa.me/252610000000?text=Hello,%20I%20am%20interested%20in%20properties%20listed%20on%20your%20website" 
                   target="_blank" 
                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-50 text-emerald-700 hover:bg-emerald-100 font-bold text-xs transition border border-emerald-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>WhatsApp</span>
                </a>

                @auth
                    <a href="{{ route('admin.dashboard') }}" 
                       class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs rounded-xl shadow-sm transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" 
                       class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-md shadow-blue-500/20 transition">
                        Sign In
                    </a>
                @endauth
            </div>

            <!-- Mobile Hamburger -->
            <button @click="mobileMenu = !mobileMenu" class="md:hidden p-2 text-slate-700 hover:bg-slate-100 rounded-lg">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div x-cloak x-show="mobileMenu" @click.away="mobileMenu = false" class="md:hidden border-t border-slate-100 bg-white px-6 py-4 space-y-3">
            <a href="{{ route('home') }}" class="block font-semibold text-slate-800 py-1">Home</a>
            <a href="{{ route('properties.index') }}?purpose=for_rent" class="block font-semibold text-slate-800 py-1">Properties For Rent</a>
            <a href="{{ route('properties.index') }}?purpose=for_sale" class="block font-semibold text-slate-800 py-1">Properties For Sale</a>
            <a href="{{ route('properties.index') }}" class="block font-semibold text-slate-800 py-1">Browse All Listings</a>
            <a href="{{ route('contact') }}" class="block font-semibold text-slate-800 py-1">Contact Us</a>
            <div class="pt-3 border-t border-slate-100">
                <a href="{{ route('login') }}" class="block w-full py-2.5 text-center bg-blue-600 text-white font-bold text-sm rounded-xl">Portal Login</a>
            </div>
        </div>
    </header>

    <!-- Alerts Banner -->
    @if(session('success'))
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-8 mt-6">
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center gap-3">
                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                <span class="text-sm font-medium">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <!-- Content Slot -->
    <main class="flex-1">
        {{ $slot }}
    </main>

    <!-- Global Footer -->
    <footer class="bg-slate-950 text-slate-400 text-sm mt-20 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 py-16 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
            <!-- Company Info -->
            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-blue-600 flex items-center justify-center text-white font-bold">RE</div>
                    <span class="font-extrabold text-white text-lg">Real Estate Platform</span>
                </div>
                <p class="text-xs text-slate-400 leading-relaxed">
                    Somalia's modern full-cycle real estate management company. Connecting diaspora and domestic buyers, landlords, and tenants with verified property listings.
                </p>
                <div class="text-xs text-slate-500 font-mono">
                    Maka Al Mukarama, KM4, Mogadishu
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-4">Quick Links</h4>
                <ul class="space-y-2.5 text-xs">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition">Homepage</a></li>
                    <li><a href="{{ route('properties.index') }}?purpose=for_rent" class="hover:text-white transition">Houses For Rent</a></li>
                    <li><a href="{{ route('properties.index') }}?purpose=for_sale" class="hover:text-white transition">Properties For Sale</a></li>
                    <li><a href="{{ route('properties.index') }}" class="hover:text-white transition">Land & Plots</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white transition">Book Viewing Visit</a></li>
                </ul>
            </div>

            <!-- Top Districts -->
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-4">Popular Locations</h4>
                <ul class="space-y-2.5 text-xs">
                    <li><a href="{{ route('properties.index') }}?q=Hodan" class="hover:text-white transition">Hodan, Mogadishu</a></li>
                    <li><a href="{{ route('properties.index') }}?q=Waberi" class="hover:text-white transition">Waberi, Mogadishu</a></li>
                    <li><a href="{{ route('properties.index') }}?q=Medina" class="hover:text-white transition">Medina / Wadajir</a></li>
                    <li><a href="{{ route('properties.index') }}?q=Garowe" class="hover:text-white transition">Garowe, Puntland</a></li>
                    <li><a href="{{ route('properties.index') }}?q=Hargeisa" class="hover:text-white transition">Hargeisa, Somaliland</a></li>
                </ul>
            </div>

            <!-- Contact & Help -->
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-4">Customer Care</h4>
                <div class="space-y-3 text-xs">
                    <div>
                        <div class="text-slate-500 font-semibold uppercase text-[10px]">Call Us 24/7</div>
                        <a href="tel:+252610000000" class="font-bold text-white hover:text-blue-400">+252 61 000 0000</a>
                    </div>
                    <div>
                        <div class="text-slate-500 font-semibold uppercase text-[10px]">Email Us</div>
                        <a href="mailto:info@realestate.so" class="font-bold text-white hover:text-blue-400">info@realestate.so</a>
                    </div>
                    <div>
                        <div class="text-slate-500 font-semibold uppercase text-[10px]">Direct WhatsApp</div>
                        <a href="https://wa.me/252610000000" target="_blank" class="text-emerald-400 font-bold hover:underline">Chat with an Agent &rarr;</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="border-t border-slate-900 py-6 px-4 sm:px-8 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} Real Estate Platform Somalia. All rights reserved. Built with clean architecture.
        </div>
    </footer>

    @livewireScripts
</body>
</html>
