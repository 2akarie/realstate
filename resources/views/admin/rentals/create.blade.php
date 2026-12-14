<x-layouts.admin>
    <x-slot:title>New Rental Agreement</x-slot:title>
    <x-slot:heading>Create Lease Agreement</x-slot:heading>
    <x-slot:subheading>Generate a new legally-binding tenancy contract</x-slot:subheading>

    <div class="max-w-3xl bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.rentals.store') }}" class="space-y-6">
            @csrf

            <!-- Property Select -->
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-2">Select Available Property <span class="text-rose-500">*</span></label>
                <select name="property_id" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                    <option value="">Choose property...</option>
                    @foreach($properties as $prop)
                        <option value="{{ $prop->id }}" {{ request('property_id') == $prop->id ? 'selected' : '' }}>
                            {{ $prop->title }} (#{{ $prop->reference_code }}) &bull; {{ $prop->formatted_price }}
                        </option>
                    @endforeach
                </select>
                @if($properties->isEmpty())
                    <p class="text-xs text-amber-600 mt-1">No properties currently marked 'Available' for rent. Add a property first.</p>
                @endif
            </div>

            <!-- Customer Select -->
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-2">Select Tenant (Customer) <span class="text-rose-500">*</span></label>
                <select name="customer_id" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                    <option value="">Choose tenant...</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}">{{ $c->full_name }} ({{ $c->phone }})</option>
                    @endforeach
                </select>
                <a href="{{ route('admin.customers.create') }}" class="text-xs text-blue-600 font-semibold hover:underline mt-1 inline-block">+ Or create a new tenant profile</a>
            </div>

            <!-- Duration -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Start Date <span class="text-rose-500">*</span></label>
                    <input type="date" name="start_date" value="{{ date('Y-m-d') }}" required class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">End Date (Lease Expiry) <span class="text-rose-500">*</span></label>
                    <input type="date" name="end_date" value="{{ date('Y-m-d', strtotime('+1 year')) }}" required class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>

            <!-- Financials -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Monthly Rent <span class="text-rose-500">*</span></label>
                    <input type="number" step="0.01" name="monthly_rent" required placeholder="500" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm font-bold">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Currency <span class="text-rose-500">*</span></label>
                    <select name="currency" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                        <option value="USD">USD ($)</option>
                        <option value="SOS">SOS</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Payment Due Day <span class="text-rose-500">*</span></label>
                    <input type="number" name="payment_due_day" value="1" min="1" max="28" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>

            <!-- Deposit -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Security Deposit Amount</label>
                    <input type="number" step="0.01" name="deposit_amount" placeholder="500" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
                <div class="flex items-center pt-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="deposit_paid" value="1" class="w-4 h-4 rounded text-blue-600 border-slate-300">
                        <span class="text-xs font-bold text-slate-800">Deposit Already Paid & Collected</span>
                    </label>
                </div>
            </div>

            <!-- Agent -->
            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Handling Agent</label>
                <select name="agent_id" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                    <option value="">Select agent...</option>
                    @foreach($agents as $a)
                        <option value="{{ $a->id }}">{{ $a->user->name ?? 'Agent' }} ({{ $a->position }})</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Agreement Terms / Special Conditions</label>
                <textarea name="notes" rows="3" placeholder="Utilities included, maintenance agreements, restrictions..." class="w-full p-3 rounded-xl border border-slate-200 text-sm"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.rentals.index') }}" class="px-5 py-2.5 text-slate-600 text-sm font-semibold">Cancel</a>
                <button type="submit" class="px-7 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-xl shadow-md">
                    Generate Rental Agreement
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
