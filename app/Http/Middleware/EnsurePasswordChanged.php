<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePasswordChanged
{
    /**
     * Routes a user may still reach while a password change is pending.
     */
    protected array $except = [
        'password.change',
        'password.change.update',
        'logout',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->must_change_password && ! $request->routeIs(...$this->except)) {
            if ($request->expectsJson()) {
                abort(403, 'You must change your password before continuing.');
            }

            return redirect()->route('password.change');
        }

        return $next($request);
    }
}
