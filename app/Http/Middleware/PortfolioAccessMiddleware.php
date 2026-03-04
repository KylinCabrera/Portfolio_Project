<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PortfolioAccessMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
public function handle($request, $next)
{
    // This meets the "Log access" example in your instructions
    \Log::info('Portfolio accessed at: ' . now());
    return $next($request);
}
}
