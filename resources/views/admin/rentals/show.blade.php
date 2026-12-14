<x-layouts.admin>
    <x-slot:title>Lease #{{ $rental->contract_number }}</x-slot:title>
    <x-slot:heading>Rental Agreement #{{ $rental->contract_number }}</x-slot:heading>
    <x-slot:subheading>Tenant: {{ $rental->customer->full_name }} &bull; Signed {{ $rental->created_at->format('M d, Y') }}</x-slot:subheading>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Contract Summary -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Header Card -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <span class="text-xs font-mono font-bold px-2.5 py-1 rounded bg-slate-100 text-slate-800">
                            {{ $rental->contract_number }}
                        </span>
                        <span class="ml-2 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 capitalize">
                            {{ $rental->status->label() }}
                        </span>
                    </div>
                    <div class="text-2xl font-extrabold text-slate-900">
                        ${{ number_format($rental->monthly_rent, 2) }} <span class="text-xs text-slate-400 font-normal">/ month</span>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <div>
                        <div class="text-[11px] font-bold uppercase text-slate-400">Lease Start</div>
                        <div class="text-sm font-bold text-slate-900 mt-0.5">{{ $rental->start_date->format('M d, Y') }}</div>
                    </div>
                    <div>
                        <div class="text-[11px] font-bold uppercase text-slate-400">Lease End</div>
                        <div class="text-sm font-bold text-slate-900 mt-0.5">{{ $rental->end_date->format('M d, Y') }}</div>
                    </div>
                    <div>
                        <div class="text-[11px] font-bold uppercase text-slate-400">Due Day</div>
                        <div class="text-sm font-bold text-slate-900 mt-0.5">Day {{ $rental->payment_due_day }}</div>
                    </div>
                    <div>
                        <div class="text-[11px] font-bold uppercase text-slate-400">Deposit</div>
                        <div class="text-sm font-bold text-slate-900 mt-0.5">${{ number_format($rental->deposit_amount, 2) }}</div>
                    </div>
                </div>

                @if($rental->notes)
                    <div class="mt-6">
                        <div class="text-xs font-bold uppercase text-slate-400 mb-1">Contract Terms & Conditions</div>
                        <div class="text-sm text-slate-700 bg-slate-50 p-4 rounded-xl border border-slate-100">{{ $rental->notes }}</div>
                    </div>
                @endif
            </div>

            <!-- Payments Ledger for this Lease -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Payment History & Receipts</h3>
                        <p class="text-xs text-slate-500">Total Collected: ${{ number_format($rental->total_paid, 2) }}</p>
                    </div>
                    <a href="{{ route('admin.payments.create') }}?type=rental&id={{ $rental->id }}" 
                       class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-sm">
                        + Record Payment
                    </a>
                </div>

                @if($rental->payments->isEmpty())
                    <p class="text-xs text-slate-400 py-6 text-center">No payment transactions recorded for this lease yet.</p>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach($rental->payments as $pay)
                            <div class="py-3 flex items-center justify-between">
                                <div>
                                    <div class="font-mono text-xs font-bold text-blue-600">{{ $pay->receipt_number }}</div>
                                    <div class="text-xs text-slate-500">{{ $pay->payment_date->format('M d, Y') }} &bull; {{ $pay->payment_method->label() }}</div>
                                </div>
                                <div class="text-right">
                                    <div class="font-bold text-sm text-emerald-700">+${{ number_format($pay->amount, 2) }}</div>
                                    <a href="{{ route('admin.payments.receipt', $pay) }}" class="text-[11px] text-blue-600 hover:underline">View Receipt &rarr;</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Right Side: Property & Tenant Details -->
        <div class="space-y-8">
            <!-- Property Card -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4">Leased Property</h3>
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-16 h-14 rounded-xl bg-slate-100 overflow-hidden shrink-0 border border-slate-200">
                        @if($rental->property->coverImage)
                            <img src="{{ $rental->property->coverImage->url }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                    <div>
                        <a href="{{ route('admin.properties.show', $rental->property) }}" class="font-bold text-sm text-slate-900 hover:text-blue-600 block">
                            {{ $rental->property->title }}
                        </a>
                        <span class="text-xs text-slate-400">{{ $rental->property->reference_code }}</span>
                    </div>
                </div>
                <div class="text-xs text-slate-500">{{ $rental->property->address }}</div>
            </div>

            <!-- Tenant Card -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4">Tenant Information</h3>
                <div class="font-bold text-slate-900 text-sm">{{ $rental->customer->full_name }}</div>
                <div class="text-xs text-slate-500 mt-1">Phone: {{ $rental->customer->phone }}</div>
                @if($rental->customer->email)
                    <div class="text-xs text-slate-500">Email: {{ $rental->customer->email }}</div>
                @endif
                <a href="{{ route('admin.customers.show', $rental->customer) }}" class="inline-block mt-3 text-xs font-semibold text-blue-600 hover:underline">
                    View Tenant Profile &rarr;
                </a>
            </div>

            <!-- Terminate Lease Form -->
            @if($rental->status->value === 'active')
                <div class="bg-rose-50/50 rounded-2xl border border-rose-200 p-6">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-rose-700 mb-2">Early Termination</h3>
                    <p class="text-xs text-slate-600 mb-3">Terminating this lease releases the property back to 'Available' status.</p>
                    <form method="POST" action="{{ route('admin.rentals.terminate', $rental) }}" onsubmit="return confirm('Are you sure you want to terminate this lease?');">
                        @csrf
                        <input type="text" name="reason" required placeholder="Reason for termination..." class="w-full px-3 py-2 text-xs rounded-xl border border-rose-300 mb-2">
                        <button type="submit" class="w-full py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl transition">
                            Terminate Agreement
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</x-layouts.admin>
