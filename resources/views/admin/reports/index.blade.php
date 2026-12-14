<x-layouts.admin>
    <x-slot:title>Financial Analytics</x-slot:title>
    <x-slot:heading>Financial Reports & Analytics</x-slot:heading>
    <x-slot:subheading>Revenue collection, payment methods breakdown, and forecast</x-slot:subheading>

    <!-- Top Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
            <span class="text-xs font-bold uppercase text-slate-400">Total Lifetime Revenue</span>
            <div class="text-3xl font-extrabold text-emerald-700 mt-2">${{ number_format($totalCollected, 2) }}</div>
            <div class="text-xs text-slate-500 mt-1">Directly recorded receipts</div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
            <span class="text-xs font-bold uppercase text-slate-400">Active Monthly Rental Flow</span>
            <div class="text-3xl font-extrabold text-indigo-700 mt-2">${{ number_format($activeRentalsValue, 2) }}/mo</div>
            <div class="text-xs text-slate-500 mt-1">Expected monthly lease billings</div>
        </div>

        <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
            <span class="text-xs font-bold uppercase text-slate-400">Active Sales Pipeline</span>
            <div class="text-3xl font-extrabold text-slate-900 mt-2">${{ number_format($activeSalesValue, 2) }}</div>
            <div class="text-xs text-slate-500 mt-1">Property sales under active contract</div>
        </div>
    </div>

    <!-- Monthly Revenue Bar Table -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Monthly Breakdown -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Monthly Revenue — {{ $year }}</h3>
                    <p class="text-xs text-slate-500">Collected amounts grouped by month</p>
                </div>
            </div>

            <div class="space-y-3">
                @php
                    $months = [
                        1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
                        5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
                        9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
                    ];
                    $maxMonth = !empty($monthlyRevenue) ? max(max($monthlyRevenue), 1) : 1;
                @endphp

                @foreach($months as $num => $name)
                    @php $val = $monthlyRevenue[$num] ?? 0; $pct = ($val / $maxMonth) * 100; @endphp
                    <div>
                        <div class="flex justify-between text-xs font-semibold mb-1">
                            <span class="text-slate-700">{{ $name }}</span>
                            <span class="text-slate-900 font-bold">${{ number_format($val, 2) }}</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Payment Methods Breakdown -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
            <h3 class="text-base font-bold text-slate-900 mb-6">Collections by Payment Method</h3>

            @if($methodStats->isEmpty())
                <p class="text-xs text-slate-400 py-6 text-center">No payment data recorded yet.</p>
            @else
                <div class="space-y-4">
                    @foreach($methodStats as $m)
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between">
                            <div>
                                <div class="font-bold text-sm text-slate-900 capitalize">{{ str_replace('_', ' ', $m->payment_method->value) }}</div>
                                <div class="text-xs text-slate-400 mt-0.5">{{ $m->count }} transactions</div>
                            </div>
                            <div class="text-right">
                                <div class="font-extrabold text-base text-emerald-700">${{ number_format($m->total, 2) }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-layouts.admin>
