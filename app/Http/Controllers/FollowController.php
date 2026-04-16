<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FollowController extends Controller
{
    public function toggle(string $username, Request $request): RedirectResponse
    {
        $creator = User::where('username', $username)->firstOrFail();

        if ($creator->id === $request->user()->id) {
            return back()->with('error', 'Ban khong the follow chinh minh.');
        }

        $exists = DB::table('creator_followers')
            ->where('creator_id', $creator->id)
            ->where('follower_id', $request->user()->id)
            ->exists();

        if ($exists) {
            DB::table('creator_followers')
                ->where('creator_id', $creator->id)
                ->where('follower_id', $request->user()->id)
                ->delete();

            return back()->with('success', 'Da bo follow creator.');
        }

        DB::table('creator_followers')->insert([
            'creator_id' => $creator->id,
            'follower_id' => $request->user()->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Da follow creator.');
    }
}
