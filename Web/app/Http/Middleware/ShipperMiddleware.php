<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ShipperMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập tài khoản Nhân viên giao hoa.');
        }

        if (!auth()->user()->isActive()) {
            auth()->logout();
            return redirect()->route('login')->with('error', 'Tài khoản của bạn đã bị tạm khóa.');
        }

        if (!auth()->user()->isShipper() && !auth()->user()->isAdmin()) {
            abort(403, 'Bạn không có quyền truy cập phân hệ Giao hoa.');
        }

        return $next($request);
    }
}
