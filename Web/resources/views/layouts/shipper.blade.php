<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Phân hệ Giao hoa' }} - Bloom & Gift Shipper</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
</head>
<body class="bg-sky-50/40 text-slate-800 flex min-h-screen overflow-x-hidden">
    <div id="shipper-backdrop" onclick="toggleShipperSidebar()" class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden"></div>

    <aside id="shipper-sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-sky-950 text-sky-50 flex-shrink-0 flex flex-col justify-between transform -translate-x-full lg:translate-x-0 lg:static transition-transform duration-200">
        <div class="overflow-y-auto">
            <div class="h-16 flex items-center justify-between px-6 border-b border-sky-900">
                <a href="{{ route('shipper.dashboard') }}" class="flex items-center space-x-3">
                    <div class="w-9 h-9 rounded-xl bg-sky-500 text-white flex items-center justify-center font-bold">
                        <i class="fa-solid fa-motorcycle"></i>
                    </div>
                    <div>
                        <span class="font-extrabold text-sm text-white block">GIAO HOA 2H</span>
                        <span class="text-[10px] text-sky-300 block">Shipper Portal</span>
                    </div>
                </a>
                <button type="button" onclick="toggleShipperSidebar()" class="lg:hidden text-sky-300">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <nav class="mt-6 px-4 space-y-1.5 text-sm">
                <a href="{{ route('shipper.dashboard') }}"
                   class="flex items-center px-4 py-2.5 font-semibold rounded-xl {{ request()->routeIs('shipper.dashboard') ? 'bg-sky-500 text-white' : 'text-sky-100 hover:bg-sky-900' }}">
                    <i class="fa-solid fa-route w-6"></i> Tổng quan giao hàng
                </a>
                <a href="{{ route('shipper.orders.index') }}"
                   class="flex items-center px-4 py-2.5 font-semibold rounded-xl {{ (request()->routeIs('shipper.orders.index') && request('delivery_status') !== 'DELIVERING') || request()->routeIs('shipper.orders.show') ? 'bg-sky-500 text-white' : 'text-sky-100 hover:bg-sky-900' }}">
                    <i class="fa-solid fa-truck-fast w-6"></i> Đơn được phân công
                </a>
                <a href="{{ route('shipper.orders.index', ['delivery_status' => 'DELIVERING']) }}"
                   class="flex items-center px-4 py-2.5 font-semibold rounded-xl {{ request()->routeIs('shipper.orders.index') && request('delivery_status') === 'DELIVERING' ? 'bg-sky-500 text-white' : 'text-sky-100 hover:bg-sky-900' }}">
                    <i class="fa-solid fa-motorcycle w-6"></i> Đơn đang giao
                </a>
                <a href="{{ route('shipper.orders.history') }}"
                   class="flex items-center px-4 py-2.5 font-semibold rounded-xl {{ request()->routeIs('shipper.orders.history') ? 'bg-sky-500 text-white' : 'text-sky-100 hover:bg-sky-900' }}">
                    <i class="fa-solid fa-clock-rotate-left w-6"></i> Lịch sử giao hàng
                </a>
                <a href="{{ route('shipper.profile') }}"
                   class="flex items-center px-4 py-2.5 font-semibold rounded-xl {{ request()->routeIs('shipper.profile') ? 'bg-sky-500 text-white' : 'text-sky-100 hover:bg-sky-900' }}">
                    <i class="fa-solid fa-user-gear w-6"></i> Thông tin cá nhân
                </a>
                <a href="{{ route('shipper.profile') }}#change-password"
                   class="flex items-center px-4 py-2.5 font-semibold rounded-xl text-sky-100 hover:bg-sky-900">
                    <i class="fa-solid fa-key w-6"></i> Đổi mật khẩu
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-sky-900 bg-sky-950/80">
            <p class="text-xs font-bold text-white truncate">{{ auth()->user()->full_name }}</p>
            <p class="text-[10px] text-sky-300 uppercase">{{ auth()->user()->role?->name ?? 'Nhân viên giao hoa' }}</p>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0 min-h-screen">
        <header class="bg-white border-b h-16 flex items-center justify-between px-4 sm:px-6 sticky top-0 z-20">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="toggleShipperSidebar()" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <h1 class="text-base sm:text-lg font-bold text-slate-800 truncate">@yield('page_title', 'Phân hệ Nhân viên Giao hoa')</h1>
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

        <footer id="shipper-footer" class="bg-white border-t px-6 py-4 text-xs text-slate-500 flex justify-between">
            <span>Bloom &amp; Gift Shipper Portal</span>
            <span>Giao hoa tươi đúng hẹn &amp; an toàn</span>
        </footer>
    </div>

    <script>
        function toggleShipperSidebar() {
            document.getElementById('shipper-sidebar')?.classList.toggle('-translate-x-full');
            document.getElementById('shipper-backdrop')?.classList.toggle('hidden');
        }
    </script>
    @stack('scripts')
</body>
</html>
