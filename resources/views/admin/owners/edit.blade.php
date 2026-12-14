<x-layouts.admin>
    <x-slot:title>Edit Owner</x-slot:title>
    <x-slot:heading>Edit Property Owner</x-slot:heading>
    <x-slot:subheading>Update details for {{ $owner->full_name }}</x-slot:subheading>

    <div class="max-w-2xl bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.owners.update', $owner) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Full Legal Name <span class="text-rose-500">*</span></label>
                <input type="text" name="full_name" required placeholder="e.g. Dr. Hassan Mohamed Nur" value="{{ old('full_name', $owner->full_name) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold">
                @error('full_name') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Phone Number <span class="text-rose-500">*</span></label>
                    <input type="text" name="phone" required placeholder="+252 61 700 0000" value="{{ old('phone', $owner->phone) }}" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                    @error('phone') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Secondary Phone</label>
                    <input type="text" name="phone_secondary" placeholder="+252 61 800 0000" value="{{ old('phone_secondary', $owner->phone_secondary) }}" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Email Address</label>
                    <input type="email" name="email" placeholder="owner@example.com" value="{{ old('email', $owner->email) }}" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                    @error('email') <p class="text-xs text-rose-500 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">National ID / Passport #</label>
                    <input type="text" name="national_id" placeholder="SO-9876543" value="{{ old('national_id', $owner->national_id) }}" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Location / District</label>
                    <select name="location_id" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                        <option value="">Select district...</option>
                        @foreach($locations as $loc)
                            <option value="{{ $loc->id }}" @selected(old('location_id', $owner->location_id) == $loc->id)>{{ $loc->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Physical Address</label>
                    <input type="text" name="address" placeholder="Wadajir, Mogadishu" value="{{ old('address', $owner->address) }}" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Bank Account / Mobile Money Payout Details</label>
                <textarea name="notes" rows="3" placeholder="Payout bank account number, commission rate, terms..." class="w-full p-3 rounded-xl border border-slate-200 text-sm">{{ old('notes', $owner->notes) }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.owners.show', $owner) }}" class="px-5 py-2.5 text-slate-600 text-sm font-semibold">Cancel</a>
                <button type="submit" class="px-7 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-xl shadow-md">
                    Update Owner
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
