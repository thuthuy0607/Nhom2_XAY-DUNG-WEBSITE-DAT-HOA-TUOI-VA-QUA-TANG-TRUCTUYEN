<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Phân hệ Kho hàng' }} - Bloom & Gift Warehouse</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-slate-50 text-slate-800 flex min-h-screen overflow-x-hidden">
    <div id="warehouse-backdrop" onclick="toggleWarehouseSidebar()" class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden"></div>

    <aside id="warehouse-sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-amber-950 text-amber-50 flex-shrink-0 flex flex-col justify-between transform -translate-x-full lg:translate-x-0 lg:static transition-transform duration-200">
        <div class="overflow-y-auto">
            <div class="h-16 flex items-center justify-between px-6 border-b border-amber-900">
                <a href="{{ route('warehouse.dashboard') }}" class="flex items-center space-x-3">
                    <div class="w-9 h-9 rounded-xl bg-amber-500 text-amber-950 flex items-center justify-center font-bold">
                        <i class="fa-solid fa-warehouse"></i>
                    </div>
                    <div>
                        <span class="font-extrabold text-sm text-white block">KHO HÀNG HOA</span>
                        <span class="text-[10px] text-amber-300 block">Warehouse Portal</span>
                    </div>
                </a>
                <button type="button" onclick="toggleWarehouseSidebar()" class="lg:hidden text-amber-300">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <nav class="mt-6 px-4 space-y-1.5 text-sm">
                <a href="{{ route('warehouse.dashboard') }}"
                   class="flex items-center px-4 py-2.5 font-semibold rounded-xl {{ request()->routeIs('warehouse.dashboard') ? 'bg-amber-500 text-amber-950' : 'text-amber-100 hover:bg-amber-900' }}">
                    <i class="fa-solid fa-gauge w-6"></i> Tổng quan kho
                </a>
                <a href="{{ route('warehouse.inventory.index') }}"
                   class="flex items-center px-4 py-2.5 font-semibold rounded-xl {{ request()->routeIs('warehouse.inventory.*') ? 'bg-amber-500 text-amber-950' : 'text-amber-100 hover:bg-amber-900' }}">
                    <i class="fa-solid fa-boxes-stacked w-6"></i> Hàng tồn & Chất lượng
                </a>
                <a href="{{ route('warehouse.imports.index') }}"
                   class="flex items-center px-4 py-2.5 font-semibold rounded-xl {{ request()->routeIs('warehouse.imports.*') ? 'bg-amber-500 text-amber-950' : 'text-amber-100 hover:bg-amber-900' }}">
                    <i class="fa-solid fa-file-import w-6"></i> Phiếu nhập kho
                </a>
                <a href="{{ route('warehouse.exports.index') }}"
                   class="flex items-center px-4 py-2.5 font-semibold rounded-xl {{ request()->routeIs('warehouse.exports.*') ? 'bg-amber-500 text-amber-950' : 'text-amber-100 hover:bg-amber-900' }}">
                    <i class="fa-solid fa-file-export w-6"></i> Phiếu xuất kho
                </a>
                <a href="{{ route('warehouse.audits.index') }}"
                   class="flex items-center px-4 py-2.5 font-semibold rounded-xl {{ request()->routeIs('warehouse.audits.*') ? 'bg-amber-500 text-amber-950' : 'text-amber-100 hover:bg-amber-900' }}">
                    <i class="fa-solid fa-clipboard-list w-6"></i> Phiếu kiểm kê
                </a>
                <a href="{{ route('warehouse.transactions.index') }}"
                   class="flex items-center px-4 py-2.5 font-semibold rounded-xl {{ request()->routeIs('warehouse.transactions.*') ? 'bg-amber-500 text-amber-950' : 'text-amber-100 hover:bg-amber-900' }}">
                    <i class="fa-solid fa-clock-rotate-left w-6"></i> Lịch sử giao dịch kho
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-amber-900 bg-amber-950/80">
            <div class="flex items-center justify-between">
                <div class="min-w-0">
                    <p class="text-xs font-bold text-white truncate">{{ auth()->user()->full_name }}</p>
                    <p class="text-[10px] text-amber-300 uppercase">{{ auth()->user()->role?->name ?? 'Nhân viên kho' }}</p>
                </div>
                <a href="{{ route('home') }}" target="_blank" class="text-amber-300 hover:text-white p-1.5" title="Xem cửa hàng">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </a>
            </div>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0 min-h-screen">
        <header class="bg-white border-b h-16 flex items-center justify-between px-4 sm:px-6 sticky top-0 z-20">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="toggleWarehouseSidebar()" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <h1 class="text-base sm:text-lg font-bold text-slate-800 truncate">@yield('page_title', 'Phân hệ Quản lý Kho')</h1>
            </div>
            <div class="flex items-center gap-3">
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="text-xs bg-slate-800 text-white font-bold px-3 py-1.5 rounded-lg">Trang Admin</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs text-rose-600 font-bold bg-rose-50 hover:bg-rose-100 px-3 py-1.5 rounded-lg">
                        <i class="fa-solid fa-arrow-right-from-bracket mr-1"></i> Đăng xuất
                    </button>
                </form>
            </div>
        </header>

        <div class="px-4 sm:px-6 mt-4">
            @if(session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-xl text-emerald-800 text-xs font-semibold mb-3">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-rose-50 border-l-4 border-rose-500 p-4 rounded-xl text-rose-800 text-xs font-semibold mb-3">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="bg-rose-50 border-l-4 border-rose-500 p-4 rounded-xl text-rose-800 text-xs mb-3">
                    <ul class="list-disc pl-4 space-y-0.5">
                        @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
                    </ul>
                </div>
            @endif
        </div>

        <main class="flex-1 p-4 sm:p-6">
            @yield('content')
        </main>

        <footer id="warehouse-footer" class="bg-white border-t px-6 py-4 text-xs text-slate-500 flex justify-between">
            <span>Bloom &amp; Gift Warehouse Control System</span>
            <span>Mọi biến động tồn kho đều ghi nhận qua chứng từ</span>
        </footer>
    </div>

    <script>
        function toggleWarehouseSidebar() {
            document.getElementById('warehouse-sidebar')?.classList.toggle('-translate-x-full');
            document.getElementById('warehouse-backdrop')?.classList.toggle('hidden');
        }
    </script>
    @stack('scripts')
</body>
</html>
