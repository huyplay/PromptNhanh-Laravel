@php
    $isPremium = $combo->price_type === 'premium';
@endphp

<article class="group relative overflow-hidden rounded-2xl border border-white/10 bg-slate-900/80 p-5 shadow-xl shadow-slate-950/20 transition hover:-translate-y-1 hover:border-cyan-300/50">
    <div class="mb-3 flex items-center justify-between text-xs">
        <span class="rounded-full border border-white/20 px-3 py-1 text-slate-300">{{ $combo->category->name }}</span>
        <span class="rounded-full px-3 py-1 {{ $isPremium ? 'bg-amber-400 text-slate-900' : 'bg-emerald-400 text-slate-900' }} font-semibold">{{ $isPremium ? 'Premium' : 'Free' }}</span>
    </div>

    <h3 class="mb-2 text-lg font-semibold text-white">{{ $combo->title }}</h3>
    <p class="line-clamp-3 text-sm text-slate-300">{{ $combo->description }}</p>

    <div class="mt-4 flex items-center justify-between text-xs text-slate-400">
        <span>{{ strtoupper($combo->difficulty) }}</span>
        <span>{{ $combo->download_count }} luot tai</span>
    </div>

    <a href="{{ route('combo.show', $combo->slug) }}" class="absolute inset-0" aria-label="Xem combo {{ $combo->title }}"></a>
</article>
