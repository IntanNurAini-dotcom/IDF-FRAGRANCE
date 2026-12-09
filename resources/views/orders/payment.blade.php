@extends('layouts.app')

@section('content')
<div class="py-10 bg-gradient-to-b from-[#FFF0F5] via-[#FEDCE7] to-[#FFF0F5] min-h-screen text-[#2B1224]" 
     x-data="{ 
        isPaid: {{ $order->isPaid() ? 'true' : 'false' }},
        isExpired: {{ $order->isExpired() ? 'true' : 'false' }},
        hasPaymentData: {{ $order->hasPaymentData() ? 'true' : 'false' }},
        paymentTypeFormatted: '{{ addslashes($order->formatted_payment_type) }}',
        copiedField: null,
        hours: '00',
        minutes: '00',
        seconds: '00',
        expiryTime: {{ $order->payment_expired_at ? $order->payment_expired_at->timestamp * 1000 : 'null' }},
        pollingTimer: null,
        isSyncing: false,
        showSuccessToast: false,
        
        init() {
            this.updateCountdown();
            setInterval(() => this.updateCountdown(), 1000);

            // Start polling every 5s while unpaid, not expired, and payment data already exists
            if (!this.isPaid && !this.isExpired && this.hasPaymentData) {
                this.startPolling();
            }

            // Cleanup on page unload
            window.addEventListener('beforeunload', () => this.stopPolling());
        },

        startPolling() {
            if (this.pollingTimer) clearInterval(this.pollingTimer);
            this.pollingTimer = setInterval(() => {
                if (this.isPaid || this.isExpired) {
                    this.stopPolling();
                    return;
                }
                this.syncPaymentStatus(true);
            }, 5000);
        },

        stopPolling() {
            if (this.pollingTimer) {
                clearInterval(this.pollingTimer);
                this.pollingTimer = null;
            }
        },

        async syncPaymentStatus(showNotificationOnPaid = false) {
            if (this.isSyncing) return;
            this.isSyncing = true;

            try {
                const response = await fetch('{{ route('orders.sync_payment', $order->id) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').getAttribute('content'),
                        'Accept': 'application/json',
                    }
                });

                if (!response.ok) {
                    throw new Error('HTTP ' + response.status);
                }

                const data = await response.json();

                if (data.is_paid) {
                    const wasAlreadyPaid = this.isPaid;
                    this.isPaid = true;
                    if (data.formatted_payment_type) {
                        this.paymentTypeFormatted = data.formatted_payment_type;
                    }
                    this.stopPolling();

                    if (!wasAlreadyPaid || showNotificationOnPaid) {
                        this.showSuccessToast = true;
                    }
                } else if (data.is_expired || data.order_status === 'cancelled') {
                    this.isExpired = true;
                    this.stopPolling();
                }
            } catch (err) {
                console.error('Gagal sinkron status pembayaran Midtrans:', err);
            } finally {
                this.isSyncing = false;
            }
        },

        updateCountdown() {
            if (!this.expiryTime) return;
            const now = new Date().getTime();
            const distance = this.expiryTime - now;

            if (distance < 0) {
                this.hours = '00';
                this.minutes = '00';
                this.seconds = '00';
                this.isExpired = true;
                this.stopPolling();
                return;
            }

            const h = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const m = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            const s = Math.floor((distance % (1000 * 60)) / 1000);

            this.hours = h < 10 ? '0' + h : h;
            this.minutes = m < 10 ? '0' + m : m;
            this.seconds = s < 10 ? '0' + s : s;
        },

        copyToClipboard(text, fieldName) {
            navigator.clipboard.writeText(text);
            this.copiedField = fieldName;
            setTimeout(() => { this.copiedField = null; }, 2500);
        }
     }">

    <!-- PINK GOLD LUXURY SUCCESS NOTIFICATION TOAST -->
    <div x-show="showSuccessToast" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 transform -translate-y-4 scale-95"
         x-transition:enter-end="opacity-100 transform translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 transform translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 transform -translate-y-4 scale-95"
         class="fixed top-6 right-4 sm:right-8 z-50 max-w-md bg-white border-2 border-[#8A6200] rounded-2xl shadow-2xl p-4 flex items-center gap-3">
        <div class="w-10 h-10 rounded-full bg-gradient-to-r from-[#C2185B] to-[#8E2457] text-white flex items-center justify-center flex-shrink-0 text-base shadow-sm animate-pulse">
            <i class="fa-solid fa-crown text-[#E7C873]"></i>
        </div>
        <div class="flex-grow">
            <h4 class="font-serif-luxury font-bold text-sm text-[#2B1224] flex items-center gap-1.5">
                <span>Pembayaran Berhasil!</span>
                <i class="fa-solid fa-circle-check text-emerald-600 text-xs"></i>
            </h4>
            <p class="text-xs text-[#5A3A47] mt-0.5">
                Pembayaran Anda telah berhasil diverifikasi dan disinkronkan.
            </p>
        </div>
        <button type="button" @click="showSuccessToast = false" class="text-[#5A3A47] hover:text-[#2B1224] p-1">
            <i class="fa-solid fa-xmark text-xs"></i>
        </button>
    </div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- LUXURY SUCCESS OVERLAY SCREEN WHEN PAID -->
        <div x-show="isPaid" x-transition class="bg-white rounded-3xl p-8 border border-[#F0CFD9] shadow-2xl text-center space-y-6 my-6">
            <div class="w-20 h-20 bg-emerald-100 rounded-full flex items-center justify-center mx-auto text-emerald-700 text-3xl shadow-md animate-bounce">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div class="space-y-2">
                <span class="text-xs font-bold tracking-widest text-[#8A6200] uppercase">✦ PARFUM IDF LUXURY ✦</span>
                <h2 class="font-serif-luxury text-3xl font-bold text-[#2B1224]">Pembayaran Berhasil!</h2>
                <p class="text-sm text-[#5A3A47] max-w-md mx-auto">
                    Terima kasih! Pembayaran Anda telah kami terima dan diverifikasi otomatis. Pesanan Anda saat ini sedang disiapkan oleh tim Parfum IDF.
                </p>
            </div>

            <div class="bg-[#FFE9F0]/60 rounded-2xl p-4 max-w-md mx-auto border border-[#F0CFD9] text-left text-xs space-y-2">
                <div class="flex justify-between">
                    <span class="text-[#5A3A47]">Nomor Pesanan:</span>
                    <span class="font-bold text-[#2B1224]">{{ $order->order_number }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-[#5A3A47]">Metode Pembayaran:</span>
                    <span class="font-semibold text-[#8A6200]" x-text="paymentTypeFormatted">{{ $order->formatted_payment_type }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-[#5A3A47]">Total Pembayaran:</span>
                    <span class="font-bold text-[#8A6200] text-sm">{{ $order->formatted_grand_total }}</span>
                </div>
            </div>

            <div class="pt-4 flex flex-col sm:flex-row justify-center gap-3">
                <a href="{{ route('orders.index') }}" class="px-6 py-3 rounded-full btn-pink-gold text-white text-xs font-bold shadow-md hover:scale-105 transition-transform flex items-center justify-center gap-2">
                    <i class="fa-solid fa-receipt"></i>
                    <span>Ke Pesanan Saya</span>
                </a>
                <a href="{{ route('orders.show', $order->id) }}" class="px-6 py-3 rounded-full bg-[#FFE9F0] border border-[#F0CFD9] text-[#2B1224] text-xs font-bold hover:bg-[#FFDCE6] transition-colors flex items-center justify-center gap-2">
                    <i class="fa-solid fa-box"></i>
                    <span>Lihat Rincian Pesanan</span>
                </a>
                <a href="{{ route('catalog.index') }}" class="px-6 py-3 rounded-full bg-white text-[#2B1224] border border-[#F0CFD9] text-xs font-bold hover:bg-[#FFE9F0] transition-colors flex items-center justify-center">
                    <span>Lanjut Belanja</span>
                </a>
            </div>
        </div>

        <!-- MAIN PAYMENT DETAIL CONTAINER (WHILE UNPAID / EXPIRED) -->
        <div x-show="!isPaid" class="space-y-6">

            <!-- Top Header Card -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-[#F0CFD9] shadow-xl relative overflow-hidden">
                <div class="absolute top-0 left-0 right-0 h-1.5 bg-gradient-to-r from-[#C2185B] via-[#E7C873] to-[#8E2457]"></div>

                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-[#F0CFD9] pb-6">
                    <div>
                        <span class="eyebrow-label block mb-1">HAUTE PARFUMERIE</span>
                        <h1 class="font-serif-luxury text-2xl sm:text-3xl font-bold text-[#2B1224]">
                            Detail Pembayaran Pesanan
                        </h1>
                        <p class="text-xs text-[#5A3A47] mt-1">
                            Kode Pesanan: <span class="font-mono font-bold text-[#2B1224]">{{ $order->order_number }}</span>
                        </p>
                    </div>

                    <!-- Status Badge -->
                    <template x-if="isExpired">
                        <span class="px-4 py-2 rounded-full bg-rose-100 text-rose-900 border border-rose-300 text-xs font-bold flex items-center gap-2">
                            <i class="fa-solid fa-circle-xmark"></i> Kedaluwarsa / Dibatalkan
                        </span>
                    </template>
                    <template x-if="!isExpired">
                        <span class="px-4 py-2 rounded-full bg-amber-100 text-[#8A6200] border border-amber-300 text-xs font-bold flex items-center gap-2">
                            <i class="fa-solid fa-clock text-[#8A6200] animate-spin"></i> Menunggu Pembayaran
                        </span>
                    </template>
                </div>

                <!-- Countdown Timer Section -->
                <div x-show="!isExpired" class="mt-6 bg-[#FFE9F0]/80 rounded-2xl p-4 border border-[#F0CFD9] flex flex-col sm:flex-row justify-between items-center gap-3">
                    <div class="flex items-center gap-3 text-xs text-[#2B1224] font-medium">
                        <div class="w-9 h-9 rounded-full bg-[#2B1224] text-[#E7C873] flex items-center justify-center font-bold">
                            <i class="fa-solid fa-hourglass-half"></i>
                        </div>
                        <div>
                            <p class="font-bold text-[#2B1224]">Batas Waktu Pembayaran</p>
                            <p class="text-xs text-[#5A3A47]">Selesaikan sebelum batas waktu berakhir untuk menghindari pembatalan otomatis.</p>
                        </div>
                    </div>

                    <!-- Countdown Digital Clock -->
                    <div class="flex items-center gap-2 font-mono text-base font-bold text-[#2B1224] bg-white px-4 py-2 rounded-xl border border-[#F0CFD9] shadow-xs">
                        <span x-text="hours">00</span>:
                        <span x-text="minutes">00</span>:
                        <span x-text="seconds">00</span>
                    </div>
                </div>
            </div>

            <!-- EXPIRED STATE NOTICE -->
            <div x-show="isExpired" class="bg-rose-50 border border-rose-300 rounded-3xl p-6 text-center space-y-3">
                <i class="fa-solid fa-circle-exclamation text-rose-600 text-3xl"></i>
                <h3 class="font-serif-luxury font-bold text-lg text-rose-950">Pesanan Dibatalkan / Kedaluwarsa</h3>
                <p class="text-xs text-rose-800 max-w-md mx-auto">
                    Pesanan ini telah dibatalkan atau melewati batas waktu pembayaran. Stok produk telah dikembalikan ke katalog.
                </p>
                <div class="pt-2">
                    <a href="{{ route('catalog.index') }}" class="inline-block px-5 py-2.5 rounded-full bg-rose-700 text-white text-xs font-bold hover:bg-rose-800 transition-colors shadow-sm">
                        Belanja Kembali
                    </a>
                </div>
            </div>

            <!-- PAYMENT INSTRUCTIONS BASED ON CORE API CHARGE RESULT -->
            <div x-show="!isExpired" class="space-y-6">

                @if(!$order->hasPaymentData())
                    <!-- LEGACY ORDER FALLBACK: NO PAYMENT DATA YET -> CHOOSE METHOD & CHARGE -->
                    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-[#F0CFD9] shadow-lg space-y-6"
                         x-data="{ selectedMethod: '{{ old('payment_method', '') }}' }">
                        <div class="space-y-1 border-b border-[#F0CFD9] pb-4">
                            <span class="eyebrow-label">PILIH METODE PEMBAYARAN</span>
                            <h3 class="font-serif-luxury text-2xl font-bold text-[#2B1224]">Selesaikan Pembayaran Pesanan</h3>
                            <p class="text-xs text-[#5A3A47]">
                                Pesanan ini dibuat sebelum pembaruan sistem pembayaran langsung. Silakan pilih metode pembayaran di bawah lalu klik <strong>Bayar Sekarang</strong>.
                            </p>
                        </div>

                        <form action="{{ route('orders.charge', $order->id) }}" method="POST" class="space-y-6">
                            @csrf
                            @include('partials.payment-method-selector')

                            <button type="submit"
                                    :disabled="!selectedMethod"
                                    :class="!selectedMethod ? 'opacity-50 cursor-not-allowed pointer-events-none' : 'cursor-pointer'"
                                    class="w-full py-4 rounded-full btn-pink-gold text-white text-xs sm:text-sm font-bold uppercase tracking-wider shadow-xl transition-all">
                                <i class="fa-solid fa-lock text-[#E7C873] mr-1.5"></i>
                                <span>Bayar Sekarang</span>
                            </button>
                        </form>
                    </div>

                @elseif(in_array($order->payment_type, ['bank_transfer', 'echannel', 'permata']) || $order->va_number)
                    <!-- 1. VIRTUAL ACCOUNT (BCA, BNI, BRI, PERMATA) & MANDIRI ECHANNEL -->
                    @php
                        $isMandiri = ($order->payment_type === 'echannel' || strtolower((string) $order->payment_bank) === 'mandiri');
                        $mandiriParts = $order->mandiri_bill_parts;
                        $bankLabel = $isMandiri ? 'Mandiri Bill Payment' : 'Virtual Account ' . strtoupper($order->payment_bank ?? 'Bank');
                    @endphp

                    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-[#F0CFD9] shadow-lg space-y-6">
                        <div class="flex items-center justify-between border-b border-[#F0CFD9] pb-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl bg-amber-50 text-[#8A6200] border border-amber-300 flex items-center justify-center font-bold text-lg">
                                    <i class="fa-solid fa-building-columns"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-[#2B1224] text-base">{{ $bankLabel }}</h3>
                                    <p class="text-xs text-[#5A3A47]">Bayar melalui ATM, M-Banking, atau Internet Banking</p>
                                </div>
                            </div>
                            <span class="text-xs font-bold uppercase px-3 py-1 bg-amber-100 text-[#8A6200] border border-amber-300 rounded-full">
                                {{ strtoupper($order->payment_bank ?? ($isMandiri ? 'MANDIRI' : 'VA')) }}
                            </span>
                        </div>

                        @if($isMandiri)
                            <!-- Mandiri Company Code (Biller Code) & Payment Code (Bill Key) -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="bg-[#FFE9F0]/60 rounded-2xl p-5 border border-[#F0CFD9] space-y-2">
                                    <span class="text-xs text-[#5A3A47] font-medium block">Kode Perusahaan (Biller Code):</span>
                                    <div class="flex items-center justify-between gap-3">
                                        <span class="font-mono text-xl sm:text-2xl font-bold tracking-wider text-[#2B1224]">
                                            {{ $mandiriParts['biller_code'] ?? '-' }}
                                        </span>
                                        @if($mandiriParts['biller_code'])
                                            <button type="button"
                                                    @click="copyToClipboard('{{ $mandiriParts['biller_code'] }}', 'biller')"
                                                    class="px-3.5 py-2 rounded-xl bg-white border border-[#F0CFD9] text-[#2B1224] hover:bg-[#FFE9F0] text-xs font-bold transition-all shadow-2xs flex items-center gap-1.5 cursor-pointer">
                                                <i class="fa-regular fa-copy"></i>
                                                <span x-text="copiedField === 'biller' ? 'Tersalin!' : 'Salin'"></span>
                                            </button>
                                        @endif
                                    </div>
                                </div>

                                <div class="bg-[#FFE9F0]/60 rounded-2xl p-5 border border-[#F0CFD9] space-y-2">
                                    <span class="text-xs text-[#5A3A47] font-medium block">Kode Pembayaran (Bill Key):</span>
                                    <div class="flex items-center justify-between gap-3">
                                        <span class="font-mono text-xl sm:text-2xl font-bold tracking-wider text-[#2B1224]">
                                            {{ $mandiriParts['bill_key'] }}
                                        </span>
                                        <button type="button"
                                                @click="copyToClipboard('{{ $mandiriParts['bill_key'] }}', 'bill_key')"
                                                class="px-3.5 py-2 rounded-xl bg-white border border-[#F0CFD9] text-[#2B1224] hover:bg-[#FFE9F0] text-xs font-bold transition-all shadow-2xs flex items-center gap-1.5 cursor-pointer">
                                            <i class="fa-regular fa-copy"></i>
                                            <span x-text="copiedField === 'bill_key' ? 'Tersalin!' : 'Salin'"></span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @else
                            <!-- Standard VA Number Box -->
                            <div class="bg-[#FFE9F0]/60 rounded-2xl p-5 border border-[#F0CFD9] space-y-2">
                                <span class="text-xs text-[#5A3A47] font-medium block">Nomor Virtual Account:</span>
                                <div class="flex items-center justify-between gap-4">
                                    <span class="font-mono text-xl sm:text-2xl font-bold tracking-wider text-[#2B1224]">
                                        {{ $order->va_number }}
                                    </span>
                                    <button type="button" 
                                            @click="copyToClipboard('{{ str_replace(' ', '', $order->va_number) }}', 'va')"
                                            class="px-4 py-2 rounded-xl bg-white border border-[#F0CFD9] text-[#2B1224] hover:bg-[#FFE9F0] text-xs font-bold transition-all shadow-2xs flex items-center gap-1.5 cursor-pointer">
                                        <i class="fa-regular fa-copy"></i>
                                        <span x-text="copiedField === 'va' ? 'Tersalin!' : 'Salin'"></span>
                                    </button>
                                </div>
                            </div>
                        @endif

                        <!-- Amount Box -->
                        <div class="bg-amber-50/70 rounded-2xl p-5 border border-amber-300 space-y-2">
                            <span class="text-xs text-[#5A3A47] font-medium block">Total Pembayaran:</span>
                            <div class="flex items-center justify-between gap-4">
                                <span class="font-serif-luxury text-2xl sm:text-3xl font-bold text-[#8A6200]">
                                    {{ $order->formatted_grand_total }}
                                </span>
                                <button type="button" 
                                        @click="copyToClipboard('{{ (int)$order->grand_total }}', 'amount')"
                                        class="px-4 py-2 rounded-xl bg-white border border-amber-300 text-[#8A6200] hover:bg-amber-100 text-xs font-bold transition-all shadow-2xs flex items-center gap-1.5 cursor-pointer">
                                    <i class="fa-regular fa-copy"></i>
                                    <span x-text="copiedField === 'amount' ? 'Tersalin!' : 'Salin Nominal'"></span>
                                </button>
                            </div>
                        </div>

                        <!-- Step Accordions -->
                        <div x-data="{ activeStep: 'm-banking' }" class="space-y-3 pt-2">
                            <h4 class="font-bold text-xs uppercase tracking-wider text-[#2B1224]">Petunjuk Pembayaran:</h4>

                            <div class="border border-[#F0CFD9] rounded-2xl overflow-hidden">
                                <button type="button" @click="activeStep = activeStep === 'atm' ? null : 'atm'"
                                        class="w-full px-4 py-3 bg-[#FFE9F0]/40 hover:bg-[#FFE9F0] flex justify-between items-center text-xs font-bold text-[#2B1224] transition-colors">
                                    <span><i class="fa-solid fa-credit-card mr-2 text-[#B0455F]"></i> Via ATM</span>
                                    <i class="fa-solid" :class="activeStep === 'atm' ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                                </button>
                                <div x-show="activeStep === 'atm'" x-transition class="p-4 text-xs text-[#5A3A47] space-y-2 bg-white">
                                    @if($isMandiri)
                                        <ol class="list-decimal list-inside space-y-1.5 leading-relaxed">
                                            <li>Masukkan kartu ATM Mandiri dan PIN Anda.</li>
                                            <li>Pilih menu <strong>Bayar / Beli</strong> &gt; <strong>Lainnya</strong> &gt; <strong>Lainnya</strong> &gt; <strong>Multi Payment</strong>.</li>
                                            <li>Masukkan Kode Perusahaan: <strong class="font-mono text-[#8A6200] font-bold">{{ $mandiriParts['biller_code'] ?? '-' }}</strong> lalu tekan Benar.</li>
                                            <li>Masukkan Kode Pembayaran: <strong class="font-mono text-[#8A6200] font-bold">{{ $mandiriParts['bill_key'] }}</strong>.</li>
                                            <li>Periksa nominal <strong class="text-[#8A6200] font-bold">{{ $order->formatted_grand_total }}</strong> dan konfirmasi pembayaran.</li>
                                        </ol>
                                    @else
                                        <ol class="list-decimal list-inside space-y-1.5 leading-relaxed">
                                            <li>Masukkan kartu ATM dan PIN Anda di mesin ATM {{ strtoupper($order->payment_bank ?? 'terdekat') }}.</li>
                                            <li>Pilih menu <strong>Transaksi Lainnya</strong> &gt; <strong>Transfer / Pembayaran</strong> &gt; <strong>Virtual Account</strong>.</li>
                                            <li>Masukkan nomor Virtual Account: <strong class="font-mono text-[#8A6200] font-bold">{{ $order->va_number }}</strong>.</li>
                                            <li>Konfirmasi detail tagihan <strong class="text-[#8A6200] font-bold">{{ $order->formatted_grand_total }}</strong> dan ikuti petunjuk layar hingga selesai.</li>
                                        </ol>
                                    @endif
                                </div>
                            </div>
                            
                            <div class="border border-[#F0CFD9] rounded-2xl overflow-hidden">
                                <button type="button" @click="activeStep = activeStep === 'm-banking' ? null : 'm-banking'"
                                        class="w-full px-4 py-3 bg-[#FFE9F0]/40 hover:bg-[#FFE9F0] flex justify-between items-center text-xs font-bold text-[#2B1224] transition-colors">
                                    <span><i class="fa-solid fa-mobile-screen mr-2 text-[#B0455F]"></i> Via Mobile Banking (m-Banking)</span>
                                    <i class="fa-solid" :class="activeStep === 'm-banking' ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                                </button>
                                <div x-show="activeStep === 'm-banking'" x-transition class="p-4 text-xs text-[#5A3A47] space-y-2 bg-white">
                                    @if($isMandiri)
                                        <ol class="list-decimal list-inside space-y-1.5 leading-relaxed">
                                            <li>Buka aplikasi <strong>Livin' by Mandiri</strong> di ponsel Anda.</li>
                                            <li>Pilih menu <strong>Bayar</strong> &gt; cari penyedia jasa dengan kode <strong class="font-mono text-[#8A6200] font-bold">{{ $mandiriParts['biller_code'] ?? '-' }}</strong> (Midtrans).</li>
                                            <li>Masukkan Kode Pembayaran: <strong class="font-mono text-[#8A6200] font-bold">{{ $mandiriParts['bill_key'] }}</strong>.</li>
                                            <li>Periksa nominal <strong class="text-[#8A6200] font-bold">{{ $order->formatted_grand_total }}</strong> lalu masukkan PIN Anda.</li>
                                        </ol>
                                    @else
                                        <ol class="list-decimal list-inside space-y-1.5 leading-relaxed">
                                            <li>Buka aplikasi Mobile Banking bank Anda.</li>
                                            <li>Pilih menu <strong>Transfer</strong> &gt; <strong>Virtual Account / Bayar Tagihan</strong>.</li>
                                            <li>Masukkan nomor Virtual Account: <strong class="font-mono text-[#8A6200] font-bold">{{ $order->va_number }}</strong>.</li>
                                            <li>Periksa konfirmasi detail pesanan dan nominal <strong class="text-[#8A6200] font-bold">{{ $order->formatted_grand_total }}</strong>.</li>
                                            <li>Masukkan PIN M-Banking Anda untuk menyelesaikan transaksi.</li>
                                        </ol>
                                    @endif
                                </div>
                            </div>

                            <div class="border border-[#F0CFD9] rounded-2xl overflow-hidden">
                                <button type="button" @click="activeStep = activeStep === 'internet' ? null : 'internet'"
                                        class="w-full px-4 py-3 bg-[#FFE9F0]/40 hover:bg-[#FFE9F0] flex justify-between items-center text-xs font-bold text-[#2B1224] transition-colors">
                                    <span><i class="fa-solid fa-laptop mr-2 text-[#B0455F]"></i> Via Internet Banking</span>
                                    <i class="fa-solid" :class="activeStep === 'internet' ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                                </button>
                                <div x-show="activeStep === 'internet'" x-transition class="p-4 text-xs text-[#5A3A47] space-y-2 bg-white">
                                    @if($isMandiri)
                                        <ol class="list-decimal list-inside space-y-1.5 leading-relaxed">
                                            <li>Login ke situs Internet Banking Mandiri.</li>
                                            <li>Pilih menu <strong>Bayar</strong> &gt; <strong>Multi Payment</strong>.</li>
                                            <li>Pilih Kode Perusahaan <strong class="font-mono text-[#8A6200] font-bold">{{ $mandiriParts['biller_code'] ?? '-' }}</strong> dan masukkan Kode Pembayaran <strong class="font-mono text-[#8A6200] font-bold">{{ $mandiriParts['bill_key'] }}</strong>.</li>
                                            <li>Verifikasi nominal <strong class="text-[#8A6200] font-bold">{{ $order->formatted_grand_total }}</strong> dan otorisasi dengan token/OTP.</li>
                                        </ol>
                                    @else
                                        <ol class="list-decimal list-inside space-y-1.5 leading-relaxed">
                                            <li>Login ke situs Internet Banking bank Anda.</li>
                                            <li>Pilih menu <strong>Bayar Tagihan / Transfer Virtual Account</strong>.</li>
                                            <li>Masukkan nomor Virtual Account: <strong class="font-mono text-[#8A6200] font-bold">{{ $order->va_number }}</strong>.</li>
                                            <li>Verifikasi nominal tagihan <strong class="text-[#8A6200] font-bold">{{ $order->formatted_grand_total }}</strong> dan otorisasi transaksi dengan token/OTP Anda.</li>
                                        </ol>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                @elseif($order->payment_type === 'qris')
                    <!-- 2. QRIS METHOD -->
                    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-[#F0CFD9] shadow-lg space-y-6 text-center">
                        <div class="space-y-1">
                            <span class="eyebrow-label">SCAN &amp; PAY QRIS</span>
                            <h3 class="font-serif-luxury text-2xl font-bold text-[#2B1224]">Pembayaran QRIS Universal</h3>
                            <p class="text-xs text-[#5A3A47]">Scan kode QR menggunakan GoPay, OVO, DANA, ShopeePay, LinkAja, atau aplikasi M-Banking apa pun.</p>
                        </div>

                        <!-- QR Image Container -->
                        <div class="bg-[#FFE9F0]/60 p-6 rounded-3xl border border-[#F0CFD9] inline-block max-w-xs mx-auto shadow-md">
                            @if($order->payment_qr_url)
                                <img src="{{ $order->payment_qr_url }}" alt="QRIS Code" class="w-60 h-60 mx-auto rounded-xl shadow-xs bg-white p-2">
                            @else
                                <div class="w-60 h-60 mx-auto bg-white rounded-xl border border-dashed border-[#F0CFD9] flex flex-col items-center justify-center text-[#B0455F] p-4">
                                    <i class="fa-solid fa-qrcode text-5xl mb-2"></i>
                                    <span class="text-xs font-semibold text-[#2B1224]">QRIS Parfum IDF</span>
                                </div>
                            @endif
                        </div>

                        <div class="text-center space-y-1">
                            <span class="text-xs text-[#5A3A47]">Total Nominal Pembayaran:</span>
                            <p class="font-serif-luxury text-3xl font-bold text-[#8A6200]">{{ $order->formatted_grand_total }}</p>
                        </div>

                        @if($order->payment_qr_url)
                            <div>
                                <a href="{{ $order->payment_qr_url }}" download="QRIS-{{ $order->order_number }}.png" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-[#FFE9F0] text-[#2B1224] border border-[#F0CFD9] text-xs font-bold hover:bg-[#FFDCE6] transition-colors">
                                    <i class="fa-solid fa-download"></i> Unduh Kode QR
                                </a>
                            </div>
                        @endif

                        <div class="bg-[#FFE9F0]/40 p-4 rounded-2xl border border-[#F0CFD9] text-xs text-left max-w-lg mx-auto space-y-1.5">
                            <p class="font-bold text-[#2B1224]">Petunjuk Scan QRIS:</p>
                            <ol class="list-decimal list-inside space-y-1 text-[#5A3A47] leading-relaxed">
                                <li>Buka aplikasi pembayaran atau M-Banking yang mendukung QRIS.</li>
                                <li>Pilih menu <strong>Scan / Bayar QRIS</strong> lalu arahkan kamera ke gambar QR di atas (atau unggah hasil unduhan QR).</li>
                                <li>Pastikan nama merchant dan nominal <strong class="text-[#8A6200]">{{ $order->formatted_grand_total }}</strong> sudah sesuai.</li>
                                <li>Konfirmasi dan masukkan PIN untuk menyelesaikan pembayaran.</li>
                            </ol>
                        </div>
                    </div>

                @elseif($order->payment_type === 'gopay')
                    <!-- 3. GOPAY METHOD -->
                    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-[#F0CFD9] shadow-lg space-y-6 text-center">
                        <div class="w-14 h-14 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center mx-auto text-2xl shadow-xs">
                            <i class="fa-solid fa-wallet"></i>
                        </div>
                        <div class="space-y-1">
                            <h3 class="font-serif-luxury text-2xl font-bold text-[#2B1224]">Pembayaran GoPay</h3>
                            <p class="text-xs text-[#5A3A47]">Scan QR GoPay di bawah atau buka aplikasi GoPay langsung di ponsel Anda.</p>
                        </div>

                        @if($order->payment_qr_url)
                            <div class="bg-[#FFE9F0]/60 p-5 rounded-3xl border border-[#F0CFD9] inline-block mx-auto shadow-md">
                                <img src="{{ $order->payment_qr_url }}" alt="GoPay QR Code" class="w-56 h-56 mx-auto rounded-xl bg-white p-2">
                            </div>
                        @endif

                        <div class="bg-[#FFE9F0]/60 p-4 rounded-2xl max-w-sm mx-auto border border-[#F0CFD9] space-y-2 text-xs">
                            <div class="flex justify-between items-center">
                                <span class="text-[#5A3A47]">Nominal Total:</span>
                                <span class="font-serif-luxury text-lg font-bold text-[#8A6200]">{{ $order->formatted_grand_total }}</span>
                            </div>
                        </div>

                        @if($order->payment_deeplink_url)
                            <div>
                                <a href="{{ $order->payment_deeplink_url }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center gap-2 px-8 py-3.5 rounded-full bg-emerald-700 text-white font-bold text-xs shadow-lg hover:bg-emerald-800 transition-all hover:scale-105">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Buka Aplikasi GoPay
                                </a>
                            </div>
                        @endif
                    </div>

                @elseif($order->payment_type === 'shopeepay')
                    <!-- 4. SHOPEEPAY METHOD -->
                    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-[#F0CFD9] shadow-lg space-y-6 text-center">
                        <div class="w-14 h-14 rounded-full bg-orange-100 text-orange-700 flex items-center justify-center mx-auto text-2xl shadow-xs">
                            <i class="fa-solid fa-mobile-screen-button"></i>
                        </div>
                        <div class="space-y-1">
                            <h3 class="font-serif-luxury text-2xl font-bold text-[#2B1224]">Pembayaran ShopeePay</h3>
                            <p class="text-xs text-[#5A3A47]">Selesaikan pembayaran secara cepat langsung melalui aplikasi Shopee / ShopeePay.</p>
                        </div>

                        @if($order->payment_qr_url)
                            <div class="bg-[#FFE9F0]/60 p-5 rounded-3xl border border-[#F0CFD9] inline-block mx-auto shadow-md">
                                <img src="{{ $order->payment_qr_url }}" alt="ShopeePay QR Code" class="w-52 h-52 mx-auto rounded-xl bg-white p-2">
                            </div>
                        @endif

                        <div class="bg-[#FFE9F0]/60 p-4 rounded-2xl max-w-sm mx-auto border border-[#F0CFD9] space-y-2 text-xs">
                            <div class="flex justify-between items-center">
                                <span class="text-[#5A3A47]">Nominal Total:</span>
                                <span class="font-serif-luxury text-lg font-bold text-[#8A6200]">{{ $order->formatted_grand_total }}</span>
                            </div>
                        </div>

                        @if($order->payment_deeplink_url)
                            <div>
                                <a href="{{ $order->payment_deeplink_url }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center gap-2 px-8 py-3.5 rounded-full btn-pink-gold text-white font-bold text-xs shadow-lg hover:scale-105 transition-all">
                                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Buka ShopeePay
                                </a>
                            </div>
                        @endif

                        <div class="bg-[#FFE9F0]/40 p-4 rounded-2xl border border-[#F0CFD9] text-xs text-left max-w-lg mx-auto space-y-1.5">
                            <p class="font-bold text-[#2B1224]">Petunjuk Pembayaran ShopeePay:</p>
                            <ol class="list-decimal list-inside space-y-1 text-[#5A3A47] leading-relaxed">
                                <li>Klik tombol <strong>Buka ShopeePay</strong> di atas pada perangkat yang terpasang aplikasi Shopee.</li>
                                <li>Periksa rincian tagihan sebesar <strong class="text-[#8A6200]">{{ $order->formatted_grand_total }}</strong>.</li>
                                <li>Masukkan PIN ShopeePay Anda untuk menyelesaikan transaksi.</li>
                                <li>Kembali ke halaman ini — status pesanan akan otomatis terverifikasi.</li>
                            </ol>
                        </div>
                    </div>

                @elseif($order->payment_type === 'cstore' || $order->payment_code)
                    <!-- 5. GERAI RETAIL (ALFAMART / INDOMARET) -->
                    @php
                        $storeLabel = ucfirst(strtolower($order->payment_bank ?: 'Gerai Retail'));
                    @endphp
                    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-[#F0CFD9] shadow-lg space-y-6">
                        <div class="flex items-center gap-3 border-b border-[#F0CFD9] pb-4">
                            <div class="w-10 h-10 rounded-xl bg-rose-50 text-[#B0455F] border border-rose-200 flex items-center justify-center font-bold text-lg">
                                <i class="fa-solid fa-store"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-[#2B1224] text-base">Pembayaran Gerai {{ $storeLabel }}</h3>
                                <p class="text-xs text-[#5A3A47]">Tunjukkan kode pembayaran berikut ke kasir {{ $storeLabel }} terdekat</p>
                            </div>
                        </div>

                        <div class="bg-[#FFE9F0]/60 rounded-2xl p-5 border border-[#F0CFD9] space-y-2">
                            <span class="text-xs text-[#5A3A47] font-medium block">Kode Pembayaran Kasir:</span>
                            <div class="flex items-center justify-between gap-4">
                                <span class="font-mono text-2xl font-bold tracking-widest text-[#2B1224]">
                                    {{ $order->payment_code }}
                                </span>
                                <button type="button" 
                                        @click="copyToClipboard('{{ $order->payment_code }}', 'code')"
                                        class="px-4 py-2 rounded-xl bg-white border border-[#F0CFD9] text-[#2B1224] hover:bg-[#FFE9F0] text-xs font-bold transition-all shadow-2xs flex items-center gap-1.5 cursor-pointer">
                                    <i class="fa-regular fa-copy"></i>
                                    <span x-text="copiedField === 'code' ? 'Tersalin!' : 'Salin'"></span>
                                </button>
                            </div>
                        </div>

                        <div class="bg-amber-50/70 rounded-2xl p-4 border border-amber-300 flex items-center justify-between">
                            <span class="text-xs text-[#5A3A47] font-medium">Total Pembayaran:</span>
                            <span class="font-serif-luxury text-2xl font-bold text-[#8A6200]">{{ $order->formatted_grand_total }}</span>
                        </div>

                        <div class="bg-white p-4 rounded-2xl border border-[#F0CFD9] text-xs space-y-2">
                            <p class="font-bold text-[#2B1224]">Petunjuk Pembayaran di Kasir:</p>
                            <ol class="list-decimal list-inside space-y-1 text-[#5A3A47] leading-relaxed">
                                <li>Kunjungi gerai <strong>{{ $storeLabel }}</strong> terdekat sebelum batas waktu berakhir.</li>
                                <li>Sampaikan kepada kasir bahwa Anda ingin melakukan pembayaran merchant <strong>Midtrans / Parfum IDF</strong>.</li>
                                <li>Tunjukkan Kode Pembayaran: <strong class="font-mono text-[#8A6200] font-bold">{{ $order->payment_code }}</strong>.</li>
                                <li>Bayar tagihan sebesar <strong class="text-[#8A6200] font-bold">{{ $order->formatted_grand_total }}</strong> dan simpan struk pembayaran Anda.</li>
                            </ol>
                        </div>
                    </div>
                @endif

                <!-- ORDER ITEMS SUMMARY CARD -->
                <div class="bg-white rounded-3xl p-6 border border-[#F0CFD9] shadow-md space-y-4">
                    <h4 class="font-serif-luxury font-bold text-sm text-[#2B1224] border-b border-[#F0CFD9] pb-3 flex justify-between items-center">
                        <span>Ringkasan Rincian Pesanan</span>
                        <span class="text-xs font-normal text-[#5A3A47]">{{ $order->items->count() }} Produk</span>
                    </h4>

                    <div class="divide-y divide-[#F0CFD9]">
                        @foreach($order->items as $item)
                            <div class="py-3 flex items-center justify-between gap-4 text-xs">
                                <div>
                                    <p class="font-bold text-[#2B1224]">{{ $item->product_name }}</p>
                                    <p class="text-[#5A3A47] text-[11px]">{{ $item->quantity }}x @ Rp {{ number_format($item->price, 0, ',', '.') }}</p>
                                </div>
                                <span class="font-bold text-[#8A6200]">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t border-[#F0CFD9] pt-3 space-y-1.5 text-xs">
                        <div class="flex justify-between text-[#5A3A47]">
                            <span>Subtotal Produk:</span>
                            <span class="font-semibold text-[#2B1224]">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-[#5A3A47]">
                            <span>Ongkos Kirim ({{ $order->shipping_courier }}):</span>
                            <span class="font-semibold text-[#2B1224]">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-sm font-bold text-[#2B1224] pt-2 border-t border-[#F0CFD9]">
                            <span>Grand Total:</span>
                            <span class="text-[#8A6200] font-serif-luxury text-base">{{ $order->formatted_grand_total }}</span>
                        </div>
                    </div>
                </div>

                <!-- Action Navigation & Cancel Order -->
                <div class="flex flex-col sm:flex-row justify-between items-center gap-3 pt-2">
                    <a href="{{ route('orders.show', $order->id) }}" class="text-xs font-semibold text-[#5A3A47] hover:text-[#B0455F] transition-colors">
                        <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Rincian Pesanan
                    </a>

                    <form action="{{ route('orders.cancel', $order->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini? Stok produk akan dikembalikan.')">
                        @csrf
                        <button type="submit" class="px-5 py-2.5 rounded-full bg-white border border-rose-300 text-rose-700 hover:bg-rose-50 text-xs font-bold transition-all shadow-2xs cursor-pointer">
                            <i class="fa-solid fa-xmark mr-1.5"></i> Batalkan Pesanan
                        </button>
                    </form>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection
