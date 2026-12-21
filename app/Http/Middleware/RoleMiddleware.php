<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next, ...$roles)
    {
        
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
             // Check if user has at least one of the required roles
        if (!$user->hasAnyRole($roles)) {
            if(Auth::user()->hasAnyRole('admin','super_admin','manager')){
                return redirect()->route('admin.dashboard');
            }else if(Auth::user()->hasRole('learner')){
                return redirect()->route('learner.dashboard');
            }else{
                abort(403, 'Unauthorized');
            }
        }
        return $next($request);
    }
}
