@extends('layouts.public')

@section('content')
<section class="container mx-auto max-w-6xl px-4 pb-20 pt-12">
    <div class="mb-8 rounded-3xl border border-white/10 bg-slate-900/80 p-6">
        <div class="flex items-center gap-4">
            @if ($creator->avatar)
                <img src="{{ asset('storage/' . $creator->avatar) }}" alt="avatar" class="h-14 w-14 rounded-full object-cover" />
            @else
                <div class="h-14 w-14 rounded-full bg-slate-700"></div>
            @endif
            <div>
                <h1 class="text-2xl font-bold text-white">{{ $creator->name }}</h1>
                <p class="text-sm text-slate-300">@{{ $creator->username }}</p>
                <p class="text-xs text-slate-400">{{ $followersCount }} followers · {{ $creator->points }} points</p>
            </div>
        </div>

        @auth
            @if (auth()->id() !== $creator->id)
                <form method="POST" action="{{ route('creator.follow.toggle', $creator->username) }}" class="mt-4">
                    @csrf
                    <button class="rounded-lg border border-white/20 px-4 py-2 text-sm text-slate-100 hover:border-cyan-300">
                        {{ $isFollowing ? 'Bo follow' : 'Follow creator' }}
                    </button>
                </form>
            @endif
        @endauth
        @if ($creator->bio)
            <p class="mt-4 text-slate-300">{{ $creator->bio }}</p>
        @endif
    </div>

    <h2 class="mb-4 text-xl font-semibold text-white">Combo cua creator</h2>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($combos as $combo)
            @include('components.combo-card', ['combo' => $combo])
        @empty
            <p class="text-slate-400">Creator chua co combo approved.</p>
        @endforelse
    </div>

    <div class="mt-8">{{ $combos->links() }}</div>
</section>
@endsection
