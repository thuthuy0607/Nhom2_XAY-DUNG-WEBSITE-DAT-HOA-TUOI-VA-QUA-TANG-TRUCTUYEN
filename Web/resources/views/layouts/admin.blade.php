<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Quản trị hệ thống' }} - Admin E-Commerce</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body class="bg-gray-100 text-gray-800 flex min-h-screen overflow-x-hidden">
    <!-- Mobile Sidebar Backdrop -->
    <div id="admin-sidebar-backdrop" onclick="toggleAdminSidebar()" class="fixed inset-0 bg-black/50 z-30 hidden lg:hidden"></div>

    <!-- Sidebar -->
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-slate-900 text-white flex-shrink-0 flex flex-col justify-between transform -translate-x-full lg:translate-x-0 lg:static transition-transform duration-200">
        <div class="overflow-y-auto">
            <div class="h-16 flex items-center justify-between px-6 border-b border-slate-800">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3">
                    <div class="w-8 h-8 rounded bg-indigo-500 flex items-center justify-center font-bold">
                        <i class="fa-solid fa-store"></i>
                    </div>
                    <span class="font-bold text-lg text-white">ADMIN PORTAL</span>
                </a>
                <button type="button" onclick="toggleAdminSidebar()" class="lg:hidden text-slate-400 hover:text-white">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <nav class="mt-6 px-4 space-y-1">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                    <i class="fa-solid fa-chart-line w-6"></i> Tổng quan (Dashboard)
                </a>

                <a href="{{ route('admin.orders.index') }}"
                   class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('admin.orders.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                    <i class="fa-solid fa-receipt w-6"></i> Quản lý đơn hàng
                </a>

                <a href="{{ route('admin.products.index') }}"
                   class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('admin.products.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                    <i class="fa-solid fa-boxes-stacked w-6"></i> Quản lý sản phẩm
                </a>

                <a href="{{ route('admin.inventory.index') }}"
                   class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('admin.inventory.index') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                    <i class="fa-solid fa-warehouse w-6"></i> Quản lý tồn kho
                </a>

                <a href="{{ route('admin.inventory.transactions') }}"
                   class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('admin.inventory.transactions') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                    <i class="fa-solid fa-arrow-right-arrow-left w-6"></i> Lịch sử giao dịch kho
                </a>

                <a href="{{ route('admin.warehouse.receipts.index') }}"
                   class="flex items-center justify-between px-4 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('admin.warehouse.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                    <span><i class="fa-solid fa-clipboard-check w-6"></i> Duyệt phiếu kho</span>
                    @php
                        $adminPendingReceipts = \App\Models\StockImport::where('status', 'pending')->count()
                            + \App\Models\StockExport::where('status', 'pending')->count()
                            + \App\Models\StockAudit::where('status', 'pending')->count();
                    @endphp
                    @if($adminPendingReceipts > 0)
                        <span class="bg-amber-500 text-slate-950 text-[10px] font-black px-2 py-0.5 rounded-full">{{ $adminPendingReceipts }}</span>
                    @endif
                </a>

                <a href="{{ route('admin.suppliers.index') }}"
                   class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('admin.suppliers.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                    <i class="fa-solid fa-truck-field w-6"></i> Nhà cung cấp
                </a>

                <a href="{{ route('admin.categories.index') }}"
                   class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('admin.categories.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                    <i class="fa-solid fa-folder-open w-6"></i> Quản lý danh mục
                </a>

                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.users.index') }}"
                       class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('admin.users.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                        <i class="fa-solid fa-users-gear w-6"></i> Quản lý tài khoản
                    </a>
                @endif

                <a href="{{ route('admin.activityLogs.index') }}"
                   class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('admin.activityLogs.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                    <i class="fa-solid fa-clock-rotate-left w-6"></i> Nhật ký hoạt động
                </a>

                <a href="{{ route('admin.reports.index') }}"
                   class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('admin.reports.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                    <i class="fa-solid fa-chart-column w-6"></i> Báo cáo & Hiệu suất
                </a>

                <a href="{{ route('admin.banners.index') }}"
                   class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('admin.banners.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                    <i class="fa-solid fa-images w-6"></i> Quản lý Banner
                </a>

                <a href="{{ route('admin.coupons.index') }}"
                   class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg {{ request()->routeIs('admin.coupons.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800' }}">
                    <i class="fa-solid fa-ticket w-6"></i> Quản lý khuyến mãi
                </a>

                @if(auth()->user()->isSeller())
                    <a href="{{ route('seller.dashboard') }}"
                       class="flex items-center px-4 py-2.5 text-sm font-medium rounded-lg text-pink-300 hover:bg-slate-800">
                        <i class="fa-solid fa-store w-6 text-pink-400"></i> Kênh Người bán (Seller)
                    </a>
                @endif
            </nav>
        </div>

        <div class="p-4 border-t border-slate-800">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    @if(auth()->user()->avatar)
                        <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->full_name }}" class="w-8 h-8 rounded-full object-cover border border-slate-700">
                    @else
                        <div class="w-8 h-8 rounded-full bg-slate-700 flex items-center justify-center font-bold text-sm">
                            {{ strtoupper(substr(auth()->user()->full_name, 0, 1)) }}
                        </div>
                    @endif
                    <div>
                        <p class="text-xs font-semibold text-white truncate w-28">{{ auth()->user()->full_name }}</p>
                        <p class="text-[10px] text-slate-400 uppercase">{{ auth()->user()->role?->name ?? 'Nhân sự' }}</p>
                    </div>
                </div>
                <a href="{{ route('home') }}" class="text-slate-400 hover:text-white" title="Quay lại website mua hàng">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </a>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 min-h-screen">
        <!-- Top Nav -->
        <header class="bg-white border-b h-16 flex items-center justify-between px-4 sm:px-6 sticky top-0 z-20">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="toggleAdminSidebar()" class="lg:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <h1 class="text-base sm:text-lg font-bold text-gray-800 truncate">@yield('page_title', 'Bảng điều khiển quản trị')</h1>
            </div>
            <div class="flex items-center space-x-2 sm:space-x-4 flex-shrink-0">
                <a href="{{ route('home') }}" target="_blank" class="hidden sm:flex text-xs bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-3 py-1.5 rounded-lg border items-center gap-1.5">
                    <i class="fa-solid fa-store"></i> Xem Website
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs text-red-600 hover:text-red-700 font-semibold px-2 py-1.5 rounded-lg hover:bg-red-50">
                        Đăng xuất
                    </button>
                </form>
            </div>
        </header>

        <!-- Alerts -->
        <div class="px-4 sm:px-6 mt-4">
            @if(session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-md mb-4 text-emerald-800 text-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-md mb-4 text-red-800 text-sm">
                    {{ session('error') }}
                </div>
            @endif
        </div>

        <main class="flex-1 p-4 sm:p-6">
            @yield('content')
        </main>

        @include('partials.admin-footer')
    </div>

    <script>
        function toggleAdminSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('admin-sidebar-backdrop');
            if (!sidebar || !backdrop) return;
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }
    </script>
    @stack('scripts')
</body>
</html>
