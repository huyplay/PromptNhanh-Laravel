@extends('layouts.public')

@section('content')
<section class="container mx-auto max-w-6xl px-4 pb-24 pt-14">
    <div class="mb-14 grid gap-10 md:grid-cols-[1.2fr_1fr] md:items-center">
        <div>
            <p class="mb-4 inline-flex rounded-full border border-cyan-300/30 bg-cyan-300/10 px-4 py-1 text-xs uppercase tracking-widest text-cyan-200">Prompt xin cho nguoi Viet</p>
            <h1 class="text-4xl font-black leading-tight text-white md:text-6xl">Prompt xin, vao viec nhanh, dung gu ban.</h1>
            <p class="mt-5 max-w-xl text-slate-300">Thu vien combo prompt cho marketing, hoc tap, coding va sang tao noi dung. Xem, copy va dung ngay tren ChatGPT, Gemini, Claude.</p>
            <div class="mt-8 flex gap-3">
                <a href="{{ route('explore.index') }}" class="rounded-xl bg-cyan-300 px-6 py-3 font-semibold text-slate-900 hover:bg-cyan-200">Kham pha combo</a>
                <a href="{{ route('pricing') }}" class="rounded-xl border border-white/20 px-6 py-3 font-semibold text-white hover:border-cyan-300">Xem bang gia</a>
            </div>
        </div>
        <div class="rounded-3xl border border-white/10 bg-slate-900/70 p-6">
            <p class="text-sm text-slate-400">Combo noi bat</p>
            <div class="mt-4 space-y-3">
                @forelse ($featuredCombos as $combo)
                    <a href="{{ route('combo.show', $combo->slug) }}" class="block rounded-xl border border-white/10 p-4 transition hover:border-cyan-300/60">
                        <p class="font-semibold text-white">{{ $combo->title }}</p>
                        <p class="mt-1 text-sm text-slate-400">{{ $combo->category->name }} · {{ strtoupper($combo->difficulty) }}</p>
                    </a>
                @empty
                    <p class="text-slate-400">Chua co du lieu noi bat.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="mb-6 flex items-end justify-between">
        <h2 class="text-2xl font-bold text-white">Moi cap nhat</h2>
        <a href="{{ route('explore.index') }}" class="text-sm text-cyan-200 hover:text-cyan-100">Xem tat ca</a>
    </div>

    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        @forelse ($latestCombos as $combo)
            @include('components.combo-card', ['combo' => $combo])
        @empty
            <p class="text-slate-400">Chua co combo nao.</p>
        @endforelse
    </div>
</section>
@endsection
