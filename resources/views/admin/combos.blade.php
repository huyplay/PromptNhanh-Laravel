<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Admin - Duyet combo</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 rounded-lg border border-emerald-300 bg-emerald-50 p-3 text-emerald-700">{{ session('success') }}</div>
            @endif

            <div class="bg-white p-6 shadow-sm sm:rounded-lg space-y-4">
                @forelse ($pendingCombos as $combo)
                    <article class="rounded-lg border border-gray-200 p-4">
                        <p class="font-semibold text-gray-900">{{ $combo->title }}</p>
                        <p class="text-sm text-gray-500">{{ $combo->category->name }} · by {{ $combo->user->name ?? 'Unknown' }}</p>
                        <p class="mt-2 text-sm text-gray-700">{{ $combo->description }}</p>
                        <div class="mt-3 flex gap-2">
                            <form method="POST" action="{{ route('admin.combos.status', $combo->id) }}">
                                @csrf
                                <input type="hidden" name="status" value="approved" />
                                <button class="rounded bg-emerald-600 px-3 py-1 text-white text-sm">Approve</button>
                            </form>
                            <form method="POST" action="{{ route('admin.combos.status', $combo->id) }}">
                                @csrf
                                <input type="hidden" name="status" value="rejected" />
                                <button class="rounded bg-rose-600 px-3 py-1 text-white text-sm">Reject</button>
                            </form>
                        </div>
                    </article>
                @empty
                    <p class="text-gray-500">Khong co combo pending.</p>
                @endforelse
                <div>{{ $pendingCombos->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
