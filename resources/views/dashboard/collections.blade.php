<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Collections</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="rounded-lg border border-emerald-300 bg-emerald-50 p-3 text-emerald-700">{{ session('success') }}</div>
            @endif

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <form method="POST" action="{{ route('dashboard.collections.store') }}" class="flex gap-3">
                    @csrf
                    <input name="name" placeholder="Ten collection" class="w-full rounded-lg border-gray-300" required />
                    <button class="rounded-lg bg-indigo-600 px-4 py-2 text-white">Tao</button>
                </form>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg space-y-4">
                @forelse ($collections as $collection)
                    <div class="rounded-lg border border-gray-200 p-4">
                        <p class="font-semibold text-gray-900">{{ $collection->name }}</p>
                        <p class="text-sm text-gray-500">{{ $collection->combos->count() }} combo</p>
                        <div class="mt-3 space-y-2">
                            @foreach ($collection->combos as $combo)
                                <a href="{{ route('combo.show', $combo->slug) }}" class="block text-sm text-indigo-600 hover:underline">{{ $combo->title }}</a>
                            @endforeach
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500">Chua co collection nao.</p>
                @endforelse
                <div>{{ $collections->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
