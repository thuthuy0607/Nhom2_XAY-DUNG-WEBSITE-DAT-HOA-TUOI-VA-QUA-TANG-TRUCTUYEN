<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Kênh Người Bán' }} - MayFlower Seller Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style>
        :root {
            --brand-primary: #E99AA5;
            --brand-dark: #D96F83;
            --brand-cta: #DF7788;
            --brand-bg: #FFF8F5;
            --brand-sub: #FCEDEA;
            --text-main: #594743;
            --text-sub: #9A8580;
            --border-color: #F0DAD6;
        }
    </style>
</head>
<body class="bg-[#FFF8F5] text-[#594743] flex min-h-screen font-sans overflow-x-hidden">
    <!-- Mobile Sidebar Backdrop -->
    <div id="seller-sidebar-backdrop" onclick="toggleSellerSidebar()" class="fixed inset-0 bg-black/40 z-30 hidden lg:hidden"></div>

    <!-- Sidebar -->
    <aside id="seller-sidebar" class="fixed inset-y-0 left-0 z-40 w-64 bg-white border-r border-[#F0DAD6] flex-shrink-0 flex flex-col justify-between shadow-sm transform -translate-x-full lg:translate-x-0 lg:static transition-transform duration-200">
        <div class="overflow-y-auto">
            <!-- Brand / Logo -->
            <div class="h-20 flex items-center justify-between px-6 border-b border-[#F0DAD6] bg-[#FCEDEA]/60">
                <a href="{{ route('seller.dashboard') }}" class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-2xl bg-[#E99AA5] text-white flex items-center justify-center font-bold shadow-md shadow-pink-200">
                        <i class="fa-solid fa-spa text-lg"></i>
                    </div>
                    <div>
                        <span class="font-extrabold text-lg text-[#594743] tracking-tight block">SELLER PORTAL</span>
                        <span class="text-[11px] font-semibold text-[#DF7788] block">Bloom & Gift / MayFlower</span>
                    </div>
                </a>
                <button type="button" onclick="toggleSellerSidebar()" class="lg:hidden text-[#9A8580] hover:text-[#DF7788]">
                    <i class="fa-solid fa-xmark text-base"></i>
                </button>
            </div>

            <!-- Navigation Links -->
            <nav class="mt-6 px-4 space-y-1.5">
                <a href="{{ route('seller.dashboard') }}"
                   class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all {{ request()->routeIs('seller.dashboard') ? 'bg-[#DF7788] text-white shadow-md shadow-pink-200' : 'text-[#594743] hover:bg-[#FCEDEA]' }}">
                    <i class="fa-solid fa-chart-pie w-6"></i> Tổng quan (Dashboard)
                </a>

                <a href="{{ route('seller.orders.index') }}"
                   class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all {{ request()->routeIs('seller.orders.index') || request()->routeIs('seller.orders.show') ? 'bg-[#DF7788] text-white shadow-md shadow-pink-200' : 'text-[#594743] hover:bg-[#FCEDEA]' }}">
                    <i class="fa-solid fa-boxes-packing w-6"></i> Quản lý đơn hàng
                </a>

                <a href="{{ route('seller.orders.create') }}"
                   class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all {{ request()->routeIs('seller.orders.create') ? 'bg-[#DF7788] text-white shadow-md shadow-pink-200' : 'text-[#594743] hover:bg-[#FCEDEA]' }}">
                    <i class="fa-solid fa-cart-plus w-6"></i> Tạo đơn trực tiếp
                </a>

                <a href="{{ route('seller.products.index') }}"
                   class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all {{ request()->routeIs('seller.products.*') ? 'bg-[#DF7788] text-white shadow-md shadow-pink-200' : 'text-[#594743] hover:bg-[#FCEDEA]' }}">
                    <i class="fa-solid fa-seedling w-6"></i> {{ auth()->user()->hasPermission('products.manage') ? 'Quản lý sản phẩm' : 'Sản phẩm & Tồn bán' }}
                </a>

                <a href="{{ route('seller.chat.index') }}"
                   class="flex items-center justify-between px-4 py-3 text-sm font-semibold rounded-xl transition-all {{ request()->routeIs('seller.chat.*') ? 'bg-[#DF7788] text-white shadow-md shadow-pink-200' : 'text-[#594743] hover:bg-[#FCEDEA]' }}">
                    <div class="flex items-center">
                        <i class="fa-solid fa-comments w-6"></i> Hộp thư Chat khách
                    </div>
                    @php
                        $unreadBadge = \App\Models\Message::whereHas('conversation', fn($q) => $q->where('seller_id', auth()->id()))
                            ->where('sender_id', '!=', auth()->id())
                            ->where('is_read', false)
                            ->count();
                    @endphp
                    @if($unreadBadge > 0)
                        <span class="bg-rose-500 text-white text-xs px-2 py-0.5 rounded-full font-bold animate-pulse">{{ $unreadBadge }}</span>
                    @endif
                </a>

                <a href="{{ route('seller.reviews.index') }}"
                   class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all {{ request()->routeIs('seller.reviews.*') ? 'bg-[#DF7788] text-white shadow-md shadow-pink-200' : 'text-[#594743] hover:bg-[#FCEDEA]' }}">
                    <i class="fa-solid fa-star-half-stroke w-6"></i> Đánh giá & Phản hồi
                </a>

                <a href="{{ route('seller.coupons.index') }}"
                   class="flex items-center px-4 py-3 text-sm font-semibold rounded-xl transition-all {{ request()->routeIs('seller.coupons.*') ? 'bg-[#DF7788] text-white shadow-md shadow-pink-200' : 'text-[#594743] hover:bg-[#FCEDEA]' }}">
                    <i class="fa-solid fa-ticket-simple w-6"></i> Mã giảm giá / Coupon
                </a>
            </nav>
        </div>

        <!-- User Info / Back to Store -->
        <div class="p-4 border-t border-[#F0DAD6] bg-[#FCEDEA]/40">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    @if(auth()->user()->avatar)
                        <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->full_name }}" class="w-9 h-9 rounded-full object-cover border border-[#F0DAD6] shadow-sm">
                    @else
                        <div class="w-9 h-9 rounded-full bg-[#E99AA5] text-white flex items-center justify-center font-bold text-sm shadow-sm">
                            {{ strtoupper(substr(auth()->user()->full_name, 0, 1)) }}
                        </div>
                    @endif
                    <div>
                        <p class="text-xs font-bold text-[#594743] truncate w-28">{{ auth()->user()->full_name }}</p>
                        <p class="text-[10px] text-[#DF7788] font-semibold uppercase">{{ auth()->user()->role?->name ?? 'Người bán hàng' }}</p>
                    </div>
                </div>
                <a href="{{ route('home') }}" target="_blank" class="text-[#9A8580] hover:text-[#DF7788] p-2 rounded-lg hover:bg-white transition" title="Xem cửa hàng">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i>
                </a>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 min-h-screen">
        <!-- Top Nav -->
        <header class="bg-white border-b border-[#F0DAD6] h-20 flex items-center justify-between px-4 sm:px-8 sticky top-0 z-10 shadow-sm">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="toggleSellerSidebar()" class="lg:hidden p-2 rounded-xl text-[#594743] hover:bg-[#FCEDEA]">
                    <i class="fa-solid fa-bars text-lg"></i>
                </button>
                <div class="min-w-0">
                    <h1 class="text-base sm:text-xl font-black text-[#594743] truncate">@yield('page_title', 'Bảng điều khiển Người bán')</h1>
                    <p class="hidden sm:block text-xs text-[#9A8580] mt-0.5 truncate">Hệ thống quản lý bán hoa tươi & quà tặng trực tuyến MayFlower</p>
                </div>
            </div>
            <div class="flex items-center space-x-2 sm:space-x-4 flex-shrink-0">
                <a href="{{ route('home') }}" target="_blank" class="hidden sm:flex text-xs bg-[#FCEDEA] hover:bg-[#F0DAD6] text-[#594743] font-bold px-4 py-2 rounded-xl border border-[#F0DAD6] items-center gap-2 transition">
                    <i class="fa-solid fa-eye text-[#DF7788]"></i> Xem Gian Hàng
                </a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="hidden md:flex text-xs bg-slate-800 hover:bg-slate-900 text-white font-bold px-3 py-2 rounded-xl items-center gap-1.5 transition">
                        <i class="fa-solid fa-user-shield"></i> Trang Admin
                    </a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs text-rose-600 hover:text-rose-700 font-bold bg-rose-50 hover:bg-rose-100 px-3 sm:px-3.5 py-2 rounded-xl transition">
                        <i class="fa-solid fa-arrow-right-from-bracket mr-1"></i> <span class="hidden sm:inline">Đăng xuất</span>
                    </button>
                </form>
            </div>
        </header>

        <!-- Alerts -->
        <div class="px-4 sm:px-8 mt-5">
            @if(session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 rounded-xl text-emerald-800 text-sm flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-base"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif
            @if(session('error'))
                <div class="bg-rose-50 border-l-4 border-rose-500 p-4 rounded-xl text-rose-800 text-sm flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-circle-exclamation text-rose-600 text-base"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            @endif
        </div>

        <!-- Main Body -->
        <main class="flex-1 p-4 sm:p-8">
            @yield('content')
        </main>

        @include('partials.seller-footer')
    </div>

    <script>
        function toggleSellerSidebar() {
            const sidebar = document.getElementById('seller-sidebar');
            const backdrop = document.getElementById('seller-sidebar-backdrop');
            if (!sidebar || !backdrop) return;
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }
    </script>
    @stack('scripts')
</body>
</html>
