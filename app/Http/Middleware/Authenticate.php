<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Tentukan ke mana harus mengarahkan pengguna jika mereka tidak terautentikasi.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        // Cek jika permintaan menginginkan respons JSON (API)
        if (! $request->expectsJson()) {
            // Cek apakah URL berasal dari admin atau user
            if ($request->is('admin') || $request->is('admin/*')) {
                return '/login-admin';
            }

            // Default arahkan ke login user
            return '/login';
        }
    }
}
