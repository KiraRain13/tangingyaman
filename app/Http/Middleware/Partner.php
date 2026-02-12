<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class Partner
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::user()->role === 'partner') {
            return $next($request);
        } else if (Auth::user()->role === 'employee') {
            return redirect('employee/profile');
        } else if (Auth::user()->role === 'admin') {
            return redirect('admin/profile');
        } else {
            return redirect('login');
        }
    }
}
