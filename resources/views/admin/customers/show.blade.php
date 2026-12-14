<x-layouts.admin>
    <x-slot:title>{{ $customer->full_name }}</x-slot:title>
    <x-slot:heading>{{ $customer->full_name }}</x-slot:heading>
    <x-slot:subheading>Customer Profile &bull; {{ ucfirst($customer->customer_type) }}</x-slot:subheading>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Customer Info Card -->
        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                <div class="w-16 h-16 rounded-2xl bg-blue-600 text-white font-extrabold text-2xl flex items-center justify-center mb-4 shadow-md">
                    {{ substr($customer->full_name, 0, 1) }}
                </div>
                <h3 class="font-extrabold text-lg text-slate-900">{{ $customer->full_name }}</h3>
                <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 capitalize">
                    {{ $customer->customer_type }}
                </span>

                <div class="mt-6 space-y-3 text-xs border-t border-slate-100 pt-4">
                    <div>
                        <span class="font-bold uppercase text-slate-400 block">Phone</span>
                        <span class="text-slate-800 font-semibold">{{ $customer->phone }}</span>
                    </div>
                    @if($customer->phone_secondary)
                        <div>
                            <span class="font-bold uppercase text-slate-400 block">Secondary Phone</span>
                            <span class="text-slate-800">{{ $customer->phone_secondary }}</span>
                        </div>
                    @endif
                    @if($customer->email)
                        <div>
                            <span class="font-bold uppercase text-slate-400 block">Email</span>
                            <span class="text-slate-800">{{ $customer->email }}</span>
                        </div>
                    @endif
                    @if($customer->national_id)
                        <div>
                            <span class="font-bold uppercase text-slate-400 block">National ID</span>
                            <span class="text-slate-800 font-mono">{{ $customer->national_id }}</span>
                        </div>
                    @endif
                    @if($customer->address)
                        <div>
                            <span class="font-bold uppercase text-slate-400 block">Address</span>
                            <span class="text-slate-800">{{ $customer->address }}</span>
                        </div>
                    @endif
                </div>

                @if($customer->notes)
                    <div class="mt-4 p-3 bg-slate-50 rounded-xl text-xs text-slate-600 border border-slate-100">
                        {{ $customer->notes }}
                    </div>
                @endif

                <div class="mt-6 pt-4 border-t border-slate-100 flex items-center gap-2">
                    <a href="{{ route('admin.customers.edit', $customer) }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-sm transition">
                        Edit Customer
                    </a>
                    <a href="{{ route('admin.customers.index') }}" class="px-4 py-2 text-slate-600 hover:bg-slate-50 font-semibold text-xs rounded-xl transition">
                        Back to List
                    </a>
                </div>
            </div>
        </div>

        <!-- Contracts & History -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Active Leases -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-slate-900">Rental Contracts</h3>
                    <a href="{{ route('admin.rentals.create') }}?customer_id={{ $customer->id }}" class="text-xs font-bold text-blue-600 hover:underline">+ New Lease</a>
                </div>

                @if($customer->rentalContracts->isEmpty())
                    <p class="text-xs text-slate-400 py-4 text-center">No rental agreements for this customer.</p>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach($customer->rentalContracts as $r)
                            <div class="py-3 flex items-center justify-between">
                                <div>
                                    <a href="{{ route('admin.rentals.show', $r) }}" class="font-mono text-xs font-bold text-blue-600 hover:underline">
                                        {{ $r->contract_number }}
                                    </a>
                                    <div class="font-semibold text-sm text-slate-900 mt-0.5">{{ $r->property->title }}</div>
                                    <div class="text-xs text-slate-400">{{ $r->start_date->format('M Y') }} &rarr; {{ $r->end_date->format('M Y') }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="font-bold text-sm text-slate-900">${{ number_format($r->monthly_rent, 2) }}/mo</div>
                                    <span class="text-xs px-2 py-0.5 rounded-full font-semibold bg-emerald-50 text-emerald-700 capitalize">{{ $r->status->label() }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Viewing Appointments -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
                <h3 class="text-base font-bold text-slate-900 mb-4">Viewing Appointments</h3>
                @if($customer->appointments->isEmpty())
                    <p class="text-xs text-slate-400 py-4 text-center">No viewing appointments scheduled.</p>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach($customer->appointments as $app)
                            <div class="py-3 flex items-center justify-between">
                                <div>
                                    <div class="font-semibold text-sm text-slate-900">{{ $app->property->title }}</div>
                                    <div class="text-xs text-slate-400">{{ $app->scheduled_at->format('M d, Y @ h:i A') }}</div>
                                </div>
                                <span class="text-xs px-2 py-0.5 rounded font-semibold bg-amber-50 text-amber-700 capitalize">{{ $app->status }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.admin>
