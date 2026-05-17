<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Log;

class LogApiAccess
{
    public function handle($request, Closure $next)
    {
        $email = auth()->check() ? auth()->user()->email : 'guest';
        
        Log::channel('single')->info('API access', [
            'email' => $email,
            'path' => $request->path(),
            'time' => now()->toDateTimeString()
        ]);

        return $next($request);
    }
}