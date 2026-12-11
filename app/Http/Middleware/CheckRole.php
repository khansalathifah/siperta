<?php

namespace App\Http\Middleware;

use App\Http\Controllers\UserController;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CekRoleEmail
{
    public function handle(Request $request, Closure $next, string $roleYangDiizinkan)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $roleUser = (new UserController)->deteksiRoleDariEmail(Auth::user()->email);

        if ($roleUser !== $roleYangDiizinkan) {
            abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        }

        return $next($request);
    }
}