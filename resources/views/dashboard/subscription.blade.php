<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Goi va lich su thanh toan</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h3 class="font-semibold text-gray-900 mb-4">Subscription</h3>
                <div class="space-y-3">
                    @forelse ($subscriptions as $sub)
                        <div class="rounded-lg border border-gray-200 p-4">
                            <p class="font-semibold">{{ $sub->plan->name }}</p>
                            <p class="text-sm text-gray-500">{{ strtoupper($sub->status) }} · {{ $sub->starts_at }} - {{ $sub->ends_at }}</p>
                        </div>
                    @empty
                        <p class="text-gray-500">Chua co subscription.</p>
                    @endforelse
                </div>
                <div class="mt-4">{{ $subscriptions->links() }}</div>
            </div>

            <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                <h3 class="font-semibold text-gray-900 mb-4">Orders</h3>
                <div class="space-y-3">
                    @forelse ($orders as $order)
                        <a href="{{ route('orders.show', $order->order_code) }}" class="block rounded-lg border border-gray-200 p-4 hover:border-indigo-300">
                            <p class="font-semibold">{{ $order->order_code }} · {{ $order->plan->name }}</p>
                            <p class="text-sm text-gray-500">{{ strtoupper($order->status) }} · {{ number_format($order->amount, 0, ',', '.') }}đ</p>
                        </a>
                    @empty
                        <p class="text-gray-500">Chua co order nao.</p>
                    @endforelse
                </div>
                <div class="mt-4">{{ $orders->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
