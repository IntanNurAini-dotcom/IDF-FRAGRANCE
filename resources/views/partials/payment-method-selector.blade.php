@php
    $ewalletMethods = [
        'qris' => [
            'title' => 'QRIS',
            'desc' => 'Scan dari semua E-Wallet & M-Banking',
            'icon' => 'fa-solid fa-qrcode',
            'badge' => 'Instan',
        ],
        'gopay' => [
            'title' => 'GoPay',
            'desc' => 'QRIS / Buka langsung aplikasi GoPay',
            'icon' => 'fa-solid fa-wallet',
            'badge' => 'E-Wallet',
        ],
        'shopeepay' => [
            'title' => 'ShopeePay',
            'desc' => 'Bayar cepat lewat aplikasi ShopeePay',
            'icon' => 'fa-solid fa-mobile-screen-button',
            'badge' => 'E-Wallet',
        ],
    ];

    $vaMethods = [
        'bca' => [
            'title' => 'BCA Virtual Account',
            'desc' => 'm-BCA, KlikBCA, & ATM BCA',
            'short' => 'BCA',
        ],
        'bni' => [
            'title' => 'BNI Virtual Account',
            'desc' => 'BNI Mobile, iBank, & ATM BNI',
            'short' => 'BNI',
        ],
        'bri' => [
            'title' => 'BRI Virtual Account',
            'desc' => 'BRImo, Internet Banking, & ATM BRI',
            'short' => 'BRI',
        ],
        'mandiri' => [
            'title' => 'Mandiri Virtual Account',
            'desc' => 'Livin\' by Mandiri & ATM Mandiri',
            'short' => 'MANDIRI',
        ],
        'permata' => [
            'title' => 'Permata Virtual Account',
            'desc' => 'PermataMobile X & ATM Permata',
            'short' => 'PERMATA',
        ],
    ];

    $cstoreMethods = [
        'alfamart' => [
            'title' => 'Alfamart',
            'desc' => 'Bayar tunai di kasir Alfamart terdekat',
            'short' => 'ALFAMART',
        ],
        'indomaret' => [
            'title' => 'Indomaret',
            'desc' => 'Bayar tunai di kasir Indomaret terdekat',
            'short' => 'INDOMARET',
        ],
    ];
    $compactMode = $compact ?? false;
    $ewalletGrid = $compactMode ? 'grid-cols-1' : 'grid-cols-1 sm:grid-cols-3';
    $vaGrid = $compactMode ? 'grid-cols-1' : 'grid-cols-1 sm:grid-cols-2 lg:grid-cols-3';
    $cstoreGrid = $compactMode ? 'grid-cols-1' : 'grid-cols-1 sm:grid-cols-2';
@endphp

