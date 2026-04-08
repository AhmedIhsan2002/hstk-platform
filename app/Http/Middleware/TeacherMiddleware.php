<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeacherMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->user_type == 'teacher') {
            return $next($request);
        }

        return redirect('/')->with('error', 'ليس لديك صلاحية الوصول لهذه الصفحة');
    }
}
