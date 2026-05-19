<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    //
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!Auth::check()) {
            return redirect('login');
        }

        $user = Auth::user();

        // Pastikan di model User.php ada public function userRole()
        if (!$user->userRole) {
            abort(403, 'User tidak memiliki role yang valid.');
        }
        $userPeran = $user->userRole->peran;

        if (in_array($userPeran, $roles)) {
            return $next($request);
        }
        abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
    }
}
