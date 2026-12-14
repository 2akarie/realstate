<x-layouts.admin>
    <x-slot:title>System Settings</x-slot:title>
    <x-slot:heading>Platform Settings</x-slot:heading>
    <x-slot:subheading>General configurations, currency defaults, and contact details</x-slot:subheading>

    <div class="max-w-2xl bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
            @csrf

            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Company / Platform Name</label>
                <input type="text" name="company_name" value="{{ $settings['company_name'] ?? 'Real Estate Somalia' }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-semibold">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Official Contact Phone</label>
                    <input type="text" name="company_phone" value="{{ $settings['company_phone'] ?? '+252 61 000 0000' }}" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Official WhatsApp Number</label>
                    <input type="text" name="company_whatsapp" value="{{ $settings['company_whatsapp'] ?? '+252 61 000 0000' }}" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Support Email</label>
                    <input type="email" name="company_email" value="{{ $settings['company_email'] ?? 'info@realestate.so' }}" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Default Platform Currency</label>
                    <select name="default_currency" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
                        <option value="USD" {{ ($settings['default_currency'] ?? 'USD') === 'USD' ? 'selected' : '' }}>USD ($)</option>
                        <option value="SOS" {{ ($settings['default_currency'] ?? '') === 'SOS' ? 'selected' : '' }}>SOS (Somali Shilling)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Headquarters Office Address</label>
                <input type="text" name="company_address" value="{{ $settings['company_address'] ?? 'KM4, Maka Al Mukarama Road, Mogadishu, Somalia' }}" class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm">
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <button type="submit" class="px-7 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-xl shadow-md transition">
                    Save System Settings
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
