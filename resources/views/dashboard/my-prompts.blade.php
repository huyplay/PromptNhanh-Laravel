<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Combo cua toi</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                    <p class="text-xs uppercase tracking-wide text-gray-500">Total combos</p>
                    <p class="mt-2 text-2xl font-bold text-gray-900">{{ $stats['total_combos'] }}</p>
                </div>
                <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                    <p class="text-xs uppercase tracking-wide text-gray-500">Approved</p>
                    <p class="mt-2 text-2xl font-bold text-gray-900">{{ $stats['approved_combos'] }}</p>
                </div>
                <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                    <p class="text-xs uppercase tracking-wide text-gray-500">Total downloads</p>
                    <p class="mt-2 text-2xl font-bold text-gray-900">{{ $stats['total_downloads'] }}</p>
                </div>
                <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
                    <p class="text-xs uppercase tracking-wide text-gray-500">Avg rating</p>
                    <p class="mt-2 text-2xl font-bold text-gray-900">{{ number_format($stats['avg_rating'], 2) }}</p>
                </div>
            </div>

            <div class="mb-4 rounded-lg border border-cyan-200 bg-cyan-50 p-4">
                <p class="text-xs uppercase tracking-wide text-cyan-700">AI quality</p>
                <p class="mt-1 text-2xl font-bold text-cyan-900">{{ number_format($stats['avg_ai_score'], 2) }}/10</p>
            </div>

            @if (session('success'))
                <div class="mb-4 rounded-lg border border-emerald-300 bg-emerald-50 p-3 text-emerald-700">{{ session('success') }}</div>
            @endif

            <div class="bg-white p-6 shadow-sm sm:rounded-lg space-y-3">
                @forelse ($combos as $combo)
                    <div class="rounded-lg border border-gray-200 p-4">
                        <p class="font-semibold text-gray-900">{{ $combo->title }}</p>
                        <p class="text-sm text-gray-500">{{ $combo->category->name }} · {{ strtoupper($combo->status) }}</p>
                        @if ($combo->ai_quality_score)
                            <p class="mt-2 text-xs text-cyan-700">AI score: {{ number_format((float) $combo->ai_quality_score, 1) }}/10</p>
                        @endif
                        @if ($combo->ai_quality_summary)
                            <p class="mt-1 text-xs text-gray-500">{{ $combo->ai_quality_summary }}</p>
                        @endif
                    </div>
                @empty
                    <p class="text-gray-500">Ban chua dang combo nao.</p>
                @endforelse
                <div>{{ $combos->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
