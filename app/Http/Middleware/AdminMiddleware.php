<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // return $next($request);
        // If i have separede admin table then i can use this code for admin login
        // if (!Auth::guard('admin')->check()) {
        //     return redirect()->route('admin-login')->withErrors(['error' => 'Access denied. Please log in.']);
        // }else{
        //     return $next($request);
        // }
        // If i have same user table for admin and user then i can use this code for admin login
        if (auth()->check() && auth()->user()->role === 'admin') {
            return $next($request);
        } else {
            return response()->json(['error' => 'Access denied. Admins only.'], 403);
        }
    }
}
