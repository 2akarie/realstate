<x-layouts.admin>
    <x-slot:title>Add Customer</x-slot:title>
    <x-slot:heading>Create Customer Profile</x-slot:heading>
    <x-slot:subheading>Add a new tenant, property buyer, or prospect</x-slot:subheading>

    <div class="max-w-2xl bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.customers.store') }}" class="space-y-6">
            @csrf

            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Full Legal Name <span class="text-rose-500">*</span></label>
                <input type="text" name="full_name" required placeholder="e.g. Ahmed Ali Warsame" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Phone Number <span class="text-rose-500">*</span></label>
                    <input type="text" name="phone" required placeholder="+252 61 555 1234" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Secondary Phone</label>
                    <input type="text" name="phone_secondary" placeholder="+252 61 777 5678" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Email Address</label>
                    <input type="email" name="email" placeholder="client@example.com" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">National ID / Passport #</label>
                    <input type="text" name="national_id" placeholder="SO-1234567" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Customer Classification <span class="text-rose-500">*</span></label>
                    <select name="customer_type" required class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                        <option value="tenant">Tenant (Renting)</option>
                        <option value="buyer">Property Buyer</option>
                        <option value="prospect">Prospect / Lead</option>
                        <option value="both">Both (Tenant & Buyer)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Preferred District</label>
                    <select name="location_id" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                        <option value="">Select location...</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}">{{ $loc->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Current Residential Address</label>
                <input type="text" name="address" placeholder="e.g. Hodan, Mogadishu" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Internal Notes & History</label>
                <textarea name="notes" rows="3" placeholder="Budget, preferences, verification notes..." class="w-full p-3 rounded-xl border border-slate-200 text-sm"></textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.customers.index') }}" class="px-5 py-2.5 text-slate-600 text-sm font-semibold">Cancel</a>
                <button type="submit" class="px-7 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-xl shadow-md">
                    Save Customer
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
