<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware untuk memeriksa permission user, bukan nama role.
 *
 * Pemakaian di routes/web.php:
 *   Route::get('/employees', [EmployeeController::class, 'index'])
 *        ->middleware('permission:employee.view');
 *
 * Prinsip dari blueprint: permission berbentuk "module.action" dan
 * TIDAK di-hardcode berdasarkan nama role — jadi role apa pun yang
 * memiliki permission tsb otomatis bisa mengakses.
 */
class CheckPermission
{
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(401, 'Silakan login terlebih dahulu.');
        }

        // Super Admin selalu lolos semua permission.
        if ($user->hasRole('Super Admin')) {
            return $next($request);
        }

        if (! $user->hasPermission($permission)) {
            abort(403, "Anda tidak memiliki akses: {$permission}");
        }

        return $next($request);
    }
}
