<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Thu vien da mo</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <div class="space-y-4">
                    @forelse ($logs as $log)
                        <a href="{{ route('combo.show', $log->combo->slug) }}" class="block rounded-lg border border-gray-200 p-4 hover:border-indigo-300">
                            <p class="font-semibold text-gray-900">{{ $log->combo->title }}</p>
                            <p class="text-sm text-gray-500">{{ $log->combo->category->name }} · {{ $log->downloaded_at }}</p>
                        </a>
                    @empty
                        <p class="text-gray-500">Ban chua mo combo nao.</p>
                    @endforelse
                </div>

                <div class="mt-6">{{ $logs->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
