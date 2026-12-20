<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Parfum IDF') }} - Luxury Rose Gold Fragrances</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Tailwind & Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            /* WCAG AA Compliant Design Tokens */
            --brand-plum: #2B1224;          /* Main primary text & dark surfaces */
            --brand-plum-deep: #4A1D3A;     /* Dark gradient stop */
            --brand-plum-dark: #1F0B19;     /* Deepest footer & hero stop */
            --brand-secondary: #5A3A47;     /* Secondary text (contrast > 7:1 on cream) */
            --brand-muted: #785161;         /* Muted caption text (contrast > 4.5:1) */
            --brand-cream: #FFF8F4;         /* Page background cream */
            --brand-cream-text: #FFF1E6;    /* Text on dark plum (contrast > 13:1) */
            --brand-blush: #FFE9F0;         /* Soft blush page background tint */
            --brand-border: #F0CFD9;        /* Card & section divider borders */
            --brand-rose: #B0455F;          /* Rose gold text accent (contrast >= 4.5:1) */
            --brand-rose-deco: #D4748B;     /* Decorative rose accent */
            --brand-gold: #8A6200;          /* Dark gold text on light bg (contrast >= 5.5:1) */
            --brand-gold-light: #E7C873;    /* Light gold text on dark bg (contrast >= 9.8:1) */
            --brand-btn-start: #C2185B;     /* Primary button gradient start */
            --brand-btn-end: #8E2457;       /* Primary button gradient end */
            --brand-btn-hover-start: #A2134B;
            --brand-btn-hover-end: #731A45;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(180deg, #FFF0F5 0%, #FEDCE7 25%, #FFF2F6 55%, #FEDCE7 85%, #FFF0F5 100%);
            background-attachment: fixed;
            color: #2B1224;
            font-size: 1rem;
            line-height: 1.6;
        }

        .font-serif-luxury {
            font-family: 'Playfair Display', Georgia, serif;
        }

        /* High-contrast Rose Gold & Gold Text Utilities */
        .text-plum {
            color: #2B1224 !important;
        }
        .text-secondary-plum {
            color: #5A3A47 !important;
        }
        .text-rose-dark {
            color: #B0455F !important;
        }
        .text-gold-dark {
            color: #8A6200 !important;
        }
        .text-gold-light {
            color: #E7C873 !important;
        }

        /* Gradient & Badges */
        .bg-pink-gold-gradient {
            background: linear-gradient(135deg, #FFE0EC 0%, #FED0E0 50%, #FFF0F6 100%);
        }
        .bg-rose-gold {
            background: linear-gradient(135deg, #B0455F 0%, #8E2457 100%);
        }

        /* Primary Button (WCAG AA Contrast >= 5.5:1) */
        .btn-pink-gold, .btn-primary {
            background: linear-gradient(135deg, #C2185B 0%, #8E2457 100%) !important;
            color: #FFFFFF !important;
            font-weight: 600;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 4px 14px rgba(142, 36, 87, 0.35);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .btn-pink-gold:hover, .btn-primary:hover {
            background: linear-gradient(135deg, #A2134B 0%, #731A45 100%) !important;
            box-shadow: 0 6px 20px rgba(142, 36, 87, 0.5);
            transform: translateY(-2px);
            color: #FFFFFF !important;
        }
        .btn-pink-gold:focus-visible, .btn-primary:focus-visible {
            outline: none;
            box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.9), 0 0 0 5px #8E2457 !important;
        }

        /* Secondary Luxury Button */
        .btn-secondary-luxury {
            background: #FFFFFF !important;
            color: #2B1224 !important;
            border: 1.5px solid #F0CFD9 !important;
            font-weight: 600;
            transition: all 0.25s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .btn-secondary-luxury:hover {
            background: #FFE9F0 !important;
            border-color: #B0455F !important;
            color: #B0455F !important;
            transform: translateY(-2px);
        }

        /* Luxury Card with Hover Lift */
        .card-luxury {
            background: #FFFFFF;
            border: 1px solid #F0CFD9;
            box-shadow: 0 10px 30px rgba(43, 18, 36, 0.05);
            border-radius: 1.25rem;
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s ease, border-color 0.3s ease;
        }
        .card-luxury:hover {
            box-shadow: 0 16px 36px rgba(43, 18, 36, 0.1);
            border-color: #D4748B;
            transform: translateY(-4px);
        }

        /* Eyebrow & Luxury Divider */
        .eyebrow-label {
            font-size: 0.8125rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.18em;
            color: #B0455F;
            display: block;
        }
        .luxury-divider {
            width: 3.5rem;
            height: 3px;
            background: linear-gradient(90deg, #B0455F 0%, #8A6200 100%);
            margin: 0.85rem auto 0;
            border-radius: 9999px;
        }
        .luxury-divider-left {
            margin-left: 0;
            margin-right: auto;
        }

        /* Navbar Links with Smooth Gold Underline on Hover */
        .nav-link-luxury {
            position: relative;
            color: #2B1224;
            font-weight: 600;
            font-size: 0.9375rem;
            transition: color 0.25s ease;
            text-decoration: none;
            padding-bottom: 0.35rem;
            white-space: nowrap;
        }
        .nav-link-luxury::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, #B0455F 0%, #8A6200 100%);
            transform: scaleX(0);
            transform-origin: right;
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .nav-link-luxury:hover {
            color: #B0455F;
        }
        .nav-link-luxury:hover::after, .nav-link-luxury.active::after {
            transform: scaleX(1);
            transform-origin: left;
        }
        .nav-link-luxury.active {
            color: #B0455F;
            font-weight: 700;
        }

        /* Luxury Footer Styling (WCAG AAA High Contrast Plum & Champagne Gold) */
        .footer-luxury {
            background: linear-gradient(180deg, #2B1224 0%, #200B1A 40%, #170513 100%) !important;
            color: #FFF1E6 !important;
            border-top: 2px solid #8A6200 !important;
            box-shadow: 0 -15px 40px rgba(23, 5, 19, 0.7) !important;
        }
        .footer-heading {
            font-family: 'Playfair Display', serif !important;
            color: #E7C873 !important;
            font-size: 0.9375rem !important;
            font-weight: 700 !important;
            letter-spacing: 0.08em !important;
            text-transform: uppercase !important;
        }
        .footer-accent-line {
            width: 2.5rem;
            height: 2px;
            background: linear-gradient(90deg, #E7C873 0%, rgba(231, 200, 115, 0) 100%);
            margin-top: 0.35rem;
            margin-bottom: 0.85rem;
        }
        .footer-link {
            color: #FFF1E6 !important;
            font-size: 0.875rem !important;
            font-weight: 500 !important;
            transition: all 0.25s ease !important;
            display: inline-block !important;
            text-decoration: none !important;
        }
        .footer-link:hover {
            color: #E7C873 !important;
            transform: translateX(4px) !important;
        }
        .footer-desc {
            color: #FFF1E6 !important;
            font-size: 0.875rem !important;
            line-height: 1.65 !important;
        }
        .footer-social-btn {
            width: 2.5rem !important;
            height: 2.5rem !important;
            border-radius: 9999px !important;
            background: rgba(255, 255, 255, 0.08) !important;
            border: 1px solid rgba(231, 200, 115, 0.35) !important;
            color: #E7C873 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-size: 0.9375rem !important;
            transition: all 0.3s ease !important;
            text-decoration: none !important;
        }
        .footer-social-btn:hover {
            background: linear-gradient(135deg, #E7C873 0%, #D4AF37 100%) !important;
            border-color: #E7C873 !important;
            color: #2B1224 !important;
            transform: translateY(-2px) !important;
            box-shadow: 0 6px 20px rgba(231, 200, 115, 0.35) !important;
        }
        .footer-contact-item {
            display: flex !important;
            align-items: center !important;
            gap: 0.75rem !important;
            color: #FFF1E6 !important;
            font-size: 0.875rem !important;
            font-weight: 500 !important;
            text-decoration: none !important;
            transition: all 0.25s ease !important;
        }
        .footer-contact-item:hover {
            color: #E7C873 !important;
        }
        .footer-contact-badge {
            width: 2rem !important;
            height: 2rem !important;
            border-radius: 9999px !important;
            background: rgba(231, 200, 115, 0.15) !important;
            border: 1px solid rgba(231, 200, 115, 0.4) !important;
            color: #E7C873 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            flex-shrink: 0 !important;
            font-size: 0.8125rem !important;
            transition: all 0.25s ease !important;
        }
        .footer-contact-item:hover .footer-contact-badge {
            background: #E7C873 !important;
            color: #2B1224 !important;
            border-color: #E7C873 !important;
        }
        .footer-copyright {
            color: #FFF1E6 !important;
            font-size: 0.875rem !important;
            font-weight: 500 !important;
        }
        .floating-wa-btn {
            background: linear-gradient(135deg, #25D366 0%, #128C7E 100%) !important;
            color: #FFFFFF !important;
            box-shadow: 0 10px 25px rgba(18, 140, 126, 0.45) !important;
            border: 1px solid rgba(255, 255, 255, 0.3) !important;
            transition: all 0.3s ease !important;
            text-decoration: none !important;
        }
        .floating-wa-btn:hover {
            transform: scale(1.05) translateY(-2px) !important;
            box-shadow: 0 14px 30px rgba(18, 140, 126, 0.6) !important;
        }

        /* Animations */
        @keyframes luxuryFadeIn {
            from {
                opacity: 0;
                transform: translateY(14px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @keyframes heroFloat {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-12px);
            }
        }
        @media (prefers-reduced-motion: no-preference) {
            .animate-fade-in {
                animation: luxuryFadeIn 0.5s ease-out forwards;
            }
            .hero-float {
                animation: heroFloat 5.5s ease-in-out infinite;
            }
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
    </style>
</head>
<body class="antialiased min-h-screen flex flex-col justify-between">
    <!-- Top Bar Notice (High Contrast Dark Plum to Deep Plum with Light Gold Accent) -->
    <div class="text-[10px] sm:text-xs py-1.5 sm:py-2 px-3 sm:px-4 text-center tracking-wider sm:tracking-widest font-semibold border-b border-amber-400/20 shadow-xs leading-snug"
         style="background: linear-gradient(90deg, #2B1224 0%, #4A1D3A 50%, #2B1224 100%); color: #FFF1E6;">
        <span class="inline-flex items-center justify-center gap-1.5 sm:gap-2">
            <i class="fa-solid fa-crown text-[#E7C873] text-[10px] sm:text-[11px] flex-shrink-0"></i>
            <span>{{ config('store.top_bar_notice') }}</span>
        </span>
    </div>

    <!-- Navigation Header (Cute Pastel Pink & Champagne Gold Gradient matching Hero) -->
    <header x-data="{ mobileMenuOpen: false }"
            class="sticky top-0 z-50 backdrop-blur-md border-b-2 border-[#E7C873]/55 shadow-[0_6px_24px_rgba(142,36,87,0.12)]"
            style="background: linear-gradient(90deg, rgba(255, 224, 236, 0.96) 0%, rgba(255, 244, 248, 0.96) 50%, rgba(255, 220, 235, 0.96) 100%);">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16 sm:h-20 gap-2">
                
                <!-- Mobile Hamburger + Logo Brand -->
                <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                    <button type="button"
                            @click="mobileMenuOpen = !mobileMenuOpen"
                            aria-label="Buka menu navigasi"
                            :aria-expanded="mobileMenuOpen ? 'true' : 'false'"
                            class="md:hidden w-9 h-9 rounded-full bg-white/85 border border-[#E6B8C8] flex items-center justify-center text-[#2B1224] hover:text-[#9C284B] flex-shrink-0">
                        <i class="fa-solid text-sm" :class="mobileMenuOpen ? 'fa-xmark' : 'fa-bars'"></i>
                    </button>

                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 group min-w-0">
                        <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-full flex items-center justify-center shadow-md ring-2 ring-[#E7C873]/60 group-hover:scale-105 transition-transform duration-300 flex-shrink-0"
                             style="background: linear-gradient(135deg, #C2185B 0%, #8E2457 100%);">
                            <i class="fa-solid fa-spray-can text-white text-sm sm:text-lg"></i>
                        </div>
                        <div class="min-w-0">
                            <span class="font-serif-luxury font-bold text-lg sm:text-2xl tracking-wider text-[#2B1224] block leading-none truncate">PARFUM <span class="text-[#9C284B]">IDF</span></span>
                            <span class="text-[9px] sm:text-[11px] tracking-[0.16em] sm:tracking-[0.25em] text-[#7A5600] font-bold uppercase block mt-0.5 sm:mt-1 truncate">Haute Parfumerie</span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Navigation Links with Gold Line Animation -->
                <nav class="hidden md:flex items-center gap-7 font-medium text-sm" style="gap: 1.75rem;">
                    <a href="{{ route('home') }}" class="nav-link-luxury {{ request()->routeIs('home') ? 'active' : '' }}">
                        Beranda
                    </a>
                    <a href="{{ route('catalog.index') }}" class="nav-link-luxury {{ request()->routeIs('catalog.*') ? 'active' : '' }}">
                        Katalog Wewangian
                    </a>
                    @auth
                        <a href="{{ route('orders.index') }}" class="nav-link-luxury {{ request()->routeIs('orders.*') ? 'active' : '' }}">
                            Pesanan Saya
                        </a>
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="px-3.5 py-1.5 rounded-full bg-white/85 text-[#7A5600] border border-[#E7C873] text-xs font-bold hover:bg-white transition-all flex items-center gap-1.5 shadow-2xs whitespace-nowrap">
                                <i class="fa-solid fa-crown text-[#8A6200]"></i> Admin Panel
                            </a>
                        @endif
                    @endauth
                </nav>

                <!-- Action Icons & Account -->
                <div class="flex items-center gap-2 sm:gap-3.5 flex-shrink-0">
                    <!-- Search Bar Shortcut -->
                    <form action="{{ route('catalog.index') }}" method="GET" class="hidden sm:flex items-center relative">
                        <input type="text" name="q" placeholder="Cari parfum, notes..." value="{{ request('q') }}"
                            class="w-44 lg:w-48 focus:w-64 transition-all duration-300 pl-9 pr-4 py-2 text-xs rounded-full border border-[#E6B8C8] bg-white/90 text-[#2B1224] placeholder-[#5A3A47] focus:bg-white focus:border-[#9C284B] focus:ring-0 shadow-2xs">
                        <i class="fa-solid fa-magnifying-glass absolute left-3.5 text-[#9C284B] text-xs"></i>
                    </form>

                    <!-- Cart Icon -->
                    @auth
                        @php
                            $cartCount = \App\Models\Cart::where('user_id', Auth::id())->sum('quantity');
                        @endphp
                        <a href="{{ route('cart.index') }}" class="relative w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white/85 hover:bg-white border border-[#E6B8C8] flex items-center justify-center text-[#2B1224] hover:text-[#9C284B] transition-all shadow-2xs" title="Keranjang Belanja" aria-label="Keranjang Belanja">
                            <i class="fa-solid fa-bag-shopping text-base sm:text-lg"></i>
                            @if($cartCount > 0)
                                <span class="absolute -top-1.5 -right-1.5 bg-[#C2185B] text-white text-[10px] sm:text-[11px] font-bold w-5 h-5 rounded-full flex items-center justify-center border-2 border-white shadow-sm">
                                    {{ $cartCount }}
                                </span>
                            @endif
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="relative w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-white/85 hover:bg-white border border-[#E6B8C8] flex items-center justify-center text-[#2B1224] hover:text-[#9C284B] transition-all shadow-2xs" title="Keranjang Belanja" aria-label="Keranjang Belanja">
                            <i class="fa-solid fa-bag-shopping text-base sm:text-lg"></i>
                        </a>
                    @endauth

                    <!-- User Profile / Auth Dropdown -->
                    @auth
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" aria-label="Menu akun pengguna" class="flex items-center gap-1.5 sm:gap-2 text-sm font-semibold text-[#2B1224] hover:text-[#9C284B] bg-white/85 hover:bg-white border border-[#E6B8C8] rounded-full p-1 sm:pl-1.5 sm:pr-3 sm:py-1 transition-all shadow-2xs focus:outline-none">
                                <div class="w-7 h-7 rounded-full bg-gradient-to-br from-[#FFE9F0] to-[#F8C6D8] border border-[#E6B8C8] text-[#9C284B] flex items-center justify-center font-bold text-xs">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                                </div>
                                <span class="hidden lg:inline text-xs font-bold text-[#2B1224]">{{ Auth::user()->name }}</span>
                                <i class="hidden sm:inline fa-solid fa-chevron-down text-[10px] text-[#5A3A47]"></i>
                            </button>

                            <div x-show="open" @click.away="open = false" x-transition
                                class="absolute right-0 mt-3 w-52 bg-white rounded-2xl shadow-xl border border-[#F0CFD9] py-2 z-50">
                                <div class="px-4 py-2 border-b border-[#F0CFD9]/50">
                                    <p class="text-[11px] text-[#5A3A47]">Login sebagai:</p>
                                    <p class="text-xs font-bold text-[#2B1224] truncate">{{ Auth::user()->email }}</p>
                                </div>
                                <a href="{{ route('orders.index') }}" class="block px-4 py-2.5 text-xs font-semibold text-[#2B1224] hover:bg-[#FFE9F0] hover:text-[#B0455F] transition-colors">
                                    <i class="fa-solid fa-box mr-2 text-[#B0455F]"></i> Pesanan Saya
                                </a>
                                @if(Auth::user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2.5 text-xs text-[#8A6200] font-bold hover:bg-amber-50 transition-colors">
                                        <i class="fa-solid fa-gauge mr-2 text-[#8A6200]"></i> Dashboard Admin
                                    </a>
                                @endif
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2.5 text-xs font-semibold text-rose-700 hover:bg-rose-50 transition-colors">
                                        <i class="fa-solid fa-right-from-bracket mr-2"></i> Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center gap-1.5 sm:gap-2">
                            <a href="{{ route('login') }}" class="text-xs font-bold text-[#2B1224] hover:text-[#9C284B] px-2 sm:px-3 py-1.5 sm:py-2 transition-colors">Masuk</a>
                            <a href="{{ route('register') }}" class="text-xs font-bold btn-pink-gold px-3.5 sm:px-5 py-1.5 sm:py-2 rounded-full">Daftar</a>
                        </div>
                    @endauth
                </div>
            </div>

            <!-- Mobile Dropdown Navigation Drawer -->
            <div x-show="mobileMenuOpen"
                 @click.away="mobileMenuOpen = false"
                 x-transition
                 style="display: none;"
                 class="md:hidden pb-4 pt-2 border-t border-[#E6B8C8]/70 space-y-3">
                <form action="{{ route('catalog.index') }}" method="GET" class="relative sm:hidden">
                    <input type="text" name="q" placeholder="Cari parfum atau notes aroma..." value="{{ request('q') }}"
                        class="w-full pl-9 pr-4 py-2.5 text-xs rounded-full border border-[#E6B8C8] bg-white text-[#2B1224] placeholder-[#5A3A47] focus:border-[#9C284B] focus:ring-0">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-[#9C284B] text-xs"></i>
                </form>

                <nav class="flex flex-col space-y-1.5 text-sm font-semibold">
                    <a href="{{ route('home') }}" class="px-3.5 py-2.5 rounded-xl {{ request()->routeIs('home') ? 'bg-white text-[#9C284B] font-bold shadow-2xs' : 'text-[#2B1224] hover:bg-white/70' }}">
                        Beranda
                    </a>
                    <a href="{{ route('catalog.index') }}" class="px-3.5 py-2.5 rounded-xl {{ request()->routeIs('catalog.*') ? 'bg-white text-[#9C284B] font-bold shadow-2xs' : 'text-[#2B1224] hover:bg-white/70' }}">
                        Katalog Wewangian
                    </a>
                    @auth
                        <a href="{{ route('orders.index') }}" class="px-3.5 py-2.5 rounded-xl {{ request()->routeIs('orders.*') ? 'bg-white text-[#9C284B] font-bold shadow-2xs' : 'text-[#2B1224] hover:bg-white/70' }}">
                            Pesanan Saya
                        </a>
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="px-3.5 py-2.5 rounded-xl bg-amber-50 text-[#7A5600] border border-[#E7C873]/70 font-bold flex items-center gap-2">
                                <i class="fa-solid fa-crown text-[#8A6200]"></i> Admin Panel
                            </a>
                        @endif
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    <!-- Flash Notifications (Rendered only when present so Hero sits flush under Header) -->
    @if(session('success') || session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 w-full space-y-2">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs rounded-xl p-4 flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-emerald-500 text-lg"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-800 text-xs rounded-xl p-4 flex items-center justify-between shadow-sm">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-exclamation text-rose-500 text-lg"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            @endif
        </div>
    @endif

    <!-- Main Content Area -->
    <main class="flex-grow">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <!-- Footer Deep Plum & Pink Gold Luxury -->
    <footer class="footer-luxury pt-16 pb-10 mt-16 relative overflow-hidden" style="background: linear-gradient(180deg, #2B1224 0%, #200B1A 40%, #170513 100%) !important; color: #FFF1E6 !important; border-top: 2px solid #8A6200 !important;">
        <!-- Subtle luxury glow ornament in background -->
        <div class="absolute -top-24 -left-24 w-96 h-96 rounded-full bg-pink-500/10 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -right-24 w-96 h-96 rounded-full bg-amber-400/10 blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 pb-12" style="border-bottom: 1px solid rgba(255, 255, 255, 0.12);">
                <!-- Col 1: Brand Info -->
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center shadow-md" style="background: linear-gradient(135deg, #C2185B 0%, #8E2457 100%);">
                            <i class="fa-solid fa-spray-can text-white text-base"></i>
                        </div>
                        <span class="font-serif-luxury font-bold text-xl tracking-wider" style="color: #FFFFFF !important;">PARFUM IDF</span>
                    </div>
                    <p class="footer-desc">
                        Rumah wewangian mewah dengan kombinasi ekstrak bunga pilihan, kayu berharga, dan piramida aroma bertaraf internasional.
                    </p>
                    <!-- 4 Social Icons: Instagram, TikTok, WhatsApp, Shopee -->
                    <div class="flex items-center space-x-3 pt-2">
                        <a href="{{ config('store.instagram_url') }}" 
                           target="_blank" 
                           rel="noopener noreferrer" 
                           aria-label="Instagram Resmi Parfum IDF" 
                           class="footer-social-btn"
                           title="Instagram">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="{{ config('store.tiktok_url') }}" 
                           target="_blank" 
                           rel="noopener noreferrer" 
                           aria-label="TikTok Resmi Parfum IDF" 
                           class="footer-social-btn"
                           title="TikTok">
                            <i class="fa-brands fa-tiktok"></i>
                        </a>
                        <a href="{{ config('store.whatsapp_url') }}" 
                           target="_blank" 
                           rel="noopener noreferrer" 
                           aria-label="WhatsApp Resmi Parfum IDF" 
                           class="footer-social-btn"
                           title="WhatsApp">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>
                        <a href="{{ config('store.shopee_url') }}" 
                           target="_blank" 
                           rel="noopener noreferrer" 
                           aria-label="Shopee Resmi {{ config('store.shopee_name') }}" 
                           class="footer-social-btn"
                           title="Shopee">
                            <svg role="img" viewBox="0 0 24 24" class="w-4 h-4 fill-current" xmlns="http://www.w3.org/2000/svg">
                                <title>Shopee</title>
                                <path d="M15.9414 17.9633c.229-1.879-.981-3.077-4.1758-4.0969-1.548-.528-2.277-1.22-2.26-2.1719.065-1.056 1.048-1.825 2.352-1.85a5.2898 5.2898 0 0 1 2.8838.89c.116.072.197.06.263-.039.09-.145.315-.494.39-.62.051-.081.061-.187-.068-.281-.185-.1369-.704-.4149-.983-.5319a6.4697 6.4697 0 0 0-2.5118-.514c-1.909.008-3.4129 1.215-3.5389 2.826-.082 1.1629.494 2.1078 1.73 2.8278.262.152 1.6799.716 2.2438.892 1.774.552 2.695 1.5419 2.478 2.6969-.197 1.047-1.299 1.7239-2.818 1.7439-1.2039-.046-2.2878-.537-3.1278-1.19l-.141-.11c-.104-.08-.218-.075-.287.03-.05.077-.376.547-.458.67-.077.108-.035.168.045.234.35.293.817.613 1.134.775a6.7097 6.7097 0 0 0 2.8289.727 4.9048 4.9048 0 0 0 2.0759-.354c1.095-.465 1.8029-1.394 1.9449-2.554zM11.9986 1.4009c-2.068 0-3.7539 1.95-3.8329 4.3899h7.6657c-.08-2.44-1.765-4.3899-3.8328-4.3899zm7.8516 22.5981-.08.001-15.7843-.002c-1.074-.04-1.863-.91-1.971-1.991l-.01-.195L1.298 6.2858a.459.459 0 0 1 .45-.494h4.9748C6.8448 2.568 9.1607 0 11.9996 0c2.8388 0 5.1537 2.5689 5.2757 5.7898h4.9678a.459.459 0 0 1 .458.483l-.773 15.5883-.007.131c-.094 1.094-.979 1.9769-2.0709 2.0059z"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Col 2: Navigation -->
                <div>
                    <h4 class="footer-heading">Koleksi Wewangian</h4>
                    <div class="footer-accent-line"></div>
                    <ul class="space-y-3">
                        <li>
                            <a href="{{ route('catalog.index', ['category' => 'parfum-idf']) }}" class="footer-link">
                                Parfum IDF
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('catalog.index', ['category' => 'body-mist']) }}" class="footer-link">
                                Body Mist
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Col 3: Customer Care -->
                <div>
                    <h4 class="footer-heading">Bantuan & Layanan</h4>
                    <div class="footer-accent-line"></div>
                    <ul class="space-y-3">
                        <li>
                            <a href="{{ route('orders.index') }}" class="footer-link">
                                Lacak Pesanan Saya
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('home') }}#scent-pyramid" class="footer-link">
                                Panduan Piramida Aroma
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/produk') }}" class="footer-link">
                                Katalog Lengkap
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Col 4: Contact -->
                <div>
                    <h4 class="footer-heading">Boutique IDF</h4>
                    <div class="footer-accent-line"></div>
                    <ul class="space-y-3">
                        <!-- WhatsApp Direct Link -->
                        <li>
                            <a href="{{ config('store.whatsapp_url') }}" 
                               target="_blank" 
                               rel="noopener noreferrer" 
                               class="footer-contact-item">
                                <span class="footer-contact-badge">
                                    <i class="fa-brands fa-whatsapp"></i>
                                </span>
                                <span>{{ config('store.whatsapp_display') }} (WhatsApp)</span>
                            </a>
                        </li>

                        <!-- Shopee Direct Link -->
                        @if(config('store.shopee_url'))
                            <li>
                                <a href="{{ config('store.shopee_url') }}" 
                                   target="_blank" 
                                   rel="noopener noreferrer" 
                                   class="footer-contact-item">
                                    <span class="footer-contact-badge">
                                        <svg role="img" viewBox="0 0 24 24" class="w-3.5 h-3.5 fill-current" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M15.9414 17.9633c.229-1.879-.981-3.077-4.1758-4.0969-1.548-.528-2.277-1.22-2.26-2.1719.065-1.056 1.048-1.825 2.352-1.85a5.2898 5.2898 0 0 1 2.8838.89c.116.072.197.06.263-.039.09-.145.315-.494.39-.62.051-.081.061-.187-.068-.281-.185-.1369-.704-.4149-.983-.5319a6.4697 6.4697 0 0 0-2.5118-.514c-1.909.008-3.4129 1.215-3.5389 2.826-.082 1.1629.494 2.1078 1.73 2.8278.262.152 1.6799.716 2.2438.892 1.774.552 2.695 1.5419 2.478 2.6969-.197 1.047-1.299 1.7239-2.818 1.7439-1.2039-.046-2.2878-.537-3.1278-1.19l-.141-.11c-.104-.08-.218-.075-.287.03-.05.077-.376.547-.458.67-.077.108-.035.168.045.234.35.293.817.613 1.134.775a6.7097 6.7097 0 0 0 2.8289.727 4.9048 4.9048 0 0 0 2.0759-.354c1.095-.465 1.8029-1.394 1.9449-2.554zM11.9986 1.4009c-2.068 0-3.7539 1.95-3.8329 4.3899h7.6657c-.08-2.44-1.765-4.3899-3.8328-4.3899zm7.8516 22.5981-.08.001-15.7843-.002c-1.074-.04-1.863-.91-1.971-1.991l-.01-.195L1.298 6.2858a.459.459 0 0 1 .45-.494h4.9748C6.8448 2.568 9.1607 0 11.9996 0c2.8388 0 5.1537 2.5689 5.2757 5.7898h4.9678a.459.459 0 0 1 .458.483l-.773 15.5883-.007.131c-.094 1.094-.979 1.9769-2.0709 2.0059z"/>
                                        </svg>
                                    </span>
                                    <span>Shopee: {{ config('store.shopee_name') }}</span>
                                </a>
                            </li>
                        @endif

                        <!-- Conditional Address Display -->
                        @if(config('store.address'))
                            <li class="footer-contact-item">
                                <span class="footer-contact-badge">
                                    <i class="fa-solid fa-location-dot"></i>
                                </span>
                                <span>{{ config('store.address') }}</span>
                            </li>
                        @endif

                        <!-- Conditional Email Display with mailto: -->
                        @if(config('store.email'))
                            <li>
                                <a href="mailto:{{ config('store.email') }}" class="footer-contact-item">
                                    <span class="footer-contact-badge">
                                        <i class="fa-solid fa-envelope"></i>
                                    </span>
                                    <span>{{ config('store.email') }}</span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>

            <!-- Bottom Copyright & Badges -->
            <div class="pt-8 text-center flex flex-col sm:flex-row justify-between items-center gap-4">
                <p class="footer-copyright" style="color: #FFF1E6 !important; font-size: 0.875rem !important; font-weight: 500 !important;">&copy; {{ date('Y') }} Parfum IDF. All rights reserved. Haute Parfumerie &amp; Rose Luxury Edition.</p>
                <div class="flex items-center space-x-5 text-base" style="color: #E7C873;">
                    <i class="fa-solid fa-qrcode" title="QRIS"></i>
                    <i class="fa-solid fa-wallet" title="GoPay & ShopeePay"></i>
                    <i class="fa-solid fa-building-columns" title="Virtual Account"></i>
                    <i class="fa-solid fa-store" title="Alfamart & Indomaret"></i>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Fast Contact -->
    <aside aria-label="Kontak Cepat WhatsApp" class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-40">
        <a href="{{ config('store.whatsapp_url') }}" 
           target="_blank" 
           rel="noopener noreferrer" 
           aria-label="Hubungi WhatsApp Parfum IDF"
           class="floating-wa-btn flex items-center gap-2 sm:gap-3 px-3 py-2.5 sm:pl-3.5 sm:pr-4 rounded-full shadow-2xl">
            <span class="relative flex h-3 w-3">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                <span class="relative inline-flex rounded-full h-3 w-3 bg-white"></span>
            </span>
            <div class="w-7 h-7 rounded-full flex items-center justify-center text-base" style="background: rgba(255, 255, 255, 0.25);">
                <i class="fa-brands fa-whatsapp text-white"></i>
            </div>
            <div class="text-left leading-tight hidden sm:block">
                <span class="text-[9px] uppercase font-bold tracking-wider block" style="color: #D1FAE5;">Boutique WhatsApp</span>
                <span class="text-xs font-bold text-white block">Tanya Parfum IDF</span>
            </div>
        </a>
    </aside>
</body>
</html>