<div class="space-y-5">
    @error('payment_method')
        <div class="p-3 rounded-xl bg-rose-50 border border-rose-300 text-rose-900 text-xs font-semibold flex items-center gap-2">
            <i class="fa-solid fa-circle-exclamation text-rose-600"></i>
            <span>{{ $message }}</span>
        </div>
    @enderror

    <!-- Group 1: QRIS & E-Wallet -->
    <div class="space-y-2.5">
        <p class="text-[11px] font-bold uppercase tracking-widest text-[#8A6200] flex items-center gap-1.5">
            <i class="fa-solid fa-bolt"></i>
            <span>QRIS &amp; Dompet Digital</span>
        </p>
        <div class="grid {{ $ewalletGrid }} gap-3">
            @foreach($ewalletMethods as $key => $item)
                <label class="relative flex items-start gap-3 p-3.5 rounded-2xl border-2 cursor-pointer transition-all select-none focus-within:ring-2 focus-within:ring-[#C2185B]/40"
                       :class="selectedMethod === '{{ $key }}'
                           ? 'border-[#C2185B] bg-[#FFE9F0]/70 shadow-md ring-1 ring-[#C2185B]/20'
                           : 'border-[#F0CFD9] bg-white hover:border-[#D4748B] hover:bg-[#FFE9F0]/25'">
                    <input type="radio" name="payment_method" value="{{ $key }}" x-model="selectedMethod" class="sr-only" required>
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0 transition-colors"
                         :class="selectedMethod === '{{ $key }}' ? 'bg-[#C2185B] text-white' : 'bg-[#FFE9F0] text-[#B0455F]'">
                        <i class="{{ $item['icon'] }} text-base"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-1">
                            <span class="font-bold text-xs sm:text-sm text-[#2B1224] block">{{ $item['title'] }}</span>
                            <span x-show="selectedMethod === '{{ $key }}'" class="w-5 h-5 rounded-full bg-[#C2185B] text-white flex items-center justify-center text-[10px] flex-shrink-0">
                                <i class="fa-solid fa-check"></i>
                            </span>
                        </div>
                        <span class="text-[11px] text-[#5A3A47] leading-snug block mt-0.5">{{ $item['desc'] }}</span>
                    </div>
                </label>
            @endforeach
        </div>
    </div>

    <!-- Group 2: Virtual Account Bank -->
    <div class="space-y-2.5">
        <p class="text-[11px] font-bold uppercase tracking-widest text-[#8A6200] flex items-center gap-1.5">
            <i class="fa-solid fa-building-columns"></i>
            <span>Transfer Virtual Account (Verifikasi Otomatis)</span>
        </p>
        <div class="grid {{ $vaGrid }} gap-3">
            @foreach($vaMethods as $key => $item)
                <label class="relative flex items-start gap-3 p-3.5 rounded-2xl border-2 cursor-pointer transition-all select-none focus-within:ring-2 focus-within:ring-[#C2185B]/40"
                       :class="selectedMethod === '{{ $key }}'
                           ? 'border-[#C2185B] bg-[#FFE9F0]/70 shadow-md ring-1 ring-[#C2185B]/20'
                           : 'border-[#F0CFD9] bg-white hover:border-[#D4748B] hover:bg-[#FFE9F0]/25'">
                    <input type="radio" name="payment_method" value="{{ $key }}" x-model="selectedMethod" class="sr-only" required>
                    <div class="px-2 py-1.5 rounded-lg font-mono font-bold text-[10px] tracking-wider flex-shrink-0 border transition-colors"
                         :class="selectedMethod === '{{ $key }}'
                             ? 'bg-[#2B1224] text-[#E7C873] border-[#2B1224]'
                             : 'bg-amber-50 text-[#8A6200] border-amber-300'">
                        {{ $item['short'] }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-1">
                            <span class="font-bold text-xs text-[#2B1224] block truncate">{{ $item['title'] }}</span>
                            <span x-show="selectedMethod === '{{ $key }}'" class="w-5 h-5 rounded-full bg-[#C2185B] text-white flex items-center justify-center text-[10px] flex-shrink-0">
                                <i class="fa-solid fa-check"></i>
                            </span>
                        </div>
                        <span class="text-[11px] text-[#5A3A47] leading-snug block mt-0.5">{{ $item['desc'] }}</span>
                    </div>
                </label>
            @endforeach
        </div>
    </div>

    <!-- Group 3: Gerai Retail -->
    <div class="space-y-2.5">
        <p class="text-[11px] font-bold uppercase tracking-widest text-[#8A6200] flex items-center gap-1.5">
            <i class="fa-solid fa-store"></i>
            <span>Gerai Retail (Tunai di Kasir)</span>
        </p>
        <div class="grid {{ $cstoreGrid }} gap-3">
            @foreach($cstoreMethods as $key => $item)
                <label class="relative flex items-start gap-3 p-3.5 rounded-2xl border-2 cursor-pointer transition-all select-none focus-within:ring-2 focus-within:ring-[#C2185B]/40"
                       :class="selectedMethod === '{{ $key }}'
                           ? 'border-[#C2185B] bg-[#FFE9F0]/70 shadow-md ring-1 ring-[#C2185B]/20'
                           : 'border-[#F0CFD9] bg-white hover:border-[#D4748B] hover:bg-[#FFE9F0]/25'">
                    <input type="radio" name="payment_method" value="{{ $key }}" x-model="selectedMethod" class="sr-only" required>
                    <div class="px-2.5 py-1.5 rounded-lg font-mono font-bold text-[10px] tracking-wider flex-shrink-0 border transition-colors"
                         :class="selectedMethod === '{{ $key }}'
                             ? 'bg-[#C2185B] text-white border-[#C2185B]'
                             : 'bg-rose-50 text-[#B0455F] border-rose-200'">
                        {{ $item['short'] }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between gap-1">
                            <span class="font-bold text-xs sm:text-sm text-[#2B1224] block">{{ $item['title'] }}</span>
                            <span x-show="selectedMethod === '{{ $key }}'" class="w-5 h-5 rounded-full bg-[#C2185B] text-white flex items-center justify-center text-[10px] flex-shrink-0">
                                <i class="fa-solid fa-check"></i>
                            </span>
                        </div>
                        <span class="text-[11px] text-[#5A3A47] leading-snug block mt-0.5">{{ $item['desc'] }}</span>
                    </div>
                </label>
            @endforeach
        </div>
    </div>
</div>
