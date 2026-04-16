@extends('layouts.public')

@section('content')
<section class="container mx-auto max-w-5xl px-4 pb-20 pt-12">
    <h1 class="text-3xl font-bold text-white">Leaderboard Creators</h1>
    <p class="mt-2 text-slate-300">Bang xep hang creator dua tren points va so combo approved.</p>

    <div class="mt-8 overflow-hidden rounded-2xl border border-white/10 bg-slate-900/80">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-slate-800/70 text-slate-300">
                <tr>
                    <th class="px-4 py-3">#</th>
                    <th class="px-4 py-3">Creator</th>
                    <th class="px-4 py-3">Points</th>
                    <th class="px-4 py-3">Approved combos</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($creators as $index => $creator)
                    <tr class="border-t border-white/10">
                        <td class="px-4 py-3 text-slate-300">{{ $index + 1 }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('creator.profile', $creator->username) }}" class="font-semibold text-cyan-200 hover:text-cyan-100">{{ $creator->name }}</a>
                        </td>
                        <td class="px-4 py-3 text-white">{{ $creator->points }}</td>
                        <td class="px-4 py-3 text-slate-300">{{ $creator->approved_combos_count }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-slate-400">Chua co du lieu leaderboard.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
