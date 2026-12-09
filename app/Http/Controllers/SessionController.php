<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SessionController extends Controller
{
    public function keepAlive(Request $request): JsonResponse
    {
        return response()->json([
            'authenticated' => Auth::check(),
            'csrf_token' => $request->session()->token(),
            'user_email' => Auth::user()?->email,
            'lifetime_minutes' => (int) config('session.lifetime', 720),
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }

    public function relogin(LoginRequest $request): JsonResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return response()->json([
            'authenticated' => true,
            'csrf_token' => $request->session()->token(),
            'user_name' => $request->user()?->name,
            'user_email' => $request->user()?->email,
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    }
}
