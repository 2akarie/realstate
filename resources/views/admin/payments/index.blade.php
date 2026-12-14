<x-layouts.admin>
    <x-slot:title>Payments</x-slot:title>
    <x-slot:heading>Financial Transactions & Payments</x-slot:heading>
    <x-slot:subheading>Record incoming rent, sale installments, and issue official receipts</x-slot:subheading>

    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
        <div class="bg-white p-4 rounded-xl border border-slate-200/80 shadow-sm flex items-center gap-4">
            <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold">$</div>
            <div>
                <div class="text-xs font-bold uppercase text-slate-400">Total Collected</div>
                <div class="text-xl font-extrabold text-slate-900">${{ number_format($totalCollected, 2) }}</div>
            </div>
        </div>

        <a href="{{ route('admin.payments.create') }}" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm rounded-xl shadow-md transition">
            + Record New Payment
        </a>
    </div>

    <!-- Payments Table -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        @if($payments->isEmpty())
            <div class="py-16 text-center text-slate-400">
                <p class="text-sm">No payment records found.</p>
                <a href="{{ route('admin.payments.create') }}" class="inline-block mt-3 px-4 py-2 bg-emerald-600 text-white text-xs font-semibold rounded-lg">Record First Payment</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold uppercase text-slate-500">
                            <th class="py-4 px-6">Receipt #</th>
                            <th class="py-4 px-4">Agreement</th>
                            <th class="py-4 px-4">Amount</th>
                            <th class="py-4 px-4">Method</th>
                            <th class="py-4 px-4">Date</th>
                            <th class="py-4 px-4">Received By</th>
                            <th class="py-4 px-6 text-right">Receipt</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($payments as $p)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-4 px-6 font-mono font-bold text-blue-600">
                                    <a href="{{ route('admin.payments.receipt', $p) }}">{{ $p->receipt_number }}</a>
                                </td>
                                <td class="py-4 px-4">
                                    @if($p->payable_type === 'App\Models\RentalContract')
                                        <span class="text-xs font-semibold px-2 py-0.5 rounded bg-indigo-50 text-indigo-700">Lease</span>
                                        <div class="text-xs text-slate-600 mt-0.5">{{ $p->payable->property->title ?? 'Rental' }}</div>
                                    @else
                                        <span class="text-xs font-semibold px-2 py-0.5 rounded bg-emerald-50 text-emerald-700">Sale</span>
                                        <div class="text-xs text-slate-600 mt-0.5">{{ $p->payable->property->title ?? 'Sale' }}</div>
                                    @endif
                                </td>
                                <td class="py-4 px-4 font-extrabold text-emerald-700 text-base">
                                    ${{ number_format($p->amount, 2) }}
                                    @if($p->is_deposit)
                                        <span class="block text-[10px] text-amber-600 font-semibold uppercase">Security Deposit</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-xs font-medium text-slate-700">
                                    {{ $p->payment_method->label() }}
                                </td>
                                <td class="py-4 px-4 text-xs text-slate-500">
                                    {{ $p->payment_date->format('M d, Y') }}
                                </td>
                                <td class="py-4 px-4 text-xs text-slate-600">
                                    {{ $p->recordedBy->name ?? 'Staff' }}
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <a href="{{ route('admin.payments.receipt', $p) }}" 
                                       class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-lg transition inline-flex items-center gap-1">
                                        <span>Print Receipt</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-200">
                {{ $payments->links() }}
            </div>
        @endif
    </div>
</x-layouts.admin>
