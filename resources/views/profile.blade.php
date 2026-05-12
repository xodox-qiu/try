<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <livewire:profile.update-profile-information-form />
                </div>
                <div class="mt-6">
                    <a href="{{ route('profile.edit') }}"
                       class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-md shadow transition">
                        Edit Profil
                    </a>
                    @php
                        $user = Auth::user();
                        $backUrl = $user->hasRole('Admin')
                            ? '/admin'
                            : ($user->hasRole('Konsumen')
                                ? '/home'
                                : url()->previous());
                    @endphp
                    <a href="{{ $backUrl }}"
                       class="inline-flex items-center px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 text-sm font-medium rounded-md shadow transition">
                        Kembali
                    </a>
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:round ed-lg">
                <div class="max-w-xl">
                    <livewire:profile.delete-user-form />
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
