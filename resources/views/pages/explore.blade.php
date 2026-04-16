@extends('layouts.public')

@section('content')
<section class="container mx-auto max-w-6xl px-4 pb-20 pt-12">
    <div class="mb-7 flex items-center justify-between">
        <h1 class="text-3xl font-bold text-white">Explore Prompt Combos</h1>
        <span class="text-sm text-slate-300">{{ $combos->total() }} ket qua</span>
    </div>

    <form method="GET" class="mb-8 grid gap-3 rounded-2xl border border-white/10 bg-slate-900/80 p-4 md:grid-cols-4">
        <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Tim combo..." class="rounded-xl border border-white/10 bg-slate-950 px-3 py-2 text-sm">
        <select name="difficulty" class="rounded-xl border border-white/10 bg-slate-950 px-3 py-2 text-sm">
            <option value="">Do kho</option>
            @foreach (['beginner', 'mid', 'pro'] as $difficulty)
                <option value="{{ $difficulty }}" @selected(($filters['difficulty'] ?? '') === $difficulty)>{{ strtoupper($difficulty) }}</option>
            @endforeach
        </select>
        <select name="price_type" class="rounded-xl border border-white/10 bg-slate-950 px-3 py-2 text-sm">
            <option value="">Loai</option>
            <option value="free" @selected(($filters['price_type'] ?? '') === 'free')>Free</option>
            <option value="premium" @selected(($filters['price_type'] ?? '') === 'premium')>Premium</option>
        </select>
        <button class="rounded-xl bg-cyan-300 px-4 py-2 text-sm font-semibold text-slate-900">Loc</button>
    </form>

    <div class="mb-6 flex flex-wrap gap-2">
        @foreach ($categories as $category)
            <a href="{{ route('category.show', $category->slug) }}" class="rounded-full border border-white/20 px-3 py-1 text-xs text-slate-200 hover:border-cyan-300">{{ $category->name }}</a>
        @endforeach
    </div>

    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($combos as $combo)
            @include('components.combo-card', ['combo' => $combo])
        @empty
            <p class="text-slate-400">Khong tim thay combo phu hop.</p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $combos->links() }}
    </div>
</section>
@endsection
