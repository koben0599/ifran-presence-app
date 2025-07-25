<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CoordinateurMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->role === 'coordinateur') {
            return $next($request);
        }

        if (auth()->check()) {
            return redirect('/')->with('error', 'Accès non autorisé');
        }
        
        return redirect()->route('login')->with('error', 'Accès non autorisé');
    }
}
