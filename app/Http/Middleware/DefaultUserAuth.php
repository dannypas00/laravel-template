<?php

namespace App\Http\Middleware;

use App\Models\User;
use Auth;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Use a default user (created by DatabaseSeeder) in local envs to skip auth flow
 */
class DefaultUserAuth
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (app()->isLocal() && config('auth.use_default_user', false)) {
            Auth::setUser(User::first());
        }

        return $next($request);
    }
}
