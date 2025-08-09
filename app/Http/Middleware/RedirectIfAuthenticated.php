<?php


namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
// use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string[]  ...$guards
     * @return \Illuminate\Http\Response|\Illuminate\Contracts\Auth\Authenticatable|\Illuminate\Http\RedirectResponse|null
     */
    public function handle(Request $request, Closure $next, string ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                // Check if user is admin
                if (Auth::user()->email === 'admin@vampior.com') {
                    return redirect('/admin/dashboard');
                }
                return redirect('/tickets');
            }
        }

        return $next($request);
    }
}
