<x-layouts.admin>
    <x-slot:title>Edit Customer</x-slot:title>
    <x-slot:heading>Edit Customer Profile</x-slot:heading>
    <x-slot:subheading>Update details for {{ $customer->full_name }}</x-slot:subheading>

    <div class="max-w-2xl bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.customers.update', $customer) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Full Legal Name <span class="text-rose-500">*</span></label>
                <input type="text" name="full_name" required placeholder="e.g. Ahmed Ali Warsame" value="{{ old('full_name', $customer->full_name) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold">
                @error('full_name') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Phone Number <span class="text-rose-500">*</span></label>
                    <input type="text" name="phone" required placeholder="+252 61 555 1234" value="{{ old('phone', $customer->phone) }}" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                    @error('phone') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Secondary Phone</label>
                    <input type="text" name="phone_secondary" placeholder="+252 61 777 5678" value="{{ old('phone_secondary', $customer->phone_secondary) }}" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Email Address</label>
                    <input type="email" name="email" placeholder="client@example.com" value="{{ old('email', $customer->email) }}" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                    @error('email') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">National ID / Passport #</label>
                    <input type="text" name="national_id" placeholder="SO-1234567" value="{{ old('national_id', $customer->national_id) }}" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Customer Classification <span class="text-rose-500">*</span></label>
                    <select name="customer_type" required class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                        <option value="tenant" @selected(old('customer_type', $customer->customer_type) === 'tenant')>Tenant (Renting)</option>
                        <option value="buyer" @selected(old('customer_type', $customer->customer_type) === 'buyer')>Property Buyer</option>
                        <option value="prospect" @selected(old('customer_type', $customer->customer_type) === 'prospect')>Prospect / Lead</option>
                        <option value="both" @selected(old('customer_type', $customer->customer_type) === 'both')>Both (Tenant & Buyer)</option>
                    </select>
                    @error('customer_type') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Preferred District</label>
                    <select name="location_id" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                        <option value="">Select location...</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" @selected(old('location_id', $customer->location_id) == $loc->id)>{{ $loc->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Current Residential Address</label>
                <input type="text" name="address" placeholder="e.g. Hodan, Mogadishu" value="{{ old('address', $customer->address) }}" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Internal Notes & History</label>
                <textarea name="notes" rows="3" placeholder="Budget, preferences, verification notes..." class="w-full p-3 rounded-xl border border-slate-200 text-sm">{{ old('notes', $customer->notes) }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.customers.show', $customer) }}" class="px-5 py-2.5 text-slate-600 text-sm font-semibold">Cancel</a>
                <button type="submit" class="px-7 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-xl shadow-md">
                    Update Customer
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
