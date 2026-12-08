<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Bloom & Gift - Hoa Tươi Cao Cấp & Quà Tặng Nghệ Thuật' }}</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts: Playfair Display & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,800;1,400;1,600&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'bg-main': '#FFF8F5',
                        'bg-sub': '#FCEDEA',
                        'brand-pink': '#E99AA5',
                        'brand-dark': '#D96F83',
                        'brand-cta': '#DF7788',
                        'brand-cta-hover': '#D96F83',
                        'text-main': '#594743',
                        'text-sub': '#9A8580',
                        'border-soft': '#F0DAD6',
                        rose: {
                            50: '#FFF8F5',
                            100: '#FCEDEA',
                            200: '#F0DAD6',
                            300: '#E99AA5',
                            400: '#DF7788',
                            500: '#DF7788',
                            600: '#DF7788',
                            700: '#D96F83',
                            800: '#9A8580',
                            900: '#594743',
                        },
                        pink: {
                            50: '#FFF8F5',
                            100: '#FCEDEA',
                            200: '#F0DAD6',
                            300: '#E99AA5',
                            400: '#DF7788',
                            500: '#DF7788',
                            600: '#DF7788',
                            700: '#D96F83',
                            800: '#9A8580',
                            900: '#594743',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        :root {
            --bg-main: #FFF8F5;
            --bg-sub: #FCEDEA;
            --brand-pink: #E99AA5;
            --brand-dark: #D96F83;
            --brand-cta: #DF7788;
            --brand-cta-hover: #D96F83;
            --text-main: #594743;
            --text-sub: #9A8580;
            --border-soft: #F0DAD6;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-main);
            color: var(--text-main);
            overflow-x: hidden;
        }
        .font-serif-luxury {
            font-family: 'Playfair Display', Georgia, serif;
        }
        /* Custom Smooth Scroll & Selection */
        html {
            scroll-behavior: smooth;
        }
        ::selection {
            background-color: #FCEDEA;
            color: #D96F83;
        }
        /* Card transitions */
        .card-premium {
            background-color: #FFFFFF;
            border: 1px solid var(--border-soft);
            border-radius: 16px;
            box-shadow: 0 4px 18px -2px rgba(89, 71, 67, 0.04);
            transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .card-premium:hover {
            transform: translateY(-4px);
            border-color: var(--brand-pink);
            box-shadow: 0 14px 30px -4px rgba(223, 119, 136, 0.16);
        }
        /* Buttons */
        .btn-luxury-cta {
            background-color: var(--brand-cta);
            color: #FFFFFF;
            border-radius: 9999px;
            font-weight: 700;
            transition: all 0.25s ease;
            box-shadow: 0 2px 10px rgba(223, 119, 136, 0.25);
        }
        .btn-luxury-cta:hover {
            background-color: var(--brand-cta-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(223, 119, 136, 0.4);
        }
        .btn-luxury-outline {
            background-color: #FFFFFF;
            color: var(--text-main);
            border: 1px solid var(--border-soft);
            border-radius: 9999px;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        .btn-luxury-outline:hover {
            border-color: var(--brand-cta);
            color: var(--brand-cta);
            background-color: var(--bg-main);
        }
        /* Dropdown transition */
        .nav-dropdown {
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all 0.25s ease;
        }
        .nav-item:hover .nav-dropdown {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }
        /* Toast notification */
        #toast-container {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
            pointer-events: none;
        }
        .toast-msg {
            background: #FFFFFF;
            color: var(--text-main);
            border: 1px solid var(--border-soft);
            border-left: 4px solid var(--brand-cta);
            border-radius: 12px;
            padding: 12px 18px;
            box-shadow: 0 10px 25px rgba(89, 71, 67, 0.12);
            font-size: 13px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideInToast 0.3s forwards;
            pointer-events: auto;
        }
        @keyframes slideInToast {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-[#FFF8F5] text-[#594743] flex flex-col min-h-screen antialiased">
    <!-- 1. Top Announcement Bar -->
    <div class="bg-[#FCEDEA] border-b border-[#F0DAD6] text-[#594743] text-xs py-2 px-4 text-center font-medium tracking-wide">
        🌸 <span class="font-bold text-[#D96F83]">Miễn phí giao hàng</span> cho đơn từ 300.000đ | Tặng thiệp viết tay & banner chúc mừng 💕
    </div>

    <!-- 2. Header (Sticky & Luxury Floral Brand) -->
    <header class="bg-[#FFF8F5]/95 backdrop-blur-md border-b border-[#F0DAD6] sticky top-0 z-40 transition shadow-2xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Mobile Hamburger Button -->
                <button type="button" onclick="toggleMobileMenu()" class="lg:hidden p-2 text-[#594743] hover:text-[#DF7788] text-xl focus:outline-none">
                    <i class="fa-solid fa-bars"></i>
                </button>

                <!-- Brand Logo (Bloom & Gift) -->
                <div class="flex items-center space-x-3">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                        <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-[#E99AA5] to-[#DF7788] flex items-center justify-center text-white text-xl shadow-xs group-hover:scale-105 transition">
                            <i class="fa-solid fa-spa"></i>
                        </div>
                        <div>
                            <span class="text-2xl font-bold tracking-tight text-[#594743] group-hover:text-[#DF7788] transition font-serif-luxury">Bloom & Gift</span>
                            <span class="text-[9px] block text-[#D96F83] font-bold tracking-widest uppercase">Hoa Tươi & Quà Tặng Cao Cấp</span>
                        </div>
                    </a>
                </div>

                <!-- Modern Search Bar (Center - Desktop with Live AJAX Search) -->
                <div class="hidden md:flex flex-1 max-w-md mx-6 relative">
                    <form action="{{ route('home') }}" method="GET" class="w-full relative" autocomplete="off">
                        <input type="text" name="keyword" value="{{ request('keyword') }}"
                               data-live-search="desktop"
                               placeholder="Tìm hoa tươi, quà tặng..."
                               class="w-full pl-11 pr-24 py-2.5 text-xs border border-[#F0DAD6] rounded-full focus:outline-none focus:border-[#E99AA5] focus:ring-2 focus:ring-[#FCEDEA] bg-white text-[#594743] placeholder-[#9A8580] transition shadow-2xs">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-[#DF7788]">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </div>
                        <button type="submit" class="absolute right-1.5 top-1.5 bottom-1.5 px-4 text-xs font-bold text-white bg-[#DF7788] hover:bg-[#D96F83] rounded-full transition shadow-2xs">
                            Tìm kiếm
                        </button>
                    </form>
                    <div id="live-search-results-desktop" class="hidden absolute left-0 right-0 top-full mt-2 bg-white border border-[#F0DAD6] rounded-2xl shadow-xl overflow-hidden z-50 max-h-96 overflow-y-auto"></div>
                </div>

                <!-- Header Actions: User, Wishlist, Cart -->
                <div class="flex items-center space-x-2 sm:space-x-3">
                    <!-- User Account -->
                    @auth
                        <div class="relative group">
                            <button class="flex items-center space-x-1.5 text-xs font-bold text-[#594743] hover:text-[#DF7788] py-2 px-3 rounded-full hover:bg-[#FCEDEA] transition">
                                @if(auth()->user()->avatar)
                                    <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->full_name }}" class="w-8 h-8 rounded-full object-cover border border-[#F0DAD6]">
                                @else
                                    <div class="w-8 h-8 rounded-full bg-[#FCEDEA] text-[#D96F83] border border-[#F0DAD6] flex items-center justify-center font-bold">
                                        {{ strtoupper(substr(auth()->user()->full_name, 0, 1)) }}
                                    </div>
                                @endif
                                <span class="hidden sm:inline">{{ auth()->user()->full_name }}</span>
                                <i class="fa-solid fa-chevron-down text-[10px] text-[#9A8580]"></i>
                            </button>
                            <div class="absolute right-0 w-56 bg-white border border-[#F0DAD6] rounded-2xl shadow-xl py-2 hidden group-hover:block transition z-50">
                                @if(auth()->user()->isSeller())
                                    <a href="{{ route('seller.dashboard') }}" class="block px-4 py-2.5 text-xs text-[#DF7788] hover:bg-[#FCEDEA] font-bold">
                                        <i class="fa-solid fa-store mr-2 text-[#DF7788]"></i> Kênh Bán hàng (Sales)
                                    </a>
                                    <div class="border-t border-[#F0DAD6] my-1"></div>
                                @endif
                                @if(auth()->user()->isWarehouse() || auth()->user()->isAdmin())
                                    <a href="{{ route('warehouse.dashboard') }}" class="block px-4 py-2.5 text-xs text-amber-700 hover:bg-amber-50 font-bold">
                                        <i class="fa-solid fa-warehouse mr-2"></i> Phân hệ Kho hàng
                                    </a>
                                    <div class="border-t border-[#F0DAD6] my-1"></div>
                                @endif
                                @if(auth()->user()->isShipper() || auth()->user()->isAdmin())
                                    <a href="{{ route('shipper.dashboard') }}" class="block px-4 py-2.5 text-xs text-sky-700 hover:bg-sky-50 font-bold">
                                        <i class="fa-solid fa-motorcycle mr-2"></i> Phân hệ Giao hoa
                                    </a>
                                    <div class="border-t border-[#F0DAD6] my-1"></div>
                                @endif
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-xs text-indigo-700 hover:bg-indigo-50 font-bold">
                                        <i class="fa-solid fa-gauge-high mr-2"></i> Bàn làm việc Quản trị
                                    </a>
                                    <div class="border-t border-[#F0DAD6] my-1"></div>
                                @endif
                                <a href="{{ route('account.dashboard') }}" class="block px-4 py-2 text-xs text-[#594743] hover:bg-[#FCEDEA] font-medium">
                                    <i class="fa-solid fa-house-user mr-2 text-[#9A8580]"></i> Tổng quan tài khoản
                                </a>
                                <a href="{{ route('orders.index') }}" class="block px-4 py-2 text-xs text-[#594743] hover:bg-[#FCEDEA] font-medium">
                                    <i class="fa-solid fa-receipt mr-2 text-[#9A8580]"></i> Đơn hoa của tôi
                                </a>
                                <a href="{{ route('profile.index') }}" class="block px-4 py-2 text-xs text-[#594743] hover:bg-[#FCEDEA] font-medium">
                                    <i class="fa-solid fa-user mr-2 text-[#9A8580]"></i> Tài khoản & Sổ địa chỉ
                                </a>
                                <div class="border-t border-[#F0DAD6] my-1"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-xs text-red-500 hover:bg-red-50 font-bold">
                                        <i class="fa-solid fa-arrow-right-from-bracket mr-2"></i> Đăng xuất
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="p-2 text-[#594743] hover:text-[#DF7788] rounded-full hover:bg-[#FCEDEA] transition" title="Đăng nhập">
                            <i class="fa-regular fa-user text-lg"></i>
                        </a>
                    @endauth

                    <!-- Wishlist Heart Icon -->
                    <a href="{{ route('wishlist') }}" class="relative p-2 text-[#594743] hover:text-[#DF7788] rounded-full hover:bg-[#FCEDEA] transition" title="Danh sách yêu thích">
                        <i class="fa-regular fa-heart text-lg"></i>
                        <span id="wishlist-badge" class="absolute 0 top-0.5 right-0.5 bg-[#DF7788] text-white text-[10px] font-black rounded-full h-4 w-4 flex items-center justify-center shadow-2xs hidden">
                            0
                        </span>
                    </a>

                    <!-- Shopping Cart -->
                    @php
                        $cartItemCount = 0;
                        if (auth()->check()) {
                            $userCart = \App\Models\Cart::where('user_id', auth()->id())->first();
                            $cartItemCount = $userCart ? (int) $userCart->items()->sum('quantity') : 0;
                        } else {
                            $guestCart = \App\Models\Cart::where('session_id', session()->getId())->first();
                            $cartItemCount = $guestCart ? (int) $guestCart->items()->sum('quantity') : 0;
                        }
                    @endphp
                    <a href="{{ route('cart.index') }}" class="relative p-2 text-[#594743] hover:text-[#DF7788] rounded-full hover:bg-[#FCEDEA] transition" title="Giỏ hoa">
                        <i class="fa-solid fa-bag-shopping text-lg"></i>
                        <span id="cart-badge" class="absolute top-0.5 right-0.5 bg-[#DF7788] text-white text-[10px] font-black rounded-full h-4 min-w-4 px-1 flex items-center justify-center shadow-2xs {{ $cartItemCount > 0 ? '' : 'hidden' }}">
                            {{ $cartItemCount }}
                        </span>
                    </a>
                </div>
            </div>

            <!-- Mobile Search Bar (< md) -->
            <div class="md:hidden pb-3 relative">
                <form action="{{ route('home') }}" method="GET" class="w-full relative" autocomplete="off">
                    <input type="text" name="keyword" value="{{ request('keyword') }}"
                           data-live-search="mobile"
                           placeholder="Tìm hoa tươi, quà tặng..."
                           class="w-full pl-10 pr-20 py-2 text-xs border border-[#F0DAD6] rounded-full focus:outline-none focus:border-[#E99AA5] bg-white text-[#594743] placeholder-[#9A8580]">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#DF7788]">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
                    <button type="submit" class="absolute right-1 top-1 bottom-1 px-3 text-[11px] font-bold text-white bg-[#DF7788] rounded-full">
                        Tìm
                    </button>
                </form>
                <div id="live-search-results-mobile" class="hidden absolute left-0 right-0 top-full mt-1 bg-white border border-[#F0DAD6] rounded-2xl shadow-xl overflow-hidden z-50 max-h-80 overflow-y-auto"></div>
            </div>

            <!-- 3. Navigation Bar (Desktop Hierarchical Menu) -->
            <nav class="hidden lg:flex items-center space-x-1 py-2 border-t border-[#F0DAD6] text-xs font-semibold">
                <a href="{{ route('home') }}"
                   class="{{ request()->routeIs('home') && !request('category') && !request('occasion') ? 'bg-[#DF7788] text-white shadow-2xs' : 'text-[#594743] hover:text-[#DF7788] hover:bg-[#FCEDEA]' }} px-4 py-2 rounded-full whitespace-nowrap transition">
                    Trang chủ
                </a>

                <!-- Dropdown: Hoa tươi -->
                <div class="relative nav-item">
                    <button class="flex items-center gap-1.5 px-3.5 py-2 text-[#594743] hover:text-[#DF7788] hover:bg-[#FCEDEA] rounded-full transition">
                        <span>Hoa tươi</span>
                        <i class="fa-solid fa-chevron-down text-[9px] text-[#9A8580]"></i>
                    </button>
                    <div class="absolute left-0 top-full pt-1.5 nav-dropdown z-50">
                        <div class="w-56 bg-white border border-[#F0DAD6] rounded-2xl shadow-xl py-2">
                            <a href="{{ route('home', ['category' => 'hoa-sinh-nhat']) }}" class="block px-4 py-2 hover:bg-[#FCEDEA] text-[#594743] hover:text-[#DF7788] transition">
                                🎂 Hoa sinh nhật
                            </a>
                            <a href="{{ route('home', ['category' => 'hoa-khai-truong']) }}" class="block px-4 py-2 hover:bg-[#FCEDEA] text-[#594743] hover:text-[#DF7788] transition">
                                🎉 Hoa khai trương
                            </a>
                            <a href="{{ route('home', ['category' => 'hoa-tinh-yeu']) }}" class="block px-4 py-2 hover:bg-[#FCEDEA] text-[#594743] hover:text-[#DF7788] transition">
                                ❤️ Hoa tình yêu
                            </a>
                            <a href="{{ route('home', ['category' => 'hoa-cuoi']) }}" class="block px-4 py-2 hover:bg-[#FCEDEA] text-[#594743] hover:text-[#DF7788] transition">
                                👰 Hoa cưới cầm tay
                            </a>
                            <a href="{{ route('home', ['category' => 'hoa-chia-buon']) }}" class="block px-4 py-2 hover:bg-[#FCEDEA] text-[#594743] hover:text-[#DF7788] transition">
                                🕊️ Hoa chia buồn
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Dropdown: Quà tặng -->
                <div class="relative nav-item">
                    <button class="flex items-center gap-1.5 px-3.5 py-2 text-[#594743] hover:text-[#DF7788] hover:bg-[#FCEDEA] rounded-full transition">
                        <span>Quà tặng</span>
                        <i class="fa-solid fa-chevron-down text-[9px] text-[#9A8580]"></i>
                    </button>
                    <div class="absolute left-0 top-full pt-1.5 nav-dropdown z-50">
                        <div class="w-52 bg-white border border-[#F0DAD6] rounded-2xl shadow-xl py-2">
                            <a href="{{ route('home', ['category' => 'qua-tang']) }}" class="block px-4 py-2 hover:bg-[#FCEDEA] text-[#594743] hover:text-[#DF7788] transition">
                                🎁 Tất cả quà tặng
                            </a>
                            <a href="{{ route('home', ['keyword' => 'gấu bông']) }}" class="block px-4 py-2 hover:bg-[#FCEDEA] text-[#594743] hover:text-[#DF7788] transition">
                                🧸 Gấu bông đáng yêu
                            </a>
                            <a href="{{ route('home', ['keyword' => 'hộp quà']) }}" class="block px-4 py-2 hover:bg-[#FCEDEA] text-[#594743] hover:text-[#DF7788] transition">
                                📦 Hộp quà cao cấp
                            </a>
                            <a href="{{ route('home', ['keyword' => 'thiệp']) }}" class="block px-4 py-2 hover:bg-[#FCEDEA] text-[#594743] hover:text-[#DF7788] transition">
                                💌 Set thiệp viết tay
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Dropdown: Hoa theo dịp -->
                <div class="relative nav-item">
                    <button class="flex items-center gap-1.5 px-3.5 py-2 text-[#594743] hover:text-[#DF7788] hover:bg-[#FCEDEA] rounded-full transition">
                        <span>Hoa theo dịp</span>
                        <i class="fa-solid fa-chevron-down text-[9px] text-[#9A8580]"></i>
                    </button>
                    <div class="absolute left-0 top-full pt-1.5 nav-dropdown z-50">
                        <div class="w-52 bg-white border border-[#F0DAD6] rounded-2xl shadow-xl py-2">
                            <a href="{{ route('home', ['occasion' => 'Sinh nhật']) }}" class="block px-4 py-2 hover:bg-[#FCEDEA] text-[#594743] hover:text-[#DF7788] transition">
                                🎂 Dịp sinh nhật
                            </a>
                            <a href="{{ route('home', ['occasion' => 'Khai trương']) }}" class="block px-4 py-2 hover:bg-[#FCEDEA] text-[#594743] hover:text-[#DF7788] transition">
                                🥂 Dịp khai trương
                            </a>
                            <a href="{{ route('home', ['occasion' => 'Tình yêu']) }}" class="block px-4 py-2 hover:bg-[#FCEDEA] text-[#594743] hover:text-[#DF7788] transition">
                                🌹 Valentine & Kỷ niệm
                            </a>
                            <a href="{{ route('home', ['occasion' => 'Kỷ niệm']) }}" class="block px-4 py-2 hover:bg-[#FCEDEA] text-[#594743] hover:text-[#DF7788] transition">
                                🎓 Tốt nghiệp & Chúc mừng
                            </a>
                        </div>
                    </div>
                </div>

                <a href="{{ route('home', ['category' => 'combo-hoa-qua']) }}" class="px-3.5 py-2 text-[#594743] hover:text-[#DF7788] hover:bg-[#FCEDEA] rounded-full transition">
                    Combo
                </a>
                <a href="{{ route('news') }}" class="{{ request()->routeIs('news*') ? 'bg-[#DF7788] text-white shadow-2xs' : 'text-[#594743] hover:text-[#DF7788] hover:bg-[#FCEDEA]' }} px-3.5 py-2 rounded-full transition">
                    Tin tức
                </a>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'bg-[#DF7788] text-white shadow-2xs' : 'text-[#594743] hover:text-[#DF7788] hover:bg-[#FCEDEA]' }} px-3.5 py-2 rounded-full transition">
                    Giới thiệu
                </a>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'bg-[#DF7788] text-white shadow-2xs' : 'text-[#594743] hover:text-[#DF7788] hover:bg-[#FCEDEA]' }} px-3.5 py-2 rounded-full transition">
                    Liên hệ
                </a>
            </nav>
        </div>
    </header>

    <!-- Mobile Navigation Drawer -->
    <div id="mobile-menu-drawer" class="fixed inset-0 z-50 bg-black/40 backdrop-blur-xs hidden transition-opacity" onclick="toggleMobileMenu()">
        <div class="w-72 bg-[#FFF8F5] h-full shadow-2xl p-6 flex flex-col justify-between" onclick="event.stopPropagation()">
            <div>
                <div class="flex items-center justify-between pb-4 border-b border-[#F0DAD6] mb-6">
                    <span class="text-xl font-bold font-serif-luxury text-[#594743]">Bloom & Gift</span>
                    <button type="button" onclick="toggleMobileMenu()" class="text-[#9A8580] hover:text-[#DF7788] text-lg">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <div class="space-y-3 text-sm font-semibold text-[#594743]">
                    <a href="{{ route('home') }}" class="block py-2 px-3 rounded-xl hover:bg-[#FCEDEA] hover:text-[#DF7788]">Trang chủ</a>
                    <a href="{{ route('home', ['category' => 'hoa-sinh-nhat']) }}" class="block py-2 px-3 rounded-xl hover:bg-[#FCEDEA] hover:text-[#DF7788]">Hoa sinh nhật</a>
                    <a href="{{ route('home', ['category' => 'hoa-khai-truong']) }}" class="block py-2 px-3 rounded-xl hover:bg-[#FCEDEA] hover:text-[#DF7788]">Hoa khai trương</a>
                    <a href="{{ route('home', ['category' => 'hoa-tinh-yeu']) }}" class="block py-2 px-3 rounded-xl hover:bg-[#FCEDEA] hover:text-[#DF7788]">Hoa tình yêu</a>
                    <a href="{{ route('home', ['category' => 'qua-tang']) }}" class="block py-2 px-3 rounded-xl hover:bg-[#FCEDEA] hover:text-[#DF7788]">Quà tặng</a>
                    <a href="{{ route('news') }}" class="block py-2 px-3 rounded-xl hover:bg-[#FCEDEA] hover:text-[#DF7788]">Tin tức & Cẩm nang</a>
                    <a href="{{ route('about') }}" class="block py-2 px-3 rounded-xl hover:bg-[#FCEDEA] hover:text-[#DF7788]">Giới thiệu</a>
                    <a href="{{ route('contact') }}" class="block py-2 px-3 rounded-xl hover:bg-[#FCEDEA] hover:text-[#DF7788]">Liên hệ</a>
                    <a href="{{ route('wishlist') }}" class="block py-2 px-3 rounded-xl hover:bg-[#FCEDEA] hover:text-[#DF7788]">Sản phẩm yêu thích</a>
                </div>
            </div>
            <div class="border-t border-[#F0DAD6] pt-4 text-xs text-[#9A8580]">
                Hotline: <strong class="text-[#594743]">0123 456 789</strong><br>
                Giao hoa hỏa tốc 2H
            </div>
        </div>
    </div>

    <!-- Global Alerts -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
        @if(session('success'))
            <div class="bg-[#FCEDEA] border-l-4 border-[#DF7788] p-3.5 rounded-2xl mb-4 flex items-center justify-between text-[#594743] text-xs shadow-xs">
                <div class="flex items-center">
                    <i class="fa-solid fa-circle-check text-[#DF7788] text-base mr-2.5"></i>
                    <p class="font-semibold">{{ session('success') }}</p>
                </div>
                <button onclick="this.parentElement.remove()" class="text-[#9A8580] hover:text-[#D96F83]">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border-l-4 border-red-400 p-3.5 rounded-2xl mb-4 flex items-center justify-between text-red-800 text-xs shadow-xs">
                <div class="flex items-center">
                    <i class="fa-solid fa-circle-exclamation text-red-500 text-base mr-2.5"></i>
                    <p class="font-semibold">{{ session('error') }}</p>
                </div>
                <button onclick="this.parentElement.remove()" class="text-red-400 hover:text-red-700">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- 14. Service Benefits Bar (Reference image layout) -->
    <div class="border-t border-b border-[#F0DAD6] bg-[#FCEDEA]/60 py-7 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center text-xs">
                <div class="flex items-center justify-center space-x-2.5 text-[#594743]">
                    <i class="fa-solid fa-spa text-xl text-[#DF7788]"></i>
                    <span class="font-bold tracking-wide">Hoa tươi mỗi ngày</span>
                </div>
                <div class="flex items-center justify-center space-x-2.5 text-[#594743]">
                    <i class="fa-solid fa-truck-fast text-xl text-[#DF7788]"></i>
                    <span class="font-bold tracking-wide">Giao hoa đúng hẹn 2H</span>
                </div>
                <div class="flex items-center justify-center space-x-2.5 text-[#594743]">
                    <i class="fa-solid fa-envelope-open-text text-xl text-[#DF7788]"></i>
                    <span class="font-bold tracking-wide">Thiệp và lời chúc riêng</span>
                </div>
                <div class="flex items-center justify-center space-x-2.5 text-[#594743]">
                    <i class="fa-solid fa-headset text-xl text-[#DF7788]"></i>
                    <span class="font-bold tracking-wide">Hỗ trợ tận tâm 24/7</span>
                </div>
            </div>
        </div>
    </div>

    <!-- 15 & 16. Luxury Footer & Newsletter -->
    <footer class="bg-[#FCEDEA] border-t border-[#F0DAD6] py-14 text-xs text-[#9A8580]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-8 mb-10">
                <!-- Col 1: Brand Info -->
                <div class="md:col-span-2 space-y-4">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-[#E99AA5] to-[#DF7788] text-white flex items-center justify-center font-bold shadow-2xs">
                            <i class="fa-solid fa-spa"></i>
                        </div>
                        <span class="font-extrabold text-[#594743] text-xl font-serif-luxury">Bloom & Gift</span>
                    </div>
                    <p class="text-[#594743] text-xs leading-relaxed max-w-sm">
                        Cửa hàng hoa tươi và quà tặng trực tuyến, đồng hành cùng bạn trong mọi khoảnh khắc đặc biệt. Tuyển chọn từng đóa hoa tươi nhập mới, thiết kế sang trọng và giao hoa tận tâm.
                    </p>
                    <div class="flex items-center space-x-3 text-sm text-[#594743]">
                        <a href="#" class="w-8 h-8 rounded-full bg-white border border-[#F0DAD6] flex items-center justify-center hover:text-[#DF7788] hover:border-[#DF7788] transition"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="w-8 h-8 rounded-full bg-white border border-[#F0DAD6] flex items-center justify-center hover:text-[#DF7788] hover:border-[#DF7788] transition"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="w-8 h-8 rounded-full bg-white border border-[#F0DAD6] flex items-center justify-center hover:text-[#DF7788] hover:border-[#DF7788] transition"><i class="fa-brands fa-tiktok"></i></a>
                        <a href="#" class="w-8 h-8 rounded-full bg-white border border-[#F0DAD6] flex items-center justify-center hover:text-[#DF7788] hover:border-[#DF7788] transition"><i class="fa-brands fa-youtube"></i></a>
                    </div>
                </div>

                <!-- Col 2: Hỗ trợ khách hàng -->
                <div>
                    <h4 class="font-bold text-[#594743] mb-3 text-sm">Hỗ trợ khách hàng</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('about') }}" class="hover:text-[#DF7788] transition">Câu hỏi thường gặp</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-[#DF7788] transition">Chính sách đổi trả</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-[#DF7788] transition">Chính sách vận chuyển</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-[#DF7788] transition">Liên hệ chăm sóc</a></li>
                    </ul>
                </div>

                <!-- Col 3: Hướng dẫn mua sắm -->
                <div>
                    <h4 class="font-bold text-[#594743] mb-3 text-sm">Hướng dẫn mua sắm</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="hover:text-[#DF7788] transition">Hướng dẫn đặt hàng</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-[#DF7788] transition">Phương thức thanh toán</a></li>
                        <li><a href="{{ route('orders.index') }}" class="hover:text-[#DF7788] transition">Theo dõi đơn hàng</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-[#DF7788] transition">Ưu đãi thành viên</a></li>
                    </ul>
                </div>

                <!-- Col 4: Newsletter (Đăng ký nhận ưu đãi) -->
                <div>
                    <h4 class="font-bold text-[#594743] mb-3 text-sm">Đăng ký nhận ưu đãi</h4>
                    <p class="text-[11px] text-[#9A8580] mb-3">Nhận ngay voucher giảm giá 10% cho đơn hàng đầu tiên!</p>
                    <form action="{{ route('newsletter.subscribe') }}" method="POST" class="space-y-2">
                        @csrf
                        <div class="relative">
                            <input type="email" name="email" required placeholder="Nhập email của bạn..."
                                   class="w-full text-xs pl-3.5 pr-20 py-2.5 rounded-full border border-[#F0DAD6] bg-white text-[#594743] focus:outline-none focus:border-[#E99AA5]">
                            <button type="submit" class="absolute right-1 top-1 bottom-1 px-3.5 text-xs font-bold text-white bg-[#DF7788] hover:bg-[#D96F83] rounded-full transition shadow-2xs">
                                Đăng ký
                            </button>
                        </div>
                    </form>
                    <div class="mt-4 pt-3 border-t border-[#F0DAD6] space-y-1 text-[11px] text-[#594743]">
                        <p><i class="fa-solid fa-phone text-[#DF7788] mr-1.5"></i> 0123 456 789</p>
                        <p><i class="fa-solid fa-envelope text-[#DF7788] mr-1.5"></i> support@bloomgift.vn</p>
                        <p><i class="fa-solid fa-location-dot text-[#DF7788] mr-1.5"></i> 123 Nguyễn Văn Cừ, Q.1, TP.HCM</p>
                    </div>
                </div>
            </div>

            <div class="border-t border-[#F0DAD6] pt-6 flex flex-col sm:flex-row items-center justify-between text-[11px] text-[#9A8580] gap-2">
                <p>&copy; {{ date('Y') }} Bloom & Gift. Tất cả quyền được bảo lưu.</p>
                <p class="text-center sm:text-right">Designed for Luxury Floral E-Commerce Standard 2026</p>
            </div>
        </div>
    </footer>

    <!-- Toast Feedback Container -->
    <div id="toast-container"></div>

    <!-- Floating Live Chat Widget (Bloom & Gift Customer Support) -->
    <div id="floating-chat-widget" class="fixed bottom-6 right-6 z-50">
        <!-- Floating Toggle Button -->
        <button id="chat-toggle-btn" onclick="toggleChatWindow()"
                class="group flex items-center gap-2.5 bg-[#DF7788] hover:bg-[#D96F83] text-white p-3.5 sm:px-4 sm:py-3.5 rounded-full shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300">
            <div class="relative flex items-center justify-center">
                <i class="fa-solid fa-comments text-xl"></i>
                <span id="chat-unread-badge" class="hidden absolute -top-2 -right-2 bg-rose-600 text-white text-[10px] w-5 h-5 items-center justify-center rounded-full font-black shadow animate-pulse">
                    0
                </span>
            </div>
            <span class="hidden sm:inline font-bold text-xs tracking-tight">Tư vấn hoa trực tuyến</span>
        </button>

        <!-- Floating Chat Popup Window -->
        <div id="chat-popup-window" class="hidden absolute bottom-16 right-0 w-[calc(100vw-2rem)] sm:w-[380px] h-[480px] sm:h-[520px] max-h-[80vh] bg-white rounded-3xl border border-[#F0DAD6] shadow-2xl flex-col overflow-hidden transition-all duration-300 z-50">
            <!-- Header -->
            <div class="p-4 px-5 bg-gradient-to-r from-[#DF7788] to-[#E99AA5] text-white flex items-center justify-between shadow-sm">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center text-white text-lg shadow-inner">
                        <i class="fa-solid fa-spa"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm tracking-tight">MayFlower CSKH</h4>
                        <p class="text-[11px] text-pink-100 flex items-center gap-1">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 inline-block animate-ping"></span>
                            Trực tuyến &bull; Phản hồi ngay
                        </p>
                    </div>
                </div>
                <button type="button" onclick="toggleChatWindow()" class="text-white/80 hover:text-white p-1.5 rounded-full hover:bg-white/10 transition">
                    <i class="fa-solid fa-xmark text-base"></i>
                </button>
            </div>

            <!-- Body: Message Stream or Guest Prompt -->
            <div id="chat-messages-container" class="flex-1 p-4 overflow-y-auto space-y-3 bg-[#FFF8F5]/60 text-xs">
                <!-- Loaded dynamically by JS -->
                <div class="text-center py-8 text-[#9A8580]">
                    <i class="fa-solid fa-circle-notch fa-spin text-[#DF7788] text-xl mb-2 block"></i>
                    Đang kết nối tới tiệm hoa...
                </div>
            </div>

            <!-- Quick Inquiry Chips -->
            <div class="px-4 py-2 bg-white border-t border-[#F0DAD6] flex items-center gap-1.5 overflow-x-auto text-[11px] whitespace-nowrap">
                <button type="button" onclick="sendQuickCustomerMessage('Shop có giao hỏa tốc trong 2h không ạ?')"
                        class="px-2.5 py-1 rounded-full bg-[#FCEDEA] hover:bg-[#F0DAD6] text-[#DF7788] font-semibold border border-[#F0DAD6] transition">
                    Giao hỏa tốc 2h?
                </button>
                <button type="button" onclick="sendQuickCustomerMessage('Mẫu hoa này có thể viết thiệp chúc mừng riêng không shop?')"
                        class="px-2.5 py-1 rounded-full bg-[#FCEDEA] hover:bg-[#F0DAD6] text-[#DF7788] font-semibold border border-[#F0DAD6] transition">
                    Viết thiệp riêng?
                </button>
                <button type="button" onclick="sendQuickCustomerMessage('Mẫu này hôm nay còn hoa tươi không ạ?')"
                        class="px-2.5 py-1 rounded-full bg-[#FCEDEA] hover:bg-[#F0DAD6] text-[#DF7788] font-semibold border border-[#F0DAD6] transition">
                    Còn hoa tươi không?
                </button>
            </div>

            <!-- Input area -->
            <div class="p-3 bg-white border-t border-[#F0DAD6]">
                <form id="customerChatForm" onsubmit="handleSendCustomerChat(event)" class="space-y-2">
                    <!-- Image Preview if chosen -->
                    <div id="customerChatImagePreview" class="hidden items-center gap-2 p-1.5 bg-[#FCEDEA] rounded-xl border border-[#F0DAD6]">
                        <img id="chatImgThumb" src="" class="w-8 h-8 rounded object-cover">
                        <span id="chatImgName" class="text-[10px] text-[#594743] truncate flex-1 font-medium"></span>
                        <button type="button" onclick="clearCustomerChatImage()" class="text-xs text-rose-500 font-bold px-1.5">&times;</button>
                    </div>

                    <div class="flex items-center gap-2">
                        <!-- Image Attachment Button -->
                        <label class="cursor-pointer p-2.5 rounded-full bg-[#FFF8F5] hover:bg-[#FCEDEA] border border-[#F0DAD6] text-[#DF7788] transition flex-shrink-0" title="Gửi ảnh mẫu hoa">
                            <i class="fa-solid fa-camera text-xs"></i>
                            <input type="file" id="customerChatFile" accept="image/*" class="hidden" onchange="previewCustomerChatImage(this)">
                        </label>

                        <!-- Input field -->
                        <input type="text" id="customerChatInput" placeholder="Nhắn tin cho MayFlower..."
                               class="flex-1 px-3.5 py-2.5 bg-[#FFF8F5] border border-[#F0DAD6] rounded-full text-xs text-[#594743] focus:outline-none focus:border-[#DF7788]">

                        <!-- Send Button -->
                        <button type="submit" class="p-2.5 px-3.5 rounded-full bg-[#DF7788] hover:bg-[#D96F83] text-white text-xs font-bold transition flex-shrink-0 shadow-sm">
                            <i class="fa-solid fa-paper-plane"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleMobileMenu() {
            const drawer = document.getElementById('mobile-menu-drawer');
            drawer.classList.toggle('hidden');
        }

        // --- LIVE CHAT SYSTEM ---
        let currentChatConversationId = null;
        let chatPollingInterval = null;
        let isChatOpen = false;

        function toggleChatWindow() {
            const popup = document.getElementById('chat-popup-window');
            isChatOpen = !isChatOpen;
            if (isChatOpen) {
                popup.classList.remove('hidden');
                popup.classList.add('flex');
                initCustomerChat();
                if (!chatPollingInterval) {
                    chatPollingInterval = setInterval(pollCustomerMessages, 3500);
                }
            } else {
                popup.classList.remove('flex');
                popup.classList.add('hidden');
                if (chatPollingInterval) {
                    clearInterval(chatPollingInterval);
                    chatPollingInterval = null;
                }
            }
        }

        function initCustomerChat() {
            fetch('/chat/init')
                .then(res => res.json())
                .then(data => {
                    const container = document.getElementById('chat-messages-container');
                    if (!data.authenticated) {
                        container.innerHTML = `
                            <div class="text-center py-10 space-y-3">
                                <div class="w-14 h-14 mx-auto rounded-full bg-[#FCEDEA] text-[#DF7788] flex items-center justify-center text-xl">
                                    <i class="fa-solid fa-lock"></i>
                                </div>
                                <h5 class="font-bold text-[#594743]">Đăng nhập để chat trực tiếp</h5>
                                <p class="text-[11px] text-[#9A8580] px-4">Đăng nhập tài khoản để được tư vấn viên hỗ trợ chọn hoa, giữ hoa và nhận ưu đãi riêng.</p>
                                <a href="{{ route('login') }}" class="inline-block mt-2 bg-[#DF7788] hover:bg-[#D96F83] text-white text-xs font-bold px-5 py-2.5 rounded-full shadow-md transition">
                                    Đăng nhập ngay
                                </a>
                            </div>
                        `;
                        return;
                    }

                    currentChatConversationId = data.conversation_id;
                    renderCustomerMessages(data.messages || []);
                })
                .catch(err => console.log('Chat init error:', err));
        }

        function pollCustomerMessages() {
            if (!currentChatConversationId || !isChatOpen) return;
            fetch(`/chat/messages/${currentChatConversationId}`)
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.messages) {
                        renderCustomerMessages(data.messages);
                    }
                })
                .catch(err => console.log('Poll chat error:', err));
        }

        function renderCustomerMessages(messages) {
            const container = document.getElementById('chat-messages-container');
            if (!container) return;

            if (messages.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-8 text-[#9A8580]">
                        <p class="font-bold text-[#594743] mb-1">Xin chào bạn! 🌸</p>
                        <p class="text-[11px]">Bạn muốn MayFlower hỗ trợ chọn mẫu hoa hoặc thiết kế thiệp chúc mừng nào hôm nay?</p>
                    </div>
                `;
                return;
            }

            let html = '';
            messages.forEach(msg => {
                const isMe = msg.is_me;
                html += `
                    <div class="flex ${isMe ? 'justify-end' : 'justify-start'}">
                        <div class="max-w-[80%] space-y-0.5">
                            <div class="px-3.5 py-2 rounded-2xl text-xs ${isMe ? 'bg-[#DF7788] text-white rounded-br-none shadow-sm' : 'bg-white text-[#594743] border border-[#F0DAD6] rounded-bl-none shadow-sm'}">
                                ${!isMe ? `<p class="font-bold text-[10px] text-[#DF7788] mb-0.5">${msg.sender_name}</p>` : ''}
                                ${msg.message ? `<p class="leading-relaxed whitespace-pre-wrap">${escapeHtml(msg.message)}</p>` : ''}
                                ${msg.image ? `
                                    <div class="mt-1.5">
                                        <a href="${msg.image}" target="_blank">
                                            <img src="${msg.image}" alt="Hình đính kèm" class="rounded-xl max-h-36 object-cover border border-white/20">
                                        </a>
                                    </div>
                                ` : ''}
                            </div>
                            <p class="text-[9px] text-[#9A8580] ${isMe ? 'text-right' : 'text-left'} px-1">
                                ${msg.time}
                            </p>
                        </div>
                    </div>
                `;
            });
            container.innerHTML = html;
            container.scrollTop = container.scrollHeight;
        }

        function previewCustomerChatImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('chatImgThumb').src = e.target.result;
                    document.getElementById('chatImgName').textContent = input.files[0].name;
                    document.getElementById('customerChatImagePreview').classList.remove('hidden');
                    document.getElementById('customerChatImagePreview').classList.add('flex');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        function clearCustomerChatImage() {
            const input = document.getElementById('customerChatFile');
            if (input) input.value = '';
            const preview = document.getElementById('customerChatImagePreview');
            if (preview) {
                preview.classList.remove('flex');
                preview.classList.add('hidden');
            }
        }

        function sendQuickCustomerMessage(text) {
            const input = document.getElementById('customerChatInput');
            if (input) {
                input.value = text;
                document.getElementById('customerChatForm').dispatchEvent(new Event('submit'));
            }
        }

        function handleSendCustomerChat(e) {
            e.preventDefault();
            if (!currentChatConversationId) {
                showToast('Vui lòng đăng nhập để gửi tin nhắn.');
                return;
            }

            const input = document.getElementById('customerChatInput');
            const fileInput = document.getElementById('customerChatFile');
            const message = input.value.trim();
            const file = fileInput.files[0];

            if (!message && !file) return;

            const formData = new FormData();
            formData.append('conversation_id', currentChatConversationId);
            if (message) formData.append('message', message);
            if (file) formData.append('image', file);

            input.value = '';
            clearCustomerChatImage();

            fetch('/chat/send', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    pollCustomerMessages();
                } else if (data.error) {
                    showToast(data.error);
                }
            })
            .catch(err => console.log('Send error:', err));
        }

        // --- GLOBAL AJAX ADD TO CART ---
        window.ajaxAddToCart = function(formOrEvent, productId, variantId, quantity = 1) {
            let form = null;
            if (formOrEvent && formOrEvent.preventDefault) {
                formOrEvent.preventDefault();
                form = formOrEvent.target;
            } else if (formOrEvent instanceof HTMLFormElement) {
                form = formOrEvent;
            }

            const formData = form ? new FormData(form) : new FormData();
            if (!formData.has('product_id')) formData.append('product_id', productId);
            if (variantId && !formData.has('variant_id')) formData.append('variant_id', variantId);
            if (!formData.has('quantity')) formData.append('quantity', quantity);

            fetch('{{ route("cart.store") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showToast(data.message || 'Đã thêm bó hoa vào giỏ hàng thành công! 💐');
                    // Update Cart Badge Counter in header
                    const cartBadge = document.getElementById('cart-badge');
                    if (cartBadge) {
                        cartBadge.textContent = data.cart_count;
                        cartBadge.classList.remove('hidden');
                        cartBadge.classList.add('animate-bounce');
                        setTimeout(() => cartBadge.classList.remove('animate-bounce'), 1000);
                    }
                } else if (data.error) {
                    showToast(data.error);
                }
            })
            .catch(err => {
                console.log('AJAX Cart error:', err);
                if (form) form.submit(); // fallback to normal submit if any network error
            });
        };

        // Attach listener to any form with .ajax-add-to-cart
        document.addEventListener('submit', function (e) {
            if (e.target.matches('.ajax-add-to-cart')) {
                e.preventDefault();
                window.ajaxAddToCart(e.target);
            }
        });

        // Check unread chat badge
        function checkChatUnread() {
            fetch('/chat/unread-count')
                .then(res => res.json())
                .then(data => {
                    const badge = document.getElementById('chat-unread-badge');
                    if (badge && data.count > 0) {
                        badge.textContent = data.count;
                        badge.classList.remove('hidden');
                        badge.classList.add('flex');
                    }
                })
                .catch(err => {});
        }

        document.addEventListener('DOMContentLoaded', function () {
            checkChatUnread();
        });

        function escapeHtml(text) {
            const map = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' };
            return text.replace(/[&<>"']/g, m => map[m]);
        }

        // Lightweight Wishlist Manager (LocalStorage)
        function getWishlist() {
            try {
                return JSON.parse(localStorage.getItem('bloom_wishlist') || '[]');
            } catch (e) {
                return [];
            }
        }

        function updateWishlistBadge() {
            const list = getWishlist();
            const badge = document.getElementById('wishlist-badge');
            if (badge) {
                if (list.length > 0) {
                    badge.innerText = list.length;
                    badge.classList.remove('hidden');
                } else {
                    badge.classList.add('hidden');
                }
            }
            // Update heart icons on page
            document.querySelectorAll('.btn-wishlist-toggle').forEach(btn => {
                const pid = parseInt(btn.getAttribute('data-product-id'));
                const icon = btn.querySelector('i');
                if (list.some(item => item.id === pid)) {
                    icon.className = 'fa-solid fa-heart text-[#DF7788]';
                } else {
                    icon.className = 'fa-regular fa-heart text-[#9A8580] group-hover:text-[#DF7788]';
                }
            });
        }

        function toggleWishlist(product) {
            let list = getWishlist();
            const index = list.findIndex(item => item.id === product.id);
            if (index > -1) {
                list.splice(index, 1);
                showToast(`Đã xóa "${product.name}" khỏi danh sách yêu thích.`);
            } else {
                list.push(product);
                showToast(`Đã thêm "${product.name}" vào danh sách yêu thích! 💕`);
            }
            localStorage.setItem('bloom_wishlist', JSON.stringify(list));
            updateWishlistBadge();
        }

        function showToast(message) {
            const container = document.getElementById('toast-container');
            if (!container) return;
            const toast = document.createElement('div');
            toast.className = 'toast-msg';
            toast.innerHTML = `<i class="fa-solid fa-heart text-[#DF7788]"></i> <span>${message}</span>`;
            container.appendChild(toast);
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transition = 'opacity 0.3s ease';
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        document.addEventListener('DOMContentLoaded', updateWishlistBadge);

        // --- LIVE AJAX PRODUCT SEARCH WITH DEBOUNCE ---
        (function initLiveAjaxSearch() {
            const searchInputs = document.querySelectorAll('input[data-live-search]');
            if (!searchInputs.length) return;

            searchInputs.forEach(input => {
                const mode = input.getAttribute('data-live-search');
                const panel = document.getElementById('live-search-results-' + mode);
                if (!panel) return;

                let timer = null;
                let controller = null;

                input.addEventListener('input', function () {
                    const kw = this.value.trim();
                    clearTimeout(timer);

                    if (kw.length === 0) {
                        panel.classList.add('hidden');
                        panel.innerHTML = '';
                        return;
                    }

                    timer = setTimeout(async () => {
                        if (controller) controller.abort();
                        controller = new AbortController();

                        try {
                            const url = '{{ route("products.ajaxSearch") }}?keyword=' + encodeURIComponent(kw);
                            const res = await fetch(url, {
                                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                                signal: controller.signal
                            });
                            if (!res.ok) return;
                            const data = await res.json();

                            if (!data.products || data.products.length === 0) {
                                panel.innerHTML = `
                                    <div class="p-4 text-center text-xs text-[#9A8580]">
                                        <i class="fa-solid fa-magnifying-glass text-[#DF7788] mb-1 block"></i>
                                        Không tìm thấy sản phẩm phù hợp cho "<strong>${escapeHtml(kw)}</strong>"
                                    </div>
                                `;
                                panel.classList.remove('hidden');
                                return;
                            }

                            let html = '<div class="divide-y divide-[#F0DAD6]">';
                            data.products.forEach(p => {
                                html += `
                                    <a href="${p.url}" class="flex items-center gap-3 p-3 hover:bg-[#FFF8F5] transition">
                                        <img src="${p.image}" alt="${escapeHtml(p.name)}" class="w-11 h-11 rounded-xl object-cover border border-[#F0DAD6] flex-shrink-0">
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs font-bold text-[#594743] truncate">${escapeHtml(p.name)}</p>
                                            <p class="text-[10px] text-[#9A8580]">${escapeHtml(p.category)} &bull; ${escapeHtml(p.sku)}</p>
                                        </div>
                                        <span class="text-xs font-black text-[#D96F83] whitespace-nowrap">${p.price_formatted}</span>
                                    </a>
                                `;
                            });
                            html += `</div>
                                <a href="{{ route('home') }}?keyword=${encodeURIComponent(kw)}" class="block text-center py-2.5 bg-[#FCEDEA] text-[#D96F83] text-xs font-bold hover:bg-[#F0DAD6] transition">
                                    Xem tất cả kết quả cho "${escapeHtml(kw)}" &rarr;
                                </a>`;

                            panel.innerHTML = html;
                            panel.classList.remove('hidden');
                        } catch (err) {
                            if (err.name !== 'AbortError') {
                                console.log('Live search error:', err);
                            }
                        }
                    }, 300);
                });

                document.addEventListener('click', function (e) {
                    if (!input.contains(e.target) && !panel.contains(e.target)) {
                        panel.classList.add('hidden');
                    }
                });

                input.addEventListener('focus', function () {
                    if (this.value.trim().length > 0 && panel.innerHTML.trim() !== '') {
                        panel.classList.remove('hidden');
                    }
                });
            });
        })();
    </script>
</body>
</html>
