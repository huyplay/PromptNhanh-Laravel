<article class="relative rounded-3xl border {{ $plan->is_popular ? 'border-cyan-300/80' : 'border-white/10' }} bg-slate-900/90 p-6 shadow-lg">
    @if ($plan->is_popular)
        <span class="absolute -top-3 right-6 rounded-full bg-cyan-300 px-3 py-1 text-xs font-semibold text-slate-900">Pho bien</span>
    @endif

    <h3 class="text-lg font-semibold text-white">{{ $plan->name }}</h3>
    <p class="mt-3 text-4xl font-bold text-white">{{ number_format($plan->price, 0, ',', '.') }}đ</p>
    <p class="mt-1 text-sm text-slate-400">{{ $plan->duration_days }} ngay</p>

    <ul class="mt-5 space-y-2 text-sm text-slate-300">
        <li>{{ $plan->daily_download_limit > 9999 ? 'Khong gioi han' : $plan->daily_download_limit . ' combo/ngay' }}</li>
        @foreach ($plan->features ?? [] as $feature)
            <li>{{ $feature }}</li>
        @endforeach
    </ul>

    @auth
        <form method="POST" action="{{ route('checkout', $plan->slug) }}">
            @csrf
            <button type="submit" class="mt-6 w-full rounded-xl bg-white/90 px-4 py-2 font-semibold text-slate-900 hover:bg-white">Chon goi</button>
        </form>
    @else
        <a href="{{ route('login') }}" class="mt-6 block w-full rounded-xl bg-white/90 px-4 py-2 text-center font-semibold text-slate-900 hover:bg-white">Dang nhap de mua goi</a>
    @endauth
</article>
