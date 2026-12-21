<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ViewAsLearner
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && session()->has('impersonating_learner')) {
            $learnerRole = Role::where('name', 'learner')->first();
            
            if ($learnerRole) {
                // Overwrite roles in memory for this request
                Auth::user()->setRelation('roles', collect([$learnerRole]));
            }
        }

        return $next($request);
    }
}
