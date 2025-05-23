<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class ReviewerOnly
{
    public function handle($request, Closure $next)
    {
        if (Auth::check() && Auth::user()->role === 'reviewer') {
            return $next($request);
        }
        return redirect('/')->with('gagal', 'Akses ditolak.');
    }
}
