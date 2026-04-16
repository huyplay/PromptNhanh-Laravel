@extends('layouts.public')

@section('content')
<section class="container mx-auto max-w-6xl px-4 pb-20 pt-12">
    <h1 class="text-center text-4xl font-black text-white">Bang Gia PromptNhanh</h1>
    <p class="mx-auto mt-4 max-w-2xl text-center text-slate-300">Bat dau mien phi, nang cap khi can dung nhieu combo va tinh nang nang cao.</p>

    @if (session('error'))
        <div class="mx-auto mt-6 max-w-2xl rounded-xl border border-rose-400/50 bg-rose-500/10 p-3 text-sm text-rose-200">{{ session('error') }}</div>
    @endif

    <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
        @foreach ($plans as $plan)
            @include('components.plan-card', ['plan' => $plan])
        @endforeach
    </div>
</section>
@endsection
