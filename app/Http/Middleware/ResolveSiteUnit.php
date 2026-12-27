<?php

namespace App\Http\Middleware;

use App\Models\Unit;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class ResolveSiteUnit
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = strtolower($request->getHost());

        $unit = Cache::remember("site_unit:{$host}", 300, function () use ($host) {
            return Unit::query()
                ->where('domain', $host)
                ->where('is_active', true)
                ->first();
        });

        // Fallback saat uji lokal (127.0.0.1 / localhost) lewat query ?unit=paud
        if (! $unit && in_array($host, ['127.0.0.1', 'localhost'], true)) {
            $code = $request->query('unit', 'yayasan');
            $unit = Unit::query()->where('code', $code)->first();
        }

        abort_if(! $unit, 404);

        app()->instance('currentUnit', $unit);
        view()->share('currentUnit', $unit);

        return $next($request);
    }
}