<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // تحقق إذا المستخدم مسجل دخول
        if (!Auth::check()) {
            return redirect('/login'); // أو أي صفحة تسجيل دخول عندك
        }

        // تحقق إذا المستخدم Admin
        if (!Auth::user()->isAdmin()) { // لو عندك عمود isAdmin في جدول users
           return redirect('/')->with('error', 'You are not authorized');
        }

        return $next($request);
    }
}
