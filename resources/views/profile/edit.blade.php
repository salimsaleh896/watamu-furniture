<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- 1. ERROR MESSAGE DISPLAY --}}
            @if (session('error'))
            <div class="p-4 bg-red-100 border-l-4 border-red-500 text-red-700 shadow-sm rounded">
                <p class="font-bold">Access Denied</p>
                <p>{{ session('error') }}</p>
            </div>
            @endif

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            {{-- 2. CONDITIONAL DELETE SECTION --}}
            @if (auth()->user()->email === 'salimsaleh896@gmail.com')
            {{-- If it's YOU, maybe you want the delete button visible just in case, 
                     OR you can hide it entirely so you don't accidentally delete yourself! --}}
            <div class="p-4 sm:p-8 bg-gray-50 shadow sm:rounded-lg border border-gray-200">
                <div class="max-w-xl">
                    <h3 class="text-lg font-medium text-gray-900">Account Security</h3>
                    <p class="mt-1 text-sm text-gray-600">
                        This is the **Master Admin** account. Deletion is disabled for system safety.
                    </p>
                </div>
            </div>
            @else
            {{-- For your partner or any other admin, show the normal delete form --}}
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
            @endif

        </div>
    </div>
</x-app-layout>