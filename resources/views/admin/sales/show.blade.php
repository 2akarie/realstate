<x-layouts.admin>
    <x-slot:title>Sale #{{ $sale->contract_number }}</x-slot:title>
    <x-slot:heading>Sales Contract #{{ $sale->contract_number }}</x-slot:heading>
    <x-slot:subheading>Buyer: {{ $sale->customer->full_name }} &bull; Signed {{ $sale->contract_date->format('M d, Y') }}</x-slot:subheading>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-8">
            <!-- Header Card -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <span class="text-xs font-mono font-bold px-2.5 py-1 rounded bg-slate-100 text-slate-800">
                            {{ $sale->contract_number }}
                        </span>
                        <span class="ml-2 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 capitalize">
                            {{ $sale->status->label() }}
                        </span>
                    </div>
                    <div class="text-3xl font-extrabold text-slate-900">
                        ${{ number_format($sale->sale_price, 2) }}
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <div>
                        <div class="text-[11px] font-bold uppercase text-slate-400">Total Paid</div>
                        <div class="text-base font-extrabold text-emerald-700 mt-0.5">${{ number_format($sale->total_paid, 2) }}</div>
                    </div>
                    <div>
                        <div class="text-[11px] font-bold uppercase text-slate-400">Remaining Balance</div>
                        <div class="text-base font-extrabold text-rose-600 mt-0.5">${{ number_format($sale->remaining_balance, 2) }}</div>
                    </div>
                    <div>
                        <div class="text-[11px] font-bold uppercase text-slate-400">Payment Plan</div>
                        <div class="text-base font-bold text-slate-900 mt-0.5 capitalize">{{ $sale->payment_type }}</div>
                    </div>
                </div>

                @if($sale->notes)
                    <div class="mt-6">
                        <div class="text-xs font-bold uppercase text-slate-400 mb-1">Contract Conditions & Legal Notes</div>
                        <div class="text-sm text-slate-700 bg-slate-50 p-4 rounded-xl border border-slate-100">{{ $sale->notes }}</div>
                    </div>
                @endif
            </div>

            <!-- Payments Ledger -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h3 class="text-base font-bold text-slate-900">Installments & Payment Receipts</h3>
                        <p class="text-xs text-slate-500">Collected: ${{ number_format($sale->total_paid, 2) }} / ${{ number_format($sale->sale_price, 2) }}</p>
                    </div>
                    <a href="{{ route('admin.payments.create') }}?type=sale&id={{ $sale->id }}" 
                       class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-sm">
                        + Record Payment
                    </a>
                </div>

                @if($sale->payments->isEmpty())
                    <p class="text-xs text-slate-400 py-6 text-center">No payment transactions recorded for this sale yet.</p>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach($sale->payments as $pay)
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

        <!-- Right Side: Property & Buyer Details -->
        <div class="space-y-8">
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4">Property Sold</h3>
                <a href="{{ route('admin.properties.show', $sale->property) }}" class="font-bold text-sm text-slate-900 hover:text-blue-600 block">
                    {{ $sale->property->title }}
                </a>
                <span class="text-xs text-slate-400 block mt-0.5">Ref #{{ $sale->property->reference_code }}</span>
                <div class="text-xs text-slate-500 mt-2">{{ $sale->property->address }}</div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-4">Buyer Information</h3>
                <div class="font-bold text-slate-900 text-sm">{{ $sale->customer->full_name }}</div>
                <div class="text-xs text-slate-500 mt-1">Phone: {{ $sale->customer->phone }}</div>
                @if($sale->customer->email)
                    <div class="text-xs text-slate-500">Email: {{ $sale->customer->email }}</div>
                @endif
                <a href="{{ route('admin.customers.show', $sale->customer) }}" class="inline-block mt-3 text-xs font-semibold text-blue-600 hover:underline">
                    View Buyer Profile &rarr;
                </a>
            </div>
        </div>
    </div>
</x-layouts.admin>
