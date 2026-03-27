<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Session;


class checkThirdPartyAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
   public function handle($request, Closure $next)
    {
        if (!Session::has('user')) {
            return redirect()->route('login');
        }
        

        return $next($request);
    }
}
