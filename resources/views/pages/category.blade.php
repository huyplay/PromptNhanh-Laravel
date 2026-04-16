@extends('layouts.public')

@section('content')
<section class="container mx-auto max-w-6xl px-4 pb-20 pt-12">
    <h1 class="text-3xl font-bold text-white">{{ $category->name }}</h1>
    <p class="mt-2 max-w-2xl text-slate-300">{{ $category->description }}</p>

    <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($combos as $combo)
            @include('components.combo-card', ['combo' => $combo])
        @empty
            <p class="text-slate-400">Danh muc nay chua co combo.</p>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $combos->links() }}
    </div>
</section>
@endsection
