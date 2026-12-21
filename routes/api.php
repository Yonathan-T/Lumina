<?php
Route::webhooks('/webhook/polar');
Route::post('/webhooks/github', [\App\Http\Controllers\GitHubWebhookController::class, 'handle']);

$verifyToken = function (\Illuminate\Http\Request $request, array $expectedTokens): void {
    $providedToken = $request->bearerToken() ?: $request->header('X-Health-Token');

    foreach ($expectedTokens as $expected) {
        if (!empty($expected) && !empty($providedToken) && hash_equals((string) $expected, (string) $providedToken)) {
            return;
        }
    }

    abort(404);
};

$verifyCronToken = fn (\Illuminate\Http\Request $request) => $verifyToken($request, [
    config('services.cron.secret'),
]);

$verifyHealthToken = fn (\Illuminate\Http\Request $request) => $verifyToken($request, [
    config('services.health.token'),
    config('services.cron.secret'),
]);

Route::get('/ping', function (\Illuminate\Http\Request $request) use ($verifyHealthToken) {
    $verifyHealthToken($request);

    $dbStatus = 'ok';
    $dbLatencyMs = 0;

    try {
        $start = microtime(true);
        \Illuminate\Support\Facades\DB::select('SELECT 1');
        $dbLatencyMs = round((microtime(true) - $start) * 1000, 2);
    } catch (\Throwable $e) {
        return response()->json([
            'status' => 'degraded',
            'database' => 'disconnected',
            'error' => $e->getMessage(),
        ], 500);
    }

    return response()->json([
        'status' => 'ok',
        'database' => $dbStatus,
        'db_latency_ms' => $dbLatencyMs,
        'timestamp' => now()->toIso8601String(),
    ]);
});

Route::get('/blogs/fetch', function (\Illuminate\Http\Request $request) use ($verifyCronToken) {
    $verifyCronToken($request);

    try {
        \Illuminate\Support\Facades\Artisan::call('blogs:fetch');
        $output = \Illuminate\Support\Facades\Artisan::output();

        return response()->json([
            'status' => 'success',
            'output' => trim($output),
            'timestamp' => now()->toIso8601String(),
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage(),
        ], 500);
    }
});

Route::get('/reminders/daily', function (\Illuminate\Http\Request $request) use ($verifyCronToken) {
    $verifyCronToken($request);

    try {
        \Illuminate\Support\Facades\Artisan::call('reminders:daily');
        $output = \Illuminate\Support\Facades\Artisan::output();

        return response()->json([
            'status' => 'success',
            'output' => trim($output),
            'timestamp' => now()->toIso8601String(),
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage(),
        ], 500);
    }
});

Route::get('/reminders/streak', function (\Illuminate\Http\Request $request) use ($verifyCronToken) {
    $verifyCronToken($request);

    try {
        \Illuminate\Support\Facades\Artisan::call('reminders:streak');
        $output = \Illuminate\Support\Facades\Artisan::output();

        return response()->json([
            'status' => 'success',
            'output' => trim($output),
            'timestamp' => now()->toIso8601String(),
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage(),
        ], 500);
    }
});
