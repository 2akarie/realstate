<x-layouts.admin>
    <x-slot:title>Receipt #{{ $payment->receipt_number }}</x-slot:title>
    <x-slot:heading>Payment Receipt</x-slot:heading>
    <x-slot:subheading>Official transaction voucher</x-slot:subheading>

    <div class="max-w-2xl mx-auto">
        <div class="mb-4 flex items-center justify-between no-print">
            <a href="{{ route('admin.payments.index') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800">&larr; Back to Payments</a>
            <button onclick="window.print()" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl shadow-md transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Print Official Receipt</span>
            </button>
        </div>

        <!-- Printable Voucher Card -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-md p-8 sm:p-12 print:border-0 print:shadow-none print:p-0">
            <!-- Receipt Header -->
            <div class="flex items-start justify-between border-b-2 border-slate-900 pb-6 mb-6">
                <div>
                    <div class="font-extrabold text-2xl text-slate-900 tracking-tight">REAL ESTATE PLATFORM</div>
                    <div class="text-xs text-slate-500 mt-0.5">Mogadishu, Somalia &bull; Contact: +252 61 000 0000</div>
                    <div class="text-xs text-slate-400">info@realestate.so &bull; www.realestate.so</div>
                </div>
                <div class="text-right">
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Official Receipt</div>
                    <div class="font-mono text-lg font-extrabold text-blue-600 mt-1">{{ $payment->receipt_number }}</div>
                    <div class="text-xs text-slate-500 mt-1">Date: {{ $payment->payment_date->format('M d, Y') }}</div>
                </div>
            </div>

            <!-- Receipt Content -->
            <div class="space-y-6">
                <div class="grid grid-cols-2 gap-4">
                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="text-[11px] font-bold uppercase text-slate-400">Received From</div>
                        <div class="font-bold text-slate-900 mt-1">{{ $payment->payable->customer->full_name ?? 'Client' }}</div>
                        <div class="text-xs text-slate-500">{{ $payment->payable->customer->phone ?? '' }}</div>
                    </div>

                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                        <div class="text-[11px] font-bold uppercase text-slate-400">Property / Reference</div>
                        <div class="font-bold text-slate-900 mt-1">{{ $payment->payable->property->title ?? 'Contract' }}</div>
                        <div class="text-xs text-slate-500">Ref #{{ $payment->payable->property->reference_code ?? 'N/A' }}</div>
                    </div>
                </div>

                <!-- Transaction Summary Table -->
                <table class="w-full text-left border-collapse border border-slate-200 text-sm">
                    <thead>
                        <tr class="bg-slate-100 text-slate-700 text-xs font-bold uppercase">
                            <th class="p-3 border border-slate-200">Description</th>
                            <th class="p-3 border border-slate-200 text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="p-3 border border-slate-200">
                                @if($payment->is_deposit)
                                    Security Deposit Payment
                                @elseif($payment->period_from && $payment->period_to)
                                    Rent payment for period: {{ $payment->period_from->format('M d, Y') }} to {{ $payment->period_to->format('M d, Y') }}
                                @else
                                    Payment towards agreement #{{ $payment->payable->contract_number ?? '' }}
                                @endif
                                @if($payment->notes)
                                    <div class="text-xs text-slate-500 mt-1 font-mono">{{ $payment->notes }}</div>
                                @endif
                            </td>
                            <td class="p-3 border border-slate-200 text-right font-bold text-slate-900">
                                ${{ number_format($payment->amount, 2) }}
                            </td>
                        </tr>
                        <tr class="bg-slate-50">
                            <td class="p-3 border border-slate-200 font-bold text-right uppercase text-xs">Total Amount Paid</td>
                            <td class="p-3 border border-slate-200 text-right font-extrabold text-lg text-emerald-700">
                                ${{ number_format($payment->amount, 2) }} {{ $payment->currency }}
                            </td>
                        </tr>
                    </tbody>
                </table>

                <div class="grid grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-slate-400 uppercase font-bold">Payment Method:</span>
                        <span class="font-bold text-slate-800 ml-1">{{ $payment->payment_method->label() }}</span>
                    </div>
                    <div class="text-right">
                        <span class="text-slate-400 uppercase font-bold">Recorded By:</span>
                        <span class="font-bold text-slate-800 ml-1">{{ $payment->recordedBy->name ?? 'Staff' }}</span>
                    </div>
                </div>

                <!-- Signatures -->
                <div class="grid grid-cols-2 gap-8 pt-12 border-t border-slate-200 mt-8">
                    <div class="text-center">
                        <div class="border-b border-slate-300 w-48 mx-auto mb-2"></div>
                        <div class="text-xs font-semibold text-slate-600">Tenant / Customer Signature</div>
                    </div>
                    <div class="text-center">
                        <div class="border-b border-slate-300 w-48 mx-auto mb-2"></div>
                        <div class="text-xs font-semibold text-slate-600">Authorized Company Agent</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin>
