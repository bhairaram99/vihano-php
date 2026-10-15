<?php

namespace App\Http\Middleware;

use App\Models\RedirectRule;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandleRedirects
{
    public function handle(Request $request, Closure $next): Response
    {
        // Don't redirect admin or asset paths
        if ($request->is('admin*') || $request->is('assets*') || $request->is('build*') || $request->is('storage*')) {
            return $next($request);
        }

        $path = '/' . ltrim($request->path(), '/');

        $rule = RedirectRule::where('is_active', true)
            ->where(function ($q) use ($path) {
                $q->where('source_url', $path)
                  ->orWhere('source_url', rtrim($path, '/'))
                  ->orWhere('source_url', $path . '/');
            })
            ->first();

        if ($rule) {
            $target = $rule->target_url;

            // Loop prevention
            if ($target === $path || $target === rtrim($path, '/') || $target === $path . '/') {
                return $next($request);
            }

            // Increment hit counter silently
            $rule->increment('hits_count');

            return redirect($target, $rule->status_code);
        }

        return $next($request);
    }
}
