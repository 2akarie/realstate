<x-layouts.admin>
    <x-slot:title>Dashboard</x-slot:title>
    <x-slot:heading>Business Overview</x-slot:heading>
    <x-slot:subheading>Welcome back, {{ auth()->user()->name }}. Here is what's happening today.</x-slot:subheading>

    <!-- Top KPI Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <!-- Total Properties -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Properties</span>
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ number_format($stats['total_properties']) }}</div>
            <div class="mt-2 flex items-center gap-2 text-xs text-slate-500">
                <span class="font-semibold text-emerald-600">{{ $stats['available'] }} Available</span> &bull; 
                <span>{{ $stats['for_rent'] }} Rent</span> &bull; 
                <span>{{ $stats['for_sale'] }} Sale</span>
            </div>
        </div>

        <!-- Active Rentals -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Active Rentals</span>
                <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ number_format($stats['active_rentals']) }}</div>
            <div class="mt-2 text-xs text-slate-500">Ongoing leased agreements</div>
        </div>

        <!-- Total Revenue -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Revenue Collected</span>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-slate-900 tracking-tight">${{ number_format($stats['total_revenue'], 2) }}</div>
            <div class="mt-2 text-xs text-slate-500">Rentals, deposits & sales</div>
        </div>

        <!-- Pending Viewings -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between mb-4">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Pending Viewings</span>
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
            </div>
            <div class="text-3xl font-extrabold text-slate-900 tracking-tight">{{ number_format($stats['pending_appointments']) }}</div>
            <div class="mt-2 text-xs text-amber-600 font-medium">Awaiting agent confirmation</div>
        </div>
    </div>

    <!-- Quick Shortcuts Row -->
    <div class="bg-gradient-to-r from-blue-900 to-indigo-900 rounded-2xl p-6 text-white mb-8 shadow-lg flex flex-col md:flex-row items-center justify-between gap-6">
        <div>
            <h2 class="text-xl font-bold">Quick Operations Hub</h2>
            <p class="text-sm text-blue-200 mt-1">Directly trigger common actions without navigating menus</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('admin.properties.create') }}" class="px-4 py-2.5 rounded-xl bg-white text-slate-900 hover:bg-slate-100 font-semibold text-sm transition shadow-sm">
                + New Property
            </a>
            <a href="{{ route('admin.rentals.create') }}" class="px-4 py-2.5 rounded-xl bg-blue-800/80 hover:bg-blue-700 text-white font-semibold text-sm transition border border-blue-600/50">
                + New Lease
            </a>
            <a href="{{ route('admin.payments.create') }}" class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-sm transition shadow-sm">
                Record Payment
            </a>
            <a href="{{ route('admin.customers.create') }}" class="px-4 py-2.5 rounded-xl bg-blue-800/80 hover:bg-blue-700 text-white font-semibold text-sm transition border border-blue-600/50">
                + Add Customer
            </a>
        </div>
    </div>

    <!-- Main 2-Column Section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Recent Properties (2 Columns) -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Recently Added Properties</h3>
                    <p class="text-xs text-slate-500">Latest listings published or drafted</p>
                </div>
                <a href="{{ route('admin.properties.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">View All &rarr;</a>
            </div>

            @if($recentProperties->isEmpty())
                <div class="text-center py-12 text-slate-400">
                    <svg class="w-12 h-12 mx-auto mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    <p class="text-sm font-medium">No properties added yet.</p>
                    <a href="{{ route('admin.properties.create') }}" class="inline-block mt-3 px-4 py-2 bg-blue-600 text-white text-xs font-semibold rounded-lg">Add First Property</a>
                </div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach($recentProperties as $prop)
                        <div class="py-4 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-4 min-w-0">
                                <div class="w-16 h-16 rounded-xl bg-slate-100 overflow-hidden shrink-0 border border-slate-200">
                                    @if($prop->coverImage)
                                        <img src="{{ $prop->coverImage->url }}" alt="{{ $prop->title }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-slate-400">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-mono font-semibold px-2 py-0.5 rounded bg-slate-100 text-slate-600">{{ $prop->reference_code }}</span>
                                        <span class="text-xs px-2 py-0.5 rounded-full font-semibold {{ $prop->listing_type->value === 'for_rent' ? 'bg-indigo-50 text-indigo-700' : 'bg-emerald-50 text-emerald-700' }}">
                                            {{ $prop->listing_type->label() }}
                                        </span>
                                    </div>
                                    <a href="{{ route('admin.properties.show', $prop) }}" class="font-semibold text-slate-900 hover:text-blue-600 truncate block mt-1">
                                        {{ $prop->title }}
                                    </a>
                                    <div class="text-xs text-slate-500 mt-0.5">
                                        {{ $prop->location->name ?? 'Mogadishu' }} &bull; {{ $prop->category->name ?? 'General' }}
                                    </div>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <div class="font-bold text-slate-900 text-sm">{{ $prop->formatted_price }}</div>
                                <span class="inline-block mt-1 text-xs px-2 py-0.5 rounded-full font-semibold bg-emerald-50 text-emerald-700 capitalize">
                                    {{ $prop->status->label() }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Right Side: Recent Transactions & Appointments -->
        <div class="space-y-8">
            <!-- Recent Payments -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-slate-900">Recent Payments</h3>
                    <a href="{{ route('admin.payments.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">All Payments &rarr;</a>
                </div>

                @if($recentPayments->isEmpty())
                    <p class="text-xs text-slate-400 py-6 text-center">No payment transactions recorded.</p>
                @else
                    <div class="space-y-3">
                        @foreach($recentPayments as $pay)
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                                <div>
                                    <div class="text-xs font-mono font-semibold text-blue-600">{{ $pay->receipt_number }}</div>
                                    <div class="text-xs text-slate-500 mt-0.5">{{ $pay->payment_date->format('M d, Y') }} &bull; {{ $pay->payment_method->label() }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="font-bold text-sm text-emerald-700">+${{ number_format($pay->amount, 2) }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Viewing Requests -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-slate-900">Viewing Requests</h3>
                    <a href="{{ route('admin.appointments.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">All Viewings &rarr;</a>
                </div>

                @if($recentAppointments->isEmpty())
                    <p class="text-xs text-slate-400 py-6 text-center">No viewing appointments booked.</p>
                @else
                    <div class="space-y-3">
                        @foreach($recentAppointments as $app)
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                                <div class="flex items-center justify-between text-xs mb-1">
                                    <span class="font-semibold text-slate-900">{{ $app->contact_name }}</span>
                                    <span class="text-xs px-2 py-0.5 rounded font-semibold bg-amber-100 text-amber-800 capitalize">{{ $app->status }}</span>
                                </div>
                                <div class="text-xs text-slate-600 truncate">{{ $app->property->title ?? 'Property' }}</div>
                                <div class="text-[11px] text-slate-400 mt-1">{{ $app->scheduled_at->format('M d, Y @ h:i A') }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.admin>
