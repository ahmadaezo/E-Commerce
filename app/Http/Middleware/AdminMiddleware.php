<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
     if (Auth::check() && Auth::user()->is_admin == 1) {
            return $next($request); // اسمح له بالمرور
        }

        // إذا لم يكن أدمن، ارجع له رسالة خطأ
        return response()->json(['message' => 'عذراً، أنت لا تملك صلاحيات الأدمن!'], 403);

    }
}
