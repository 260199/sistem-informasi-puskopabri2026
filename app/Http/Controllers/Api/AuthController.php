<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:100'],
            'password' => ['required', 'string', 'max:255'],
        ]);

        $username = Str::lower(trim($data['username']));
        $throttleKey = 'login:'.$username.'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return response()->json([
                'message' => "Terlalu banyak percobaan login gagal. Akun dikunci sementara selama {$seconds} detik.",
                'retry_after' => $seconds,
            ], 429);
        }

        $user = User::whereRaw('LOWER(username) = ?', [$username])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            RateLimiter::hit($throttleKey, 60);
            return response()->json([
                'message' => 'Username atau password salah.',
                'attempts_left' => max(0, 5 - RateLimiter::attempts($throttleKey)),
            ], 401);
        }

        if ($user->status !== 'Aktif') {
            return response()->json([
                'message' => 'Akun ini sedang nonaktif. Hubungi Super Admin.',
            ], 403);
        }

        RateLimiter::clear($throttleKey);
        Auth::login($user, true);
        $request->session()->regenerate();

        return response()->json([
            'user' => $user->toFrontendArray(),
            'csrfToken' => csrf_token(),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'ok' => true,
            'csrfToken' => csrf_token(),
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user();
        return response()->json([
            'user' => $user?->toFrontendArray(),
            'csrfToken' => csrf_token(),
        ]);
    }
}
