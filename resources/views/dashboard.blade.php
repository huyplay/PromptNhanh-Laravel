<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Dashboard') }}
            </h2>
            <span class="inline-flex items-center rounded-full bg-indigo-100 px-3 py-1 text-xs font-semibold text-indigo-700">
                {{ Auth::user()->badge_label }}
            </span>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="space-y-3 p-6 text-gray-900">
                    <p class="font-medium">{{ __("You're logged in!") }}</p>
                    <p class="text-sm text-gray-600">Email: {{ Auth::user()->email }}</p>
                    <p class="text-sm text-gray-600">Username: {{ Auth::user()->username ?? '-' }}</p>
                    <p class="text-sm text-gray-600">Badge: {{ Auth::user()->badge_label }}</p>
                </div>
            </div>

            <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <a href="{{ route('dashboard.library') }}" class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm hover:border-indigo-300">Library</a>
                <a href="{{ route('dashboard.collections') }}" class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm hover:border-indigo-300">Collections</a>
                <a href="{{ route('dashboard.subscription') }}" class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm hover:border-indigo-300">Subscription</a>
                <a href="{{ route('dashboard.submit') }}" class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm hover:border-indigo-300">Submit Combo</a>
            </div>
        </div>
    </div>
</x-app-layout>
