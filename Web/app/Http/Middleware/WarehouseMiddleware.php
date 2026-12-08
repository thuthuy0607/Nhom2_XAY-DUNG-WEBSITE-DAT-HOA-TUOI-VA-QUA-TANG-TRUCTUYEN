<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class WarehouseMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập tài khoản Nhân viên kho.');
        }

        if (!auth()->user()->isActive()) {
            auth()->logout();
            return redirect()->route('login')->with('error', 'Tài khoản của bạn đã bị tạm khóa.');
        }

        if (!auth()->user()->isWarehouse() && !auth()->user()->isAdmin()) {
            abort(403, 'Bạn không có quyền truy cập phân hệ Kho hàng.');
        }

        return $next($request);
    }
}
