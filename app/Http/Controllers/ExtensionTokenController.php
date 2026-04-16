<?php

namespace App\Http\Controllers;

use App\Models\ExtensionToken;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ExtensionTokenController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:80'],
        ]);

        $plainToken = 'ext_' . Str::random(40);

        ExtensionToken::create([
            'user_id' => $request->user()->id,
            'name' => $validated['name'] ?? 'Chrome Extension',
            'token_hash' => hash('sha256', $plainToken),
            'expires_at' => now()->addDays((int) env('EXTENSION_TOKEN_TTL_DAYS', 90)),
        ]);

        return back()->with('extension_token', $plainToken)
            ->with('success', 'Da tao extension token moi. Hay copy token ngay bay gio.');
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $token = ExtensionToken::query()
            ->where('user_id', $request->user()->id)
            ->findOrFail($id);

        $token->delete();

        return back()->with('success', 'Da thu hoi extension token.');
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->attributes->get('extension_user');

        return response()->json([
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'email' => $user->email,
                'role' => $user->role,
                'points' => $user->points,
            ],
        ]);
    }
}
