<x-app-layout>
    <x-slot name="header">
        <h1 class="text-base sm:text-lg font-bold text-slate-900">
            Profil Saya
        </h1>
    </x-slot>

    <div class="py-3 sm:py-6">
        <div class="max-w-4xl space-y-5 sm:space-y-6">
            <div class="p-4 sm:p-6 bg-white rounded-xl border border-slate-200/80 shadow-sm">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-6 bg-white rounded-xl border border-slate-200/80 shadow-sm">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-6 bg-white rounded-xl border border-slate-200/80 shadow-sm">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
