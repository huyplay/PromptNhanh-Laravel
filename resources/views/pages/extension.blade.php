@extends('layouts.public')

@section('content')
<section class="container mx-auto max-w-5xl px-4 pb-20 pt-12">
    <h1 class="text-4xl font-bold text-white">PromptNhanh Extension (Phase 3)</h1>
    <p class="mt-3 max-w-3xl text-slate-300">Chrome extension MVP dang duoc xay dung. Ban co the dung API extension de tim combo, lay prompt va fill variable tu template.</p>

    <div class="mt-8 grid gap-4 md:grid-cols-2">
        <div class="rounded-2xl border border-white/10 bg-slate-900/80 p-5">
            <p class="text-sm font-semibold text-cyan-200">API search</p>
            <p class="mt-2 text-xs text-slate-300">GET /api/ext/search?q=marketing</p>
        </div>
        <div class="rounded-2xl border border-white/10 bg-slate-900/80 p-5">
            <p class="text-sm font-semibold text-cyan-200">API combo detail</p>
            <p class="mt-2 text-xs text-slate-300">GET /api/ext/combo/{slug}</p>
        </div>
        <div class="rounded-2xl border border-white/10 bg-slate-900/80 p-5 md:col-span-2">
            <p class="text-sm font-semibold text-cyan-200">API fill variables</p>
            <p class="mt-2 text-xs text-slate-300">POST /api/ext/fill-variables with payload: template + variables</p>
        </div>
        <div class="rounded-2xl border border-white/10 bg-slate-900/80 p-5">
            <p class="text-sm font-semibold text-cyan-200">API smart fill (token)</p>
            <p class="mt-2 text-xs text-slate-300">POST /api/ext/smart-fill with template + variables + context</p>
        </div>
        <div class="rounded-2xl border border-white/10 bg-slate-900/80 p-5">
            <p class="text-sm font-semibold text-cyan-200">API ask AI (token)</p>
            <p class="mt-2 text-xs text-slate-300">POST /api/ext/ask-ai with need</p>
        </div>
        <div class="rounded-2xl border border-white/10 bg-slate-900/80 p-5">
            <p class="text-sm font-semibold text-cyan-200">API quality score (token)</p>
            <p class="mt-2 text-xs text-slate-300">POST /api/ext/quality-score with title + description + prompt_content</p>
        </div>
        <div class="rounded-2xl border border-white/10 bg-slate-900/80 p-5">
            <p class="text-sm font-semibold text-cyan-200">API extension profile (token)</p>
            <p class="mt-2 text-xs text-slate-300">GET /api/ext/me</p>
        </div>
    </div>

    <div class="mt-8 rounded-2xl border border-white/10 bg-slate-900/80 p-5">
        <h2 class="text-xl font-semibold text-white">Load Extension MVP</h2>
        <ol class="mt-3 list-decimal space-y-1 pl-5 text-sm text-slate-300">
            <li>Mo Chrome va vao chrome://extensions</li>
            <li>Bat Developer mode</li>
            <li>Chon Load unpacked va tro den thu muc public/extension</li>
            <li>Mo popup, nhap Base URL + Extension Token de su dung API</li>
        </ol>
    </div>

    @auth
        <div class="mt-10 rounded-2xl border border-white/10 bg-slate-900/80 p-5">
            <h2 class="text-xl font-semibold text-white">Extension Token</h2>
            <p class="mt-2 text-sm text-slate-300">Tao token de extension goi endpoint bao mat: GET /api/ext/me.</p>

            @if (session('success'))
                <div class="mt-4 rounded-lg border border-emerald-400/50 bg-emerald-500/10 p-3 text-sm text-emerald-200">{{ session('success') }}</div>
            @endif

            @if (session('extension_token'))
                <div class="mt-4 rounded-lg border border-cyan-400/50 bg-cyan-500/10 p-3 text-sm text-cyan-200">
                    Token moi: <span class="font-semibold">{{ session('extension_token') }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('dashboard.extension-tokens.store') }}" class="mt-5 flex flex-wrap gap-3">
                @csrf
                <input name="name" type="text" placeholder="Ten token (optional)" class="min-w-60 flex-1 rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-sm" />
                <button class="rounded-lg bg-cyan-300 px-4 py-2 text-sm font-semibold text-slate-900">Tao token</button>
            </form>

            <div class="mt-5 space-y-2">
                @forelse (auth()->user()->extensionTokens()->latest()->get() as $token)
                    <div class="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-white/10 px-3 py-2 text-sm text-slate-200">
                        <div>
                            <p class="font-medium">{{ $token->name }}</p>
                            <p class="text-xs text-slate-400">Het han: {{ optional($token->expires_at)->format('d/m/Y H:i') ?? 'Khong' }} · Last used: {{ optional($token->last_used_at)->diffForHumans() ?? 'Chua dung' }}</p>
                        </div>
                        <form method="POST" action="{{ route('dashboard.extension-tokens.destroy', $token->id) }}">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-lg border border-rose-300/50 px-3 py-1.5 text-xs text-rose-200">Thu hoi</button>
                        </form>
                    </div>
                @empty
                    <p class="text-sm text-slate-400">Chua co token nao.</p>
                @endforelse
            </div>
        </div>
    @endauth
</section>
@endsection
