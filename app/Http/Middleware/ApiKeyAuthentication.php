<?php

namespace App\Http\Middleware;

use App\Models\ApiKey;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiKeyAuthentication
{
    public function handle(Request $request, Closure $next): Response
    {
        $key = $request->header('X-API-Key');

        if (!$key) {
            return response()->json([
                'success' => false,
                'message' => 'API Key diperlukan. Sertakan header X-API-Key.',
            ], 401);
        }

        $apiKey = ApiKey::findByKey($key);

        if (!$apiKey) {
            return response()->json([
                'success' => false,
                'message' => 'API Key tidak valid atau sudah dinonaktifkan.',
            ], 401);
        }

        // Attach api_key to request for use in controllers
        $request->attributes->set('api_key', $apiKey);

        return $next($request);
    }
}
