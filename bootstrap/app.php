<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (HttpExceptionInterface $e, Request $request) {
            if ($e->getStatusCode() !== 419) {
                return null;
            }

            if ($request->hasSession()) {
                $request->session()->regenerateToken();
            }

            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'message' => 'Sesi Anda telah berakhir. Silakan masuk kembali.',
                    'authenticated' => auth()->check(),
                    'csrf_token' => $request->hasSession() ? $request->session()->token() : csrf_token(),
                ], 419);
            }

            $fileKeys = array_keys($request->allFiles());
            $safeInput = $request->except(array_merge(
                ['password', 'password_confirmation', 'current_password', '_token'],
                $fileKeys
            ));

            if (auth()->check()) {
                return redirect()
                    ->back()
                    ->withInput($safeInput)
                    ->with('warning', 'Token keamanan halaman sempat kedaluwarsa dan telah diperbarui otomatis. Data yang Anda isi tetap tersimpan — silakan klik tombol simpan sekali lagi.');
            }

            if ($request->is('login')) {
                return redirect()
                    ->route('login')
                    ->withInput($request->only('email', 'remember'))
                    ->with('warning', 'Halaman login sempat kedaluwarsa dan telah diperbarui otomatis. Silakan klik Masuk kembali.');
            }

            $referer = $request->headers->get('referer');
            if ($referer && $request->hasSession()) {
                $refererHost = parse_url($referer, PHP_URL_HOST);
                if ($refererHost === $request->getHost()) {
                    $path = parse_url($referer, PHP_URL_PATH) ?: '/dashboard';
                    $query = parse_url($referer, PHP_URL_QUERY);
                    $request->session()->put('url.intended', $path.($query ? '?'.$query : ''));
                }
            }

            return redirect()
                ->route('login')
                ->with('warning', 'Sesi Anda telah berakhir karena tidak aktif terlalu lama. Silakan masuk kembali — draft isian terakhir Anda tersimpan otomatis di browser.');
        });
    })->create();
