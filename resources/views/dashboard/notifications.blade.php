<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Thong bao</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-5xl space-y-4 px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="rounded-lg border border-emerald-300 bg-emerald-50 p-3 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex items-center justify-between">
                <p class="text-sm text-gray-600">Tat ca thong bao cua ban</p>
                <form method="POST" action="{{ route('dashboard.notifications.read-all') }}">
                    @csrf
                    <button class="rounded-md border border-gray-200 px-3 py-1.5 text-sm hover:border-indigo-300">Danh dau da doc tat ca</button>
                </form>
            </div>

            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                @forelse ($notifications as $notification)
                    <div class="border-b border-gray-100 p-4 {{ is_null($notification->read_at) ? 'bg-indigo-50/40' : '' }}">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-gray-800">{{ $notification->data['message'] ?? 'Thong bao moi' }}</p>
                                <p class="mt-1 text-xs text-gray-500">{{ $notification->created_at->diffForHumans() }}</p>
                            </div>
                            <form method="POST" action="{{ route('dashboard.notifications.read', $notification->id) }}">
                                @csrf
                                <button class="rounded-md border border-gray-200 px-2.5 py-1 text-xs hover:border-indigo-300">Mo</button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-sm text-gray-500">Ban chua co thong bao nao.</div>
                @endforelse
            </div>

            <div>
                {{ $notifications->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
