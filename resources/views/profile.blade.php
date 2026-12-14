<x-layouts.admin>
    <x-slot:title>My Profile</x-slot:title>
    <x-slot:heading>My Profile</x-slot:heading>
    <x-slot:subheading>Update your account information and password</x-slot:subheading>

    <div class="max-w-3xl space-y-8">
        <!-- Profile Information -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-8 py-5">
                <h2 class="text-lg font-bold text-white">Profile Information</h2>
                <p class="text-blue-100 text-sm mt-0.5">Update your name, email, and phone number</p>
            </div>
            <div class="p-8">
                <livewire:profile.update-profile-information-form />
            </div>
        </div>

        <!-- Update Password -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="bg-gradient-to-r from-slate-700 to-slate-800 px-8 py-5">
                <h2 class="text-lg font-bold text-white">Change Password</h2>
                <p class="text-slate-300 text-sm mt-0.5">Ensure your account uses a strong password</p>
            </div>
            <div class="p-8">
                <livewire:profile.update-password-form />
            </div>
        </div>

        <!-- Delete Account -->
        <div class="bg-white rounded-2xl border border-rose-200/80 shadow-sm overflow-hidden">
            <div class="bg-gradient-to-r from-rose-600 to-rose-700 px-8 py-5">
                <h2 class="text-lg font-bold text-white">Danger Zone</h2>
                <p class="text-rose-100 text-sm mt-0.5">Permanently delete your account</p>
            </div>
            <div class="p-8">
                <livewire:profile.delete-user-form />
            </div>
        </div>
    </div>
</x-layouts.admin>
