<x-layouts.admin>
    <x-slot:title>Sales Contracts</x-slot:title>
    <x-slot:heading>Property Sales Management</x-slot:heading>
    <x-slot:subheading>Manage sales agreements, installment schedules, and ownership transfers</x-slot:subheading>

    <div class="flex items-center justify-between mb-6">
        <h3 class="text-sm font-bold text-slate-700">All Sales Agreements</h3>
        <a href="{{ route('admin.sales.create') }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-md transition">
            + New Sales Contract
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        @if($contracts->isEmpty())
            <div class="py-16 text-center text-slate-400">
                <p class="text-sm">No sales contracts registered yet.</p>
                <a href="{{ route('admin.sales.create') }}" class="inline-block mt-3 px-4 py-2 bg-emerald-600 text-white text-xs font-semibold rounded-lg">Create First Contract</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold uppercase text-slate-500">
                            <th class="py-4 px-6">Contract #</th>
                            <th class="py-4 px-4">Property</th>
                            <th class="py-4 px-4">Buyer</th>
                            <th class="py-4 px-4">Sale Price</th>
                            <th class="py-4 px-4">Paid / Balance</th>
                            <th class="py-4 px-4">Status</th>
                            <th class="py-4 px-6 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($contracts as $s)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-4 px-6 font-mono font-bold text-blue-600">
                                    <a href="{{ route('admin.sales.show', $s) }}">{{ $s->contract_number }}</a>
                                </td>
                                <td class="py-4 px-4">
                                    <a href="{{ route('admin.properties.show', $s->property) }}" class="font-bold text-slate-900 hover:text-blue-600 block">
                                        {{ $s->property->title }}
                                    </a>
                                    <span class="text-xs text-slate-400">{{ $s->property->location->name ?? 'Mogadishu' }}</span>
                                </td>
                                <td class="py-4 px-4 font-semibold text-slate-800">
                                    {{ $s->customer->full_name }}
                                </td>
                                <td class="py-4 px-4 font-extrabold text-slate-900">
                                    ${{ number_format($s->sale_price, 2) }}
                                </td>
                                <td class="py-4 px-4 text-xs">
                                    <div class="font-bold text-emerald-700">${{ number_format($s->total_paid, 2) }} paid</div>
                                    <div class="text-slate-400 font-medium">${{ number_format($s->remaining_balance, 2) }} remaining</div>
                                </td>
                                <td class="py-4 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 capitalize">
                                        {{ $s->status->label() }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right">
                                    <a href="{{ route('admin.sales.show', $s) }}" class="text-xs font-bold text-blue-600 hover:underline">
                                        Details &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-200">
                {{ $contracts->links() }}
            </div>
        @endif
    </div>
</x-layouts.admin>
