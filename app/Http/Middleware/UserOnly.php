<?php

// app/Http/Middleware/UserOnly.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class UserOnly
{
    public function handle($request, Closure $next)
    {
            if (Auth::check() && Auth::user()->role === 'user') {
                return $next($request);
            }
        return redirect('/')->with('gagal', 'Akses ditolak.');
    }
}
