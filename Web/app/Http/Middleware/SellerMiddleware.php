<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SellerMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập để truy cập Kênh Người bán.');
        }

        if (!auth()->user()->isSeller()) {
            abort(403, 'Tài khoản của bạn không có quyền truy cập Kênh Người bán (Seller Portal).');
        }

        if (!auth()->user()->isActive()) {
            auth()->logout();
            return redirect()->route('login')->with('error', 'Tài khoản của bạn đã bị tạm khóa. Vui lòng liên hệ ban quản trị.');
        }

        return $next($request);
    }
}
