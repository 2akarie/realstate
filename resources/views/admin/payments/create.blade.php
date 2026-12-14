<x-layouts.admin>
    <x-slot:title>Record Payment</x-slot:title>
    <x-slot:heading>Record Customer Payment</x-slot:heading>
    <x-slot:subheading>Record incoming rent, security deposits, or purchase installments</x-slot:subheading>

    <div class="max-w-2xl bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8" x-data="{ agreementType: '{{ $selectedType }}' }">
        <form method="POST" action="{{ route('admin.payments.store') }}" class="space-y-6">
            @csrf

            <!-- Agreement Type Tabs -->
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-2">Payment For <span class="text-rose-500">*</span></label>
                <div class="grid grid-cols-2 gap-3">
                    <button type="button" @click="agreementType = 'rental'"
                            :class="agreementType === 'rental' ? 'bg-indigo-600 text-white font-bold' : 'bg-slate-100 text-slate-700'"
                            class="py-2.5 rounded-xl text-sm transition">
                        Rental Agreement (Rent/Deposit)
                    </button>
                    <button type="button" @click="agreementType = 'sale'"
                            :class="agreementType === 'sale' ? 'bg-emerald-600 text-white font-bold' : 'bg-slate-100 text-slate-700'"
                            class="py-2.5 rounded-xl text-sm transition">
                        Sales Contract (Down Payment/Installment)
                    </button>
                </div>
                <input type="hidden" name="payable_type" :value="agreementType">
            </div>

            <!-- Agreement Selection -->
            <div x-show="agreementType === 'rental'">
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Select Rental Lease <span class="text-rose-500">*</span></label>
                <select name="payable_id" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                    <option value="">Select lease agreement...</option>
                    @foreach($rentals as $r)
                        <option value="{{ $r->id }}" {{ $selectedId == $r->id ? 'selected' : '' }}>
                            #{{ $r->contract_number }} &bull; {{ $r->customer->full_name }} &bull; {{ $r->property->title }} (${{ number_format($r->monthly_rent) }}/mo)
                        </option>
                    @endforeach
                </select>
            </div>

            <div x-show="agreementType === 'sale'" x-cloak>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Select Sales Contract <span class="text-rose-500">*</span></label>
                <select name="payable_id" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                    <option value="">Select sales contract...</option>
                    @foreach($sales as $s)
                        <option value="{{ $s->id }}">
                            #{{ $s->contract_number }} &bull; {{ $s->customer->full_name }} &bull; {{ $s->property->title }} (${{ number_format($s->sale_price) }})
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Amount & Currency -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Amount Paid <span class="text-rose-500">*</span></label>
                    <input type="number" step="0.01" name="amount" required placeholder="500" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-base font-extrabold text-emerald-700">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Currency <span class="text-rose-500">*</span></label>
                    <select name="currency" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                        <option value="USD">USD ($)</option>
                        <option value="SOS">SOS (Shilling)</option>
                    </select>
                </div>
            </div>

            <!-- Payment Method & Date -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Payment Method <span class="text-rose-500">*</span></label>
                    <select name="payment_method" required class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                        <option value="mobile_money">Mobile Money (Zaad / EVC Plus / Sahal)</option>
                        <option value="bank_transfer">Bank Transfer (Premier / IBS / Dahabshiil)</option>
                        <option value="cash">Cash in Office</option>
                        <option value="cheque">Cheque</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Payment Date <span class="text-rose-500">*</span></label>
                    <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" required class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>

            <!-- Covered Period (For Rent) -->
            <div x-show="agreementType === 'rental'">
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Rent Period Covered (Optional)</label>
                <div class="grid grid-cols-2 gap-3">
                    <input type="date" name="period_from" placeholder="From" class="px-3 py-2 text-xs rounded-xl border border-slate-200">
                    <input type="date" name="period_to" placeholder="To" class="px-3 py-2 text-xs rounded-xl border border-slate-200">
                </div>
            </div>

            <div x-show="agreementType === 'rental'">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_deposit" value="1" class="w-4 h-4 rounded text-blue-600 border-slate-300">
                    <span class="text-xs font-bold text-slate-800">This payment is for Security Deposit</span>
                </label>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Internal Reference / Transaction Code</label>
                <textarea name="notes" rows="2" placeholder="e.g. EVC Ref: 7891234, Deposited to Premier Bank" class="w-full p-3 rounded-xl border border-slate-200 text-sm"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.payments.index') }}" class="px-5 py-2.5 text-slate-600 text-sm font-semibold">Cancel</a>
                <button type="submit" class="px-7 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm rounded-xl shadow-md transition">
                    Save Payment & Generate Receipt
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
