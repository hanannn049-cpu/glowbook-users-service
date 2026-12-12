<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class SsoController extends Controller
{
    public function launch(Request $request, string $destination)
    {
        $user = $request->user();

        abort_unless($user && $user->is_active, 403);

        $role = $user->role;

        $target = config(
            "glowbook.links.{$role}.{$destination}"
        );

        abort_unless(
            is_string($target) && filter_var($target, FILTER_VALIDATE_URL),
            404
        );

        $code = Str::random(64);

        Cache::put(
            'sso:' . hash('sha256', $code),
            [
                'user_id' => $user->id,
                'destination' => $destination,
                'role' => $role,
            ],
            now()->addSeconds(60)
        );

        $separator = str_contains($target, '?')
            ? '&'
            : '?';

        return redirect()->away(
            $target . $separator . 'sso_code=' . urlencode($code)
        )->header('Referrer-Policy', 'no-referrer');
    }

    public function exchange(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:64',
        ]);

        $key = 'sso:' . hash(
            'sha256',
            $request->input('code')
        );

        $data = Cache::lock($key . ':lock', 10)
            ->block(3, function () use ($key) {

                return Cache::pull($key);

            });

        if (!$data) {
            return response()->json([
                'message' => 'Invalid or expired login code.'
            ], 401);
        }

        $user = User::find($data['user_id']);

        if (
            !$user ||
            !$user->is_active ||
            $user->role !== $data['role']
        ) {
            return response()->json([
                'message' => 'Unauthorized account.'
            ], 403);
        }

        $token = $user->createToken(
            'glowbook-sso',
            ['*'],
            now()->addHours(2)
        )->plainTextToken;

        return response()->json([
            'token' => $token,
            'token_type' => 'Bearer',

            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'is_active' => $user->is_active,
                'beautician_id' =>
                    $user->beauticianProfile?->id,
            ],
        ])->header('Cache-Control', 'no-store');
    }
}
