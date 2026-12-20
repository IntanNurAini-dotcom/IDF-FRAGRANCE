<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin Dashboard - {{ config('app.name', 'Parfum IDF') }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind & Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #FFF8F4;
            color: #2B1224;
        }
        .font-serif-luxury {
            font-family: 'Playfair Display', serif;
        }
        .sidebar-admin {
            background: linear-gradient(180deg, #1F0B19 0%, #2B1224 100%);
        }
        .btn-pink-gold {
            background: linear-gradient(135deg, #C2185B 0%, #8E2457 100%);
            color: #ffffff;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .btn-pink-gold:hover {
            background: linear-gradient(135deg, #A8134C 0%, #731A45 100%);
        }
    </style>
</head>
<body class="antialiased flex min-h-screen">
    <!-- Sidebar Admin -->
    <aside class="w-64 sidebar-admin text-white flex-shrink-0 flex flex-col justify-between hidden md:flex">
        <div>
            <!-- Header Logo -->
            <div class="p-6 border-b border-[#4A1D3A] flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-[#C2185B]/20 border border-[#C2185B]/40 flex items-center justify-center text-[#E7C873]">
                    <i class="fa-solid fa-crown text-base"></i>
                </div>
                <div>
                    <h1 class="font-serif-luxury font-bold text-lg tracking-wider text-[#FFF1E6]">PARFUM IDF</h1>
                    <p class="text-[10px] text-[#E7C873]/80 uppercase tracking-widest font-semibold">Admin Control Panel</p>
                </div>
            </div>

            <!-- Navigation Links: Dashboard, Produk, Kategori, Pesanan -->
            <nav class="mt-6 px-4 space-y-1.5 text-xs font-medium">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-[#C2185B]/30 text-[#E7C873] border-l-4 border-[#C2185B] font-bold' : 'text-[#FFF1E6]/80 hover:bg-white/10 hover:text-white' }}">
                    <i class="fa-solid fa-chart-line text-sm w-5 text-[#E7C873]"></i>
                    Dashboard Overview
                </a>

                <a href="{{ route('admin.products.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('admin.products.*') ? 'bg-[#C2185B]/30 text-[#E7C873] border-l-4 border-[#C2185B] font-bold' : 'text-[#FFF1E6]/80 hover:bg-white/10 hover:text-white' }}">
                    <i class="fa-solid fa-spray-can text-sm w-5 text-[#E7C873]"></i>
                    Produk Parfum
                </a>

                <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('admin.categories.*') ? 'bg-[#C2185B]/30 text-[#E7C873] border-l-4 border-[#C2185B] font-bold' : 'text-[#FFF1E6]/80 hover:bg-white/10 hover:text-white' }}">
                    <i class="fa-solid fa-tags text-sm w-5 text-[#E7C873]"></i>
                    Kategori Fragrance
                </a>

                <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('admin.orders.*') ? 'bg-[#C2185B]/30 text-[#E7C873] border-l-4 border-[#C2185B] font-bold' : 'text-[#FFF1E6]/80 hover:bg-white/10 hover:text-white' }}">
                    <i class="fa-solid fa-receipt text-sm w-5 text-[#E7C873]"></i>
                    Kelola Pesanan
                </a>

                <a href="{{ route('admin.aroma-stories.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all {{ request()->routeIs('admin.aroma-stories.*') ? 'bg-[#C2185B]/30 text-[#E7C873] border-l-4 border-[#C2185B] font-bold' : 'text-[#FFF1E6]/80 hover:bg-white/10 hover:text-white' }}">
                    <i class="fa-solid fa-clapperboard text-sm w-5 text-[#E7C873]"></i>
                    Cerita Aroma
                </a>

                <div class="pt-6 pb-2 px-4 text-[10px] uppercase font-bold tracking-wider text-[#E7C873]/70">
                    Situs Utama
                </div>

                <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-[#FFF1E6]/80 hover:bg-white/10 hover:text-white transition-all">
                    <i class="fa-solid fa-globe text-sm w-5 text-teal-400"></i>
                    Lihat Toko (Buyer View)
                </a>
            </nav>
        </div>

        <!-- Footer User info -->
        <div class="p-4 border-t border-[#4A1D3A] flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-[#C2185B]/20 text-[#E7C873] font-bold text-xs flex items-center justify-center border border-[#E7C873]/40">
                    AD
                </div>
                <div class="text-xs truncate">
                    <p class="font-bold text-[#FFF1E6] leading-tight truncate">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] text-[#E7C873]/70 font-medium">Administrator</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" title="Keluar" class="text-[#FFF1E6]/70 hover:text-red-400 text-sm p-1.5">
                    <i class="fa-solid fa-power-off"></i>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-grow flex flex-col min-w-0" x-data="{ mobileMenuOpen: false }">
        <!-- Top Navbar -->
        <header class="bg-white border-b border-[#F0CFD9] h-16 px-4 sm:px-6 flex items-center justify-between shadow-xs sticky top-0 z-30">
            <div class="flex items-center gap-3">
                <button type="button" @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden p-2 rounded-xl text-[#2B1224] hover:bg-[#FFE9F0] focus:outline-none">
                    <i class="fa-solid fa-bars text-lg"></i>
                </button>
                <a href="{{ route('admin.dashboard') }}" class="font-serif-luxury font-bold text-lg text-[#2B1224] block">PARFUM IDF <span class="text-xs text-[#B0455F] font-sans uppercase font-bold tracking-widest hidden sm:inline">ADMIN</span></a>
                <div class="h-4 w-px bg-[#F0CFD9] hidden md:block"></div>
                <h2 class="text-sm font-semibold text-[#5A3A47] hidden md:block">
                    @yield('title', 'Admin Dashboard')
                </h2>
            </div>

            <!-- Top quick links on medium+ screens: Dashboard, Produk, Kategori, Pesanan -->
            <div class="hidden lg:flex items-center space-x-1 text-xs font-semibold">
                <a href="{{ route('admin.dashboard') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-[#FFE9F0] text-[#2B1224] border border-[#F0CFD9] font-bold' : 'text-[#5A3A47] hover:text-[#2B1224]' }}">Dashboard</a>
                <a href="{{ route('admin.products.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.products.*') ? 'bg-[#FFE9F0] text-[#2B1224] border border-[#F0CFD9] font-bold' : 'text-[#5A3A47] hover:text-[#2B1224]' }}">Produk</a>
                <a href="{{ route('admin.categories.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.categories.*') ? 'bg-[#FFE9F0] text-[#2B1224] border border-[#F0CFD9] font-bold' : 'text-[#5A3A47] hover:text-[#2B1224]' }}">Kategori</a>
                <a href="{{ route('admin.orders.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.orders.*') ? 'bg-[#FFE9F0] text-[#2B1224] border border-[#F0CFD9] font-bold' : 'text-[#5A3A47] hover:text-[#2B1224]' }}">Pesanan</a>
                <a href="{{ route('admin.aroma-stories.index') }}" class="px-3 py-1.5 rounded-lg {{ request()->routeIs('admin.aroma-stories.*') ? 'bg-[#FFE9F0] text-[#2B1224] border border-[#F0CFD9] font-bold' : 'text-[#5A3A47] hover:text-[#2B1224]' }}">Cerita Aroma</a>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" target="_blank" class="text-xs font-semibold px-3.5 py-1.5 rounded-full bg-[#FFE9F0] text-[#2B1224] border border-[#F0CFD9] hover:bg-[#FFDCE6] flex items-center gap-1.5 transition-all">
                    <i class="fa-solid fa-globe text-[#B0455F]"></i>
                    <span class="hidden sm:inline">Lihat Toko</span>
                </a>
            </div>
        </header>

        <!-- Mobile Navigation Menu Dropdown -->
        <div x-show="mobileMenuOpen" @click.away="mobileMenuOpen = false" x-transition class="md:hidden bg-[#2B1224] text-[#FFF1E6] px-4 py-4 space-y-2 border-b border-[#4A1D3A] shadow-xl">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold {{ request()->routeIs('admin.dashboard') ? 'bg-[#C2185B]/40 text-[#E7C873]' : 'text-[#FFF1E6]/80' }}">
                <i class="fa-solid fa-chart-line w-4"></i> Dashboard
            </a>
            <a href="{{ route('admin.products.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold {{ request()->routeIs('admin.products.*') ? 'bg-[#C2185B]/40 text-[#E7C873]' : 'text-[#FFF1E6]/80' }}">
                <i class="fa-solid fa-spray-can w-4"></i> Produk Parfum
            </a>
            <a href="{{ route('admin.categories.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold {{ request()->routeIs('admin.categories.*') ? 'bg-[#C2185B]/40 text-[#E7C873]' : 'text-[#FFF1E6]/80' }}">
                <i class="fa-solid fa-tags w-4"></i> Kategori
            </a>
            <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold {{ request()->routeIs('admin.orders.*') ? 'bg-[#C2185B]/40 text-[#E7C873]' : 'text-[#FFF1E6]/80' }}">
                <i class="fa-solid fa-receipt w-4"></i> Pesanan
            </a>
            <a href="{{ route('admin.aroma-stories.index') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold {{ request()->routeIs('admin.aroma-stories.*') ? 'bg-[#C2185B]/40 text-[#E7C873]' : 'text-[#FFF1E6]/80' }}">
                <i class="fa-solid fa-clapperboard w-4"></i> Cerita Aroma
            </a>
            <div class="pt-2 border-t border-[#4A1D3A] flex justify-between items-center text-xs">
                <span class="text-[#E7C873]">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-rose-400 font-bold hover:underline">Keluar</button>
                </form>
            </div>
        </div>

        <!-- Flash messages -->
        <div class="px-6 pt-4">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-300 text-emerald-950 text-xs rounded-xl p-4 flex items-center justify-between shadow-xs mb-4">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-emerald-700 text-lg"></i>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if(session('info'))
                <div class="bg-blue-50 border border-blue-300 text-blue-950 text-xs rounded-xl p-4 flex items-center justify-between shadow-xs mb-4">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-info text-blue-700 text-lg"></i>
                        <span class="font-medium">{{ session('info') }}</span>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-rose-50 border border-rose-300 text-rose-950 text-xs rounded-xl p-4 flex items-center justify-between shadow-xs mb-4">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-exclamation text-rose-700 text-lg"></i>
                        <span class="font-medium">{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="bg-rose-50 border border-rose-300 text-rose-950 text-xs rounded-xl p-4 shadow-xs mb-4">
                    <div class="flex items-center gap-2 font-bold mb-1 text-rose-900">
                        <i class="fa-solid fa-triangle-exclamation text-rose-700"></i>
                        <span>Terdapat kesalahan pengisian formulir:</span>
                    </div>
                    <ul class="list-disc pl-5 space-y-0.5 text-rose-900 font-medium">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <main class="p-6 flex-grow">
            {{ $slot ?? '' }}
            @yield('content')
        </main>
    </div>
</body>
</html>
