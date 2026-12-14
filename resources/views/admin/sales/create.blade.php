<x-layouts.admin>
    <x-slot:title>New Sales Contract</x-slot:title>
    <x-slot:heading>Create Property Sales Agreement</x-slot:heading>
    <x-slot:subheading>Record a direct sale or installment sale contract</x-slot:subheading>

    <div class="max-w-2xl bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.sales.store') }}" class="space-y-6">
            @csrf

            <!-- Property Select -->
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Select Property For Sale <span class="text-rose-500">*</span></label>
                <select name="property_id" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                    <option value="">Choose property...</option>
                    @foreach($properties as $prop)
                        <option value="{{ $prop->id }}" {{ request('property_id') == $prop->id ? 'selected' : '' }}>
                            {{ $prop->title }} (#{{ $prop->reference_code }}) &bull; {{ $prop->formatted_price }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Customer Select -->
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Select Buyer (Customer) <span class="text-rose-500">*</span></label>
                <select name="customer_id" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                    <option value="">Choose buyer...</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}">{{ $c->full_name }} ({{ $c->phone }})</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Agreed Sale Price <span class="text-rose-500">*</span></label>
                    <input type="number" step="0.01" name="sale_price" required placeholder="120000" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-base font-extrabold text-slate-900">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Currency <span class="text-rose-500">*</span></label>
                    <select name="currency" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                        <option value="USD">USD ($)</option>
                        <option value="SOS">SOS</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Payment Plan <span class="text-rose-500">*</span></label>
                    <select name="payment_type" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                        <option value="full">100% Full Payment</option>
                        <option value="installment">Installment Plan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Down Payment Collected ($)</label>
                    <input type="number" step="0.01" name="down_payment" placeholder="25000" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Contract Date <span class="text-rose-500">*</span></label>
                    <input type="date" name="contract_date" value="{{ date('Y-m-d') }}" required class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Key Handover Date</label>
                    <input type="date" name="handover_date" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Assigned Agent</label>
                <select name="agent_id" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                    <option value="">Select agent...</option>
                    @foreach($agents as $a)
                        <option value="{{ $a->id }}">{{ $a->user->name ?? 'Agent' }} ({{ $a->position }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Contract Terms / Deed Conditions</label>
                <textarea name="notes" rows="3" placeholder="Transfer terms, registry details, title deed conditions..." class="w-full p-3 rounded-xl border border-slate-200 text-sm"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.sales.index') }}" class="px-5 py-2.5 text-slate-600 text-sm font-semibold">Cancel</a>
                <button type="submit" class="px-7 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-sm rounded-xl shadow-md">
                    Generate Sales Contract
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
