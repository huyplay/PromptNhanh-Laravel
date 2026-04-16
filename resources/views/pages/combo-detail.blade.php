@extends('layouts.public')

@section('meta')
    <meta property="og:title" content="{{ $combo->title }}" />
    <meta property="og:description" content="{{ \Illuminate\Support\Str::limit($combo->description, 150) }}" />
    <meta property="og:image" content="{{ route('combo.og', $combo->slug) }}" />
    <meta property="og:type" content="article" />
    <meta property="og:url" content="{{ request()->url() }}" />
@endsection

@section('content')
<section class="container mx-auto max-w-6xl px-4 pb-20 pt-12">
    <div class="mb-6 flex flex-wrap items-center gap-3 text-sm text-slate-300">
        <a href="{{ route('explore.index') }}" class="hover:text-cyan-200">Explore</a>
        <span>/</span>
        <a href="{{ route('category.show', $combo->category->slug) }}" class="hover:text-cyan-200">{{ $combo->category->name }}</a>
    </div>

    <h1 class="text-4xl font-bold text-white">{{ $combo->title }}</h1>
    <p class="mt-4 max-w-3xl text-slate-300">{{ $combo->description }}</p>

    <div class="mt-4 flex flex-wrap gap-3">
        @auth
            <form method="POST" action="{{ route('combo.bookmark', $combo->slug) }}">
                @csrf
                <button class="rounded-lg border border-white/20 px-4 py-2 text-sm text-slate-100 hover:border-cyan-300">Luu vao Collection</button>
            </form>
        @endauth
        <a target="_blank" rel="noopener noreferrer" href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}" class="rounded-lg border border-white/20 px-4 py-2 text-sm text-slate-100 hover:border-cyan-300">Share Facebook</a>
        <a target="_blank" rel="noopener noreferrer" href="https://twitter.com/intent/tweet?text={{ urlencode($combo->title) }}&url={{ urlencode(request()->url()) }}" class="rounded-lg border border-white/20 px-4 py-2 text-sm text-slate-100 hover:border-cyan-300">Share X</a>
    </div>

    @if (session('error'))
        <div class="mt-6 rounded-xl border border-rose-400/50 bg-rose-500/10 p-3 text-sm text-rose-200">{{ session('error') }}</div>
    @endif

    @if (session('success'))
        <div class="mt-6 rounded-xl border border-emerald-400/50 bg-emerald-500/10 p-3 text-sm text-emerald-200">{{ session('success') }}</div>
    @endif

    @if (! $isUnlocked)
        <form method="POST" action="{{ route('combo.unlock', $combo->slug) }}" class="mt-6">
            @csrf
            <button type="submit" class="rounded-xl bg-cyan-300 px-5 py-3 text-sm font-semibold text-slate-900 hover:bg-cyan-200">Mo khoa combo</button>
            <p class="mt-2 text-xs text-slate-400">Combo premium can goi dang hoat dong. He thong se kiem tra luot mo theo ngay.</p>
        </form>
    @endif

    <div class="mt-10 grid gap-4">
        @foreach ($previewPrompts as $prompt)
            <article class="rounded-2xl border border-white/10 bg-slate-900/80 p-5" x-data="{copied: false}">
                <div class="mb-2 flex items-center justify-between">
                    <h2 class="font-semibold text-white">{{ $prompt->title }}</h2>
                    <button class="rounded-lg border border-white/20 px-3 py-1 text-xs hover:border-cyan-300" @click="navigator.clipboard.writeText($refs.content.innerText); copied = true; setTimeout(() => copied = false, 1200)">
                        <span x-show="!copied">Copy</span>
                        <span x-show="copied">Da copy</span>
                    </button>
                </div>
                <p x-ref="content" class="whitespace-pre-line text-sm text-slate-200">{{ $prompt->content }}</p>
            </article>
        @endforeach

        @if (! $isUnlocked && $combo->prompts->count() > 2)
            <div class="rounded-2xl border border-dashed border-cyan-300/40 bg-cyan-300/10 p-5 text-sm text-cyan-100">
                Dang xem ban preview. Nang cap goi de mo khoa them {{ $combo->prompts->count() - 2 }} prompt con lai.
            </div>
        @endif
    </div>

    <h3 class="mt-12 mb-4 text-xl font-semibold text-white">Combo lien quan</h3>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($relatedCombos as $related)
            @include('components.combo-card', ['combo' => $related])
        @endforeach
    </div>

    @if ($aiSuggestedCombos->isNotEmpty())
        <h3 class="mt-12 mb-4 text-xl font-semibold text-white">Goi y boi AI</h3>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($aiSuggestedCombos as $suggested)
                @include('components.combo-card', ['combo' => $suggested])
            @endforeach
        </div>
    @endif

    @auth
        <div class="mt-10 rounded-2xl border border-white/10 bg-slate-900/80 p-5">
            <h3 class="text-lg font-semibold text-white">Danh gia combo</h3>
            <form method="POST" action="{{ route('combo.review.store', $combo->slug) }}" class="mt-4 space-y-3">
                @csrf
                <div>
                    <label class="block text-sm text-slate-300">Rating</label>
                    <select name="rating" class="mt-1 w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-sm">
                        <option value="5">5</option>
                        <option value="4">4</option>
                        <option value="3">3</option>
                        <option value="2">2</option>
                        <option value="1">1</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm text-slate-300">Comment</label>
                    <textarea name="comment" rows="3" class="mt-1 w-full rounded-lg border border-white/10 bg-slate-950 px-3 py-2 text-sm"></textarea>
                </div>
                <button class="rounded-lg bg-cyan-300 px-4 py-2 text-sm font-semibold text-slate-900">Gui danh gia</button>
            </form>
        </div>
    @endauth
</section>
@endsection
