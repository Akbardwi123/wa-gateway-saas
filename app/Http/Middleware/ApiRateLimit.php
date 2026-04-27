<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Cache\RateLimiter;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiRateLimit
{
    protected RateLimiter $limiter;

    /**
     * Maximum requests per minute per API key.
     */
    protected int $maxAttempts = 60;

    /**
     * Decay time in seconds (1 minute).
     */
    protected int $decaySeconds = 60;

    public function __construct(RateLimiter $limiter)
    {
        $this->limiter = $limiter;
    }

    public function handle(Request $request, Closure $next): Response
    {
        $apiKey = $request->attributes->get('api_key');

        // Build a unique rate limit key per API key
        $rateLimitKey = 'api_rate_limit:' . ($apiKey ? $apiKey->id : $request->ip());

        if ($this->limiter->tooManyAttempts($rateLimitKey, $this->maxAttempts)) {
            $retryAfter = $this->limiter->availableIn($rateLimitKey);

            return response()->json([
                'success' => false,
                'message' => "Terlalu banyak request. Coba lagi dalam {$retryAfter} detik.",
                'retry_after' => $retryAfter,
            ], 429)->withHeaders([
                'X-RateLimit-Limit' => $this->maxAttempts,
                'X-RateLimit-Remaining' => 0,
                'X-RateLimit-Reset' => now()->addSeconds($retryAfter)->getTimestamp(),
                'Retry-After' => $retryAfter,
            ]);
        }

        $this->limiter->hit($rateLimitKey, $this->decaySeconds);

        $response = $next($request);

        // Add rate limit headers to successful responses
        return $response->withHeaders([
            'X-RateLimit-Limit' => $this->maxAttempts,
            'X-RateLimit-Remaining' => $this->limiter->remaining($rateLimitKey, $this->maxAttempts),
            'X-RateLimit-Reset' => now()->addSeconds($this->decaySeconds)->getTimestamp(),
        ]);
    }
}
