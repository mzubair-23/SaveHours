<?php

use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(SecurityHeaders::class);
        // Checked by AllowProductPages instead.
        $middleware->preventRequestForgery(except: ['product-enquiries']);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // Plain-English messages for the website forms.
        $exceptions->render(function (HttpException $e, Request $request) {
            $message = match ($e->getStatusCode()) {
                413 => 'That file is too large. Please attach one up to 5 MB.',
                419 => 'This page has been open for a while. Please refresh it and try again.',
                429 => 'Too many attempts. Please wait a few minutes and try again.',
                default => null,
            };

            return $message && $request->expectsJson()
                ? response()->json(['success' => false, 'message' => $message], $e->getStatusCode(), $e->getHeaders())
                : null;
        });
    })->create();
