@extends('layouts.app')

@section('content')
@php
    $heroConfig = config('store.hero', []);
    $slides = $heroConfig['slides'] ?? [];
    $claims = config('store.claims', []);
    $videoRelPath = $heroConfig['video'] ?? 'videos/hero.mp4';
    $posterRelPath = $heroConfig['poster'] ?? 'images/beranda/hero-poster.jpg';

    $hasHeroVideo = $videoRelPath && file_exists(public_path($videoRelPath));
    $hasHeroPoster = $posterRelPath && file_exists(public_path($posterRelPath));
    $youtubeEmbedUrl = config('store.youtube_embed_url');
    $autoplayInterval = (int) ($heroConfig['autoplay_interval'] ?? 7000);
@endphp

<!-- Premium Hero Banner Slider (Video Desktop + Poster Mobile + Pink Gold & Plum Overlay) -->
<section
    aria-label="Banner Utama Parfum IDF"
    class="relative overflow-hidden text-[#FFF8F4]"
    style="background: linear-gradient(125deg, #1A0815 0%, #2B1224 45%, #4A1D3A 82%, #6E254E 100%);"
    x-data="{
        activeSlide: 0,
        totalSlides: {{ count($slides) }},
        autoplayIntervalMs: {{ $autoplayInterval }},
        autoTimer: null,
        isPaused: false,
        isDesktop: window.innerWidth >= 768,
        reducedMotion: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
        videoPlaying: true,
        youtubeModalOpen: false,
        touchStartX: 0,
        touchStartY: 0,

        init() {
            this.updateViewport();
            window.addEventListener('resize', () => this.updateViewport(), { passive: true });

            if (!this.reducedMotion && this.totalSlides > 1) {
                this.startAutoplay();
            }

            if (this.reducedMotion) {
                this.videoPlaying = false;
            }
        },

        updateViewport() {
            this.isDesktop = window.innerWidth >= 768;
        },

        startAutoplay() {
            if (this.reducedMotion || this.totalSlides <= 1) return;
            this.stopAutoplay();
            this.autoTimer = setInterval(() => {
                if (!this.isPaused && !this.youtubeModalOpen) {
                    this.nextSlide();
                }
            }, this.autoplayIntervalMs);
        },

        stopAutoplay() {
            if (this.autoTimer) {
                clearInterval(this.autoTimer);
                this.autoTimer = null;
            }
        },

        pauseAuto() {
            this.isPaused = true;
        },

        resumeAuto() {
            if (!this.youtubeModalOpen) {
                this.isPaused = false;
            }
        },

        goToSlide(index) {
            this.activeSlide = (index + this.totalSlides) % this.totalSlides;
        },

        nextSlide() {
            this.goToSlide(this.activeSlide + 1);
        },

        prevSlide() {
            this.goToSlide(this.activeSlide - 1);
        },

        toggleVideo() {
            const video = this.$refs.heroVideo;
            if (!video) return;
            if (video.paused) {
                video.play().catch(() => {});
                this.videoPlaying = true;
            } else {
                video.pause();
                this.videoPlaying = false;
            }
        },

        openYoutubeModal() {
            this.youtubeModalOpen = true;
            this.isPaused = true;
            const video = this.$refs.heroVideo;
            if (video && !video.paused) {
                video.pause();
                this.videoPlaying = false;
            }
        },

        closeYoutubeModal() {
            this.youtubeModalOpen = false;
            this.isPaused = false;
        },

        onTouchStart(e) {
            if (!e.changedTouches || !e.changedTouches.length) return;
            this.touchStartX = e.changedTouches[0].clientX;
            this.touchStartY = e.changedTouches[0].clientY;
            this.pauseAuto();
        },

        onTouchEnd(e) {
            if (!e.changedTouches || !e.changedTouches.length) return;
            const dx = e.changedTouches[0].clientX - this.touchStartX;
            const dy = e.changedTouches[0].clientY - this.touchStartY;
            if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy)) {
                if (dx < 0) {
                    this.nextSlide();
                } else {
                    this.prevSlide();
                }
            }
            this.resumeAuto();
        }
    }"
    @mouseenter="pauseAuto()"
    @mouseleave="resumeAuto()"
    @touchstart.passive="onTouchStart($event)"
    @touchend.passive="onTouchEnd($event)"
    @keydown.escape.window="if (youtubeModalOpen) closeYoutubeModal()"
>
    <!-- Fixed Height Container to Prevent Layout Shifts -->
    <div class="relative min-h-[540px] sm:min-h-[600px] md:min-h-[650px] lg:min-h-[680px] flex items-center">

        <!-- SLIDES BACKGROUND MEDIA LAYER -->
        @foreach($slides as $index => $slide)
            @php
                $bgImagePath = $slide['background_image'] ?? null;
                $hasBgImage = $bgImagePath && file_exists(public_path($bgImagePath));
                $isVideoSlide = ($slide['type'] ?? 'image') === 'video';
            @endphp

            <div
                x-show="activeSlide === {{ $index }}"
                x-transition:enter="transition ease-out duration-500"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition ease-in duration-300"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="absolute inset-0 pointer-events-none"
                aria-hidden="true"
            >
                @if($isVideoSlide)
                    <!-- Desktop Video (only rendered >= 768px and when prefers-reduced-motion is not reduced) -->
                    @if($hasHeroVideo)
                        <template x-if="isDesktop && !reducedMotion">
                            <video
                                x-ref="heroVideo"
                                class="w-full h-full object-cover"
                                autoplay
                                muted
                                loop
                                playsinline
                                preload="metadata"
                                @if($hasHeroPoster) poster="{{ asset($posterRelPath) }}" @endif
                            >
                                <source src="{{ asset($videoRelPath) }}" type="video/mp4">
                            </video>
                        </template>
                    @endif

                    <!-- Mobile (<768px) or Reduced Motion or Video Fallback Poster -->
                    @if($hasHeroPoster)
                        <img
                            src="{{ asset($posterRelPath) }}"
                            alt=""
                            class="w-full h-full object-cover"
                            :class="(isDesktop && !reducedMotion && {{ $hasHeroVideo ? 'true' : 'false' }}) ? 'hidden' : 'block'"
                            loading="eager"
                        >
                    @endif
                @elseif($hasBgImage)
                    <img
                        src="{{ asset($bgImagePath) }}"
                        alt=""
                        class="w-full h-full object-cover"
                        loading="lazy"
                    >
                @endif

                <!-- Luxury Rose Gold & Deep Plum Gradient Overlay (High text contrast on left, clearer media on right) -->
                <div class="absolute inset-0"
                     style="background: linear-gradient(105deg, rgba(22, 6, 18, 0.88) 0%, rgba(43, 18, 36, 0.65) 50%, rgba(74, 29, 58, 0.35) 100%);"></div>

                <!-- Subtle Rose Gold Ambient Glow -->
                <div class="absolute -top-24 -right-24 w-96 h-96 rounded-full opacity-25 blur-3xl"
                     style="background: radial-gradient(circle, #E7C873 0%, #C2185B 55%, transparent 75%);"></div>
                <div class="absolute -bottom-24 left-1/3 w-80 h-80 rounded-full opacity-20 blur-3xl"
                     style="background: radial-gradient(circle, #D4748B 0%, transparent 70%);"></div>
            </div>
        @endforeach

        <!-- FOREGROUND CONTENT CONTAINER -->
        <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 md:px-16 lg:px-20 pt-9 pb-16 sm:pt-12 sm:pb-20 md:py-16 md:pb-20">
            @foreach($slides as $index => $slide)
                @php
                    $productImagePath = $slide['image'] ?? null;
                    $hasProductImage = $productImagePath && file_exists(public_path($productImagePath));
                    $showYoutubeBtn = !empty($slide['show_youtube']) && !empty($youtubeEmbedUrl);
                    $primaryCtaLabel = $slide['primary_cta']['label'] ?? 'Jelajahi Katalog';
                    $primaryCtaUrl = url($slide['primary_cta']['url'] ?? '/katalog');
                @endphp

                <div
                    x-show="activeSlide === {{ $index }}"
                    x-transition:enter="transition ease-out duration-500"
                    x-transition:enter-start="opacity-0 translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="grid grid-cols-1 {{ $hasProductImage ? 'lg:grid-cols-12' : '' }} gap-7 sm:gap-10 lg:gap-12 items-center"
                >
                    <!-- Left Content (Expands cleanly if no right-side PNG image exists) -->
                    <div class="{{ $hasProductImage ? 'lg:col-span-7' : 'lg:col-span-12 max-w-3xl' }} space-y-4 sm:space-y-6 text-center md:text-left">

                        <!-- Eyebrow -->
                        <div class="inline-flex items-center gap-2 px-3 sm:px-4 py-1.5 rounded-full bg-[#2B1224]/80 border border-[#E7C873]/45 shadow-sm max-w-full">
                            <span class="w-1.5 h-1.5 sm:w-2 sm:h-2 rounded-full bg-[#E7C873] flex-shrink-0"></span>
                            <span class="text-[10px] sm:text-xs font-bold tracking-[0.14em] sm:tracking-[0.22em] uppercase text-[#E7C873] truncate">
                                {{ $slide['eyebrow'] ?? 'PARFUM IDF - HAUTE PARFUMERIE' }}
                            </span>
                        </div>

                        <!-- Headline (H1 on Slide 1, H2 on Slides 2-3 for SEO accessibility) -->
                        @if($index === 0)
                            <h1 class="font-serif-luxury text-3xl sm:text-5xl lg:text-6xl font-bold text-[#FFF8F4] leading-[1.15] sm:leading-[1.12] tracking-tight">
                                {{ $slide['headline'] ?? 'Pesona Aroma Kemewahan Abadi' }}
                            </h1>
                        @else
                            <h2 class="font-serif-luxury text-3xl sm:text-5xl lg:text-6xl font-bold text-[#FFF8F4] leading-[1.15] sm:leading-[1.12] tracking-tight">
                                {{ $slide['headline'] }}
                            </h2>
                        @endif

                        <!-- One-Sentence Subtitle -->
                        <p class="text-[#FFF1E6] text-sm sm:text-lg leading-relaxed max-w-2xl mx-auto md:mx-0 font-normal">
                            {{ $slide['subtitle'] ?? '' }}
                        </p>

                        <!-- Action Buttons (Full width on mobile) -->
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-center md:justify-start gap-3 sm:gap-3.5 pt-1 sm:pt-2">
                            <a href="{{ $primaryCtaUrl }}"
                               class="w-full sm:w-auto px-6 sm:px-8 py-3 sm:py-3.5 rounded-full btn-pink-gold font-bold text-sm tracking-wide shadow-xl flex items-center justify-center gap-2.5">
                                <span>{{ $primaryCtaLabel }}</span>
                                <i class="fa-solid fa-arrow-right text-xs"></i>
                            </a>

                            @if($showYoutubeBtn)
                                <button
                                    type="button"
                                    @click="openYoutubeModal()"
                                    aria-label="{{ $slide['youtube_label'] ?? 'Tonton Review' }} di YouTube"
                                    class="w-full sm:w-auto px-6 sm:px-7 py-3 sm:py-3.5 rounded-full bg-[#2B1224]/75 hover:bg-[#4A1D3A] text-[#FFF8F4] border border-[#E7C873]/60 hover:border-[#E7C873] font-semibold text-sm tracking-wide transition-all flex items-center justify-center gap-2.5 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E7C873]"
                                >
                                    <span class="w-6 h-6 rounded-full bg-[#E7C873] text-[#2B1224] flex items-center justify-center text-[10px]">
                                        <i class="fa-solid fa-play ml-0.5"></i>
                                    </span>
                                    <span>{{ $slide['youtube_label'] ?? 'Tonton Review' }}</span>
                                </button>
                            @endif
                        </div>

                        <!-- Three Neutral Advantage Badges (Outline Icons in Circles) -->
                        @if(!empty($claims))
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 pt-5 sm:pt-7 mt-1 sm:mt-2 border-t border-[#E7C873]/25 text-left">
                                @foreach($claims as $claim)
                                    <div class="flex items-center gap-3 bg-[#2B1224]/35 sm:bg-transparent px-3 py-2 sm:p-0 rounded-2xl sm:rounded-none border border-[#E7C873]/15 sm:border-0">
                                        <div class="w-9 h-9 sm:w-11 sm:h-11 rounded-full border border-[#E7C873]/55 bg-[#2B1224]/70 text-[#E7C873] flex items-center justify-center flex-shrink-0">
                                            @switch($claim['icon'] ?? 'sparkles')
                                                @case('sun')
                                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <circle cx="12" cy="12" r="4"></circle>
                                                        <path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"></path>
                                                    </svg>
                                                    @break
                                                @case('shield')
                                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                                        <polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline>
                                                        <line x1="12" y1="22.08" x2="12" y2="12"></line>
                                                    </svg>
                                                    @break
                                                @default
                                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                        <path d="M12 3l1.9 5.8a2 2 0 0 0 1.3 1.3L21 12l-5.8 1.9a2 2 0 0 0-1.3 1.3L12 21l-1.9-5.8a2 2 0 0 0-1.3-1.3L3 12l5.8-1.9a2 2 0 0 0 1.3-1.3L12 3z"></path>
                                                    </svg>
                                            @endswitch
                                        </div>
                                        <div class="min-w-0">
                                            <p class="text-xs sm:text-sm font-bold text-[#FFF8F4] leading-snug">{{ $claim['title'] ?? '' }}</p>
                                            <p class="text-xs text-[#F0CFD9] leading-snug">{{ $claim['description'] ?? '' }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Right Optional Floating Product PNG -->
                    @if($hasProductImage)
                        <div class="lg:col-span-5 flex justify-center items-center pt-2 lg:pt-0">
                            <div class="relative flex justify-center items-center">
                                <div class="w-52 h-52 sm:w-72 sm:h-72 lg:w-80 lg:h-80 rounded-full opacity-35 blur-3xl absolute pointer-events-none"
                                     style="background: radial-gradient(circle, #E7C873 0%, #C2185B 65%, transparent 100%);"></div>
                                <img
                                    src="{{ asset($productImagePath) }}"
                                    alt="{{ $slide['headline'] ?? 'Parfum IDF' }}"
                                    loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                                    class="relative z-10 max-h-56 sm:max-h-72 lg:max-h-96 w-auto object-contain hero-float drop-shadow-[0_24px_38px_rgba(0,0,0,0.55)]"
                                >
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- DESKTOP VIDEO PAUSE / PLAY BUTTON (Visible when Slide 1 Video is active on Desktop) -->
        @if($hasHeroVideo)
            <div x-show="activeSlide === 0 && isDesktop && !reducedMotion" class="absolute bottom-6 right-4 sm:right-8 z-20">
                <button
                    type="button"
                    @click="toggleVideo()"
                    :aria-label="videoPlaying ? 'Jeda video latar hero' : 'Putar video latar hero'"
                    :aria-pressed="!videoPlaying"
                    class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full bg-[#2B1224]/80 hover:bg-[#4A1D3A] text-[#FFF8F4] border border-[#E7C873]/50 text-xs font-semibold backdrop-blur-sm transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E7C873]"
                >
                    <i class="fa-solid" :class="videoPlaying ? 'fa-pause text-[#E7C873]' : 'fa-play text-[#E7C873]'"></i>
                    <span x-text="videoPlaying ? 'Jeda Video' : 'Putar Video'"></span>
                </button>
            </div>
        @endif

        <!-- SLIDER LEFT / RIGHT ARROWS (Desktop) -->
        @if(count($slides) > 1)
            <button
                type="button"
                @click="prevSlide()"
                aria-label="Slide sebelumnya"
                class="hidden md:flex absolute left-4 lg:left-6 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-[#2B1224]/75 hover:bg-[#C2185B] text-[#FFF8F4] border border-[#E7C873]/50 items-center justify-center transition-all shadow-lg cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E7C873]"
            >
                <i class="fa-solid fa-chevron-left text-sm"></i>
            </button>

            <button
                type="button"
                @click="nextSlide()"
                aria-label="Slide berikutnya"
                class="hidden md:flex absolute right-4 lg:right-6 top-1/2 -translate-y-1/2 z-20 w-11 h-11 rounded-full bg-[#2B1224]/75 hover:bg-[#C2185B] text-[#FFF8F4] border border-[#E7C873]/50 items-center justify-center transition-all shadow-lg cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E7C873]"
            >
                <i class="fa-solid fa-chevron-right text-sm"></i>
            </button>

            <!-- SLIDER INDICATOR DOTS -->
            <div class="absolute bottom-4 sm:bottom-6 left-1/2 -translate-x-1/2 z-20 flex items-center gap-2.5" role="tablist" aria-label="Navigasi slide banner">
                @foreach($slides as $index => $slide)
                    <button
                        type="button"
                        role="tab"
                        @click="goToSlide({{ $index }})"
                        aria-label="Pilih slide {{ $index + 1 }}: {{ $slide['headline'] ?? 'Banner' }}"
                        :aria-selected="activeSlide === {{ $index }} ? 'true' : 'false'"
                        class="h-2.5 rounded-full transition-all duration-300 cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E7C873]"
                        :class="activeSlide === {{ $index }} ? 'w-8 bg-[#E7C873]' : 'w-2.5 bg-white/45 hover:bg-white/80'"
                    ></button>
                @endforeach
            </div>
        @endif
    </div>

    <!-- YOUTUBE REVIEW MODAL (youtube-nocookie.com lazy-loaded only when opened) -->
    @if($youtubeEmbedUrl)
        <div
            x-show="youtubeModalOpen"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click.self="closeYoutubeModal()"
            role="dialog"
            aria-modal="true"
            aria-label="Video Review Parfum IDF"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm p-4"
            style="display: none;"
        >
            <div class="relative w-full max-w-4xl bg-[#2B1224] rounded-3xl border border-[#E7C873]/60 shadow-2xl overflow-hidden">
                <div class="flex items-center justify-between px-5 py-3.5 border-b border-[#E7C873]/25">
                    <span class="font-serif-luxury text-sm sm:text-base font-bold text-[#E7C873] flex items-center gap-2">
                        <i class="fa-brands fa-youtube text-[#D4748B]"></i>
                        <span>Review Parfum IDF</span>
                    </span>
                    <button
                        type="button"
                        @click="closeYoutubeModal()"
                        aria-label="Tutup modal video"
                        class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#C2185B] text-[#FFF8F4] flex items-center justify-center transition-colors cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E7C873]"
                    >
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <div class="relative w-full aspect-video bg-black">
                    <template x-if="youtubeModalOpen">
                        <iframe
                            src="{{ $youtubeEmbedUrl }}"
                            title="Video Review Parfum IDF"
                            class="w-full h-full"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen
                        ></iframe>
                    </template>
                </div>
            </div>
        </div>
    @endif
</section>

<!-- Category Banner Section (Dynamic 2 Categories: Parfum IDF & Body Mist) -->
<section class="py-10 sm:py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-12">
        <span class="eyebrow-label mb-1">Koleksi Utama</span>
        <h2 class="font-serif-luxury text-2xl sm:text-4xl font-bold text-[#2B1224]">Kategori Wewangian Utama</h2>
        <div class="luxury-divider"></div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8 max-w-5xl mx-auto">
        @foreach($categories as $category)
            <a href="{{ route('catalog.index', ['category' => $category->slug]) }}" 
               class="card-luxury overflow-hidden group flex flex-col justify-between">
                <div class="relative h-64 sm:h-72 overflow-hidden bg-gray-100">
                    <img src="{{ $category->image_url }}" 
                         alt="{{ $category->name }}" 
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    <!-- High-contrast Dark Gradient Overlay (Contrast > 10:1) -->
                    <div class="absolute inset-0 bg-gradient-to-t from-[#2B1224]/95 via-[#2B1224]/60 to-transparent"></div>
                    
                    <div class="absolute bottom-6 left-6 right-6 space-y-1.5">
                        <span class="text-xs font-bold text-[#E7C873] uppercase tracking-widest block">{{ $category->products_count }} Produk Tersedia</span>
                        <h3 class="font-serif-luxury font-bold text-2xl sm:text-3xl text-white group-hover:text-[#E7C873] transition-colors">{{ $category->name }}</h3>
                        <p class="text-xs sm:text-sm text-[#FFF1E6] line-clamp-2 leading-relaxed pt-1 font-medium">{{ $category->description }}</p>
                    </div>
                </div>
                <div class="p-4 bg-white flex justify-between items-center text-xs sm:text-sm font-bold text-[#2B1224] border-t border-[#F0CFD9]">
                    <span>Lihat Koleksi {{ $category->name }}</span>
                    <i class="fa-solid fa-arrow-right text-[#B0455F] group-hover:translate-x-1.5 transition-transform"></i>
                </div>
            </a>
        @endforeach
    </div>
</section>

<!-- Featured Products Section (Dynamic 4 Featured Products) -->
<section class="py-10 sm:py-16 border-y border-[#F0CFD9]" style="background: linear-gradient(180deg, rgba(255, 228, 238, 0.75) 0%, rgba(254, 214, 228, 0.5) 100%);">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-8 sm:mb-12">
            <div>
                <span class="eyebrow-label mb-1">Pilihan Kurator</span>
                <h2 class="font-serif-luxury text-2xl sm:text-4xl font-bold text-[#2B1224]">Wewangian Unggulan</h2>
                <div class="luxury-divider luxury-divider-left"></div>
            </div>
            <a href="{{ route('catalog.index') }}" class="mt-4 md:mt-0 text-xs sm:text-sm font-bold text-[#B0455F] hover:text-[#8E2457] flex items-center gap-1.5 transition-colors">
                <span>Lihat Semua Produk</span>
                <i class="fa-solid fa-chevron-right text-xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6">
            @foreach($featuredProducts as $product)
                <div class="card-luxury overflow-hidden flex flex-col justify-between group">
                    <div class="relative overflow-hidden bg-gray-100">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-56 object-cover group-hover:scale-105 transition-transform duration-500">
                        <span class="absolute top-3 left-3 bg-[#B0455F] text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider shadow-xs">
                            Unggulan
                        </span>
                        <span class="absolute top-3 right-3 bg-white text-[#2B1224] text-xs font-bold px-2.5 py-0.5 rounded-full border border-[#F0CFD9] shadow-2xs">
                            {{ $product->size }}
                        </span>
                    </div>

                    <div class="p-5 space-y-3 flex-grow flex flex-col justify-between">
                        <div>
                            <span class="text-[11px] font-bold text-[#B0455F] uppercase tracking-widest block">{{ $product->category->name }}</span>
                            <h3 class="font-serif-luxury font-bold text-lg text-[#2B1224] mt-1 group-hover:text-[#B0455F] transition-colors">
                                <a href="{{ route('catalog.show', $product->slug) }}">{{ $product->name }}</a>
                            </h3>
                            <p class="text-xs sm:text-sm text-[#5A3A47] line-clamp-2 mt-1.5 leading-relaxed font-medium">{{ $product->description }}</p>
                        </div>

                        <!-- Notes Pyramid Preview -->
                        <div class="pt-2 border-t border-[#F0CFD9] text-xs space-y-1">
                            <p class="text-[#5A3A47] truncate"><strong class="text-[#2B1224]">Top:</strong> {{ $product->top_notes ?? '-' }}</p>
                            <p class="text-[#5A3A47] truncate"><strong class="text-[#2B1224]">Base:</strong> {{ $product->base_notes ?? '-' }}</p>
                        </div>

                        <div class="pt-3 flex items-center justify-between border-t border-[#F0CFD9] gap-2">
                            <span class="font-serif-luxury font-bold text-lg text-[#8A6200]">{{ $product->formatted_price }}</span>
                            <div class="flex items-center gap-1.5">
                                @auth
                                    <form action="{{ route('cart.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="w-9 h-9 rounded-full bg-[#FFE9F0] hover:bg-[#C2185B] text-[#B0455F] hover:text-white text-xs transition-colors flex items-center justify-center border border-[#F0CFD9]" title="Tambah ke Keranjang">
                                            <i class="fa-solid fa-cart-plus"></i>
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}" class="w-9 h-9 rounded-full bg-[#FFE9F0] hover:bg-[#C2185B] text-[#B0455F] hover:text-white text-xs transition-colors flex items-center justify-center border border-[#F0CFD9]" title="Tambah ke Keranjang">
                                        <i class="fa-solid fa-cart-plus"></i>
                                    </a>
                                @endauth
                                <a href="{{ route('catalog.show', $product->slug) }}" class="px-4 py-2 rounded-full btn-pink-gold text-xs font-bold">
                                    Detail
                                </a>
                            </div>
                        </div>

                        @if($product->shopee_url)
                            <a href="{{ $product->shopee_url }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="w-full py-2 px-3 rounded-full bg-[#FFF8F4] hover:bg-[#FFE9F0] text-[#8E2457] border border-[#D4748B] hover:border-[#8E2457] text-xs font-bold flex items-center justify-center gap-1.5 transition-colors">
                                <i class="fa-solid fa-bag-shopping text-[#B0455F]"></i>
                                <span>Beli di Shopee</span>
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CERITA AROMA IDF (Vertical 9:16 Video Story Carousel) -->
@if(isset($aromaStories) && $aromaStories->isNotEmpty())
    @php
        $aromaStoriesPayload = $aromaStories->map(function ($story) {
            return [
                'id' => $story->id,
                'title' => $story->title,
                'reviewer' => $story->reviewer_name,
                'scent_mood' => $story->scent_mood,
                'embed_url' => $story->youtube_embed_url,
                'is_vertical' => $story->is_vertical_youtube,
                'product_name' => ($story->product && $story->product->is_active) ? $story->product->name : null,
                'product_url' => ($story->product && $story->product->is_active) ? route('catalog.show', $story->product->slug) : null,
            ];
        })->values();
    @endphp

    <section
        id="cerita-aroma"
        aria-label="Cerita Aroma IDF"
        class="py-12 sm:py-16 relative overflow-hidden"
        style="background: linear-gradient(135deg, #240D1D 0%, #3A152E 52%, #2B1224 100%);"
        x-data="{
            stories: @js($aromaStoriesPayload),
            activeStory: null,
            scrollTrack(direction) {
                const track = this.$refs.storyTrack;
                if (!track) return;
                const step = Math.max(track.clientWidth * 0.72, 240);
                track.scrollBy({ left: direction * step, behavior: 'smooth' });
            },
            openStory(index) {
                this.activeStory = this.stories[index] ?? null;
            },
            closeStory() {
                this.activeStory = null;
            }
        }"
        @keydown.escape.window="if (activeStory) closeStory()"
    >
        <!-- Decorative Rose Gold Ambient Blobs -->
        <div class="absolute -top-24 -left-20 w-72 h-72 rounded-full opacity-20 blur-3xl pointer-events-none"
             style="background: radial-gradient(circle, #E7C873 0%, transparent 70%);"></div>
        <div class="absolute -bottom-24 -right-20 w-80 h-80 rounded-full opacity-25 blur-3xl pointer-events-none"
             style="background: radial-gradient(circle, #C2185B 0%, transparent 70%);"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Section Header Row -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-4 mb-8 sm:mb-10">
                <div>
                    <span class="text-[11px] sm:text-xs font-bold uppercase tracking-[0.22em] text-[#E7C873] block mb-1.5">
                        ✦ Kisah &amp; Ulasan Nyata ✦
                    </span>
                    <h2 class="font-serif-luxury text-2xl sm:text-4xl font-bold text-[#FFF8F4] tracking-tight">
                        CERITA AROMA <span class="text-[#E7C873]">IDF</span>
                    </h2>
                    <div class="w-14 h-[3px] rounded-full mt-3" style="background: linear-gradient(90deg, #E7C873 0%, #D4748B 100%);"></div>
                </div>

                <div class="flex items-center justify-between md:justify-end gap-4 w-full md:w-auto">
                    <p class="text-xs sm:text-sm text-[#FFF1E6]/90 max-w-xs leading-relaxed font-medium">
                        Kesan nyata dari pencinta wewangian yang telah mencoba koleksi Parfum IDF &amp; Body Mist.
                    </p>
                    <div class="hidden sm:flex items-center gap-2 flex-shrink-0">
                        <button type="button"
                                @click="scrollTrack(-1)"
                                aria-label="Geser cerita aroma ke kiri"
                                class="w-10 h-10 rounded-full bg-white/10 hover:bg-[#C2185B] text-[#FFF8F4] border border-[#E7C873]/50 flex items-center justify-center transition-all cursor-pointer">
                            <i class="fa-solid fa-chevron-left text-xs"></i>
                        </button>
                        <button type="button"
                                @click="scrollTrack(1)"
                                aria-label="Geser cerita aroma ke kanan"
                                class="w-10 h-10 rounded-full bg-white/10 hover:bg-[#C2185B] text-[#FFF8F4] border border-[#E7C873]/50 flex items-center justify-center transition-all cursor-pointer">
                            <i class="fa-solid fa-chevron-right text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Horizontal Snap Carousel (5 cards on desktop, 3 on tablet, 1.7 on mobile) -->
            <div x-ref="storyTrack"
                 class="flex gap-4 sm:gap-5 overflow-x-auto snap-x snap-mandatory scroll-smooth no-scrollbar pb-2">
                @foreach($aromaStories as $idx => $story)
                    <button
                        type="button"
                        @click="openStory({{ $idx }})"
                        aria-label="Putar cerita aroma {{ $story->title }} oleh {{ $story->reviewer_name }}"
                        class="group relative flex-shrink-0 snap-start w-[58%] sm:w-[38%] md:w-[calc((100%-2.5rem)/3)] lg:w-[calc((100%-5rem)/5)] aspect-[9/16] rounded-2xl overflow-hidden border border-[#E7C873]/45 hover:border-[#E7C873] bg-[#1A0815] shadow-xl hover:-translate-y-1.5 transition-all duration-300 text-left cursor-pointer focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#E7C873]"
                    >
                        <img
                            src="{{ $story->thumbnail_url }}"
                            alt="{{ $story->title }}"
                            loading="lazy"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                        >

                        <!-- Top & Bottom High-Contrast Dark Plum Gradient Overlay -->
                        <div class="absolute inset-0"
                             style="background: linear-gradient(180deg, rgba(23, 5, 19, 0.52) 0%, rgba(23, 5, 19, 0.05) 38%, rgba(23, 5, 19, 0.45) 65%, rgba(23, 5, 19, 0.94) 100%);"></div>

                        <!-- Top Floating Tags -->
                        <div class="absolute top-3 left-3 right-3 flex flex-wrap items-start justify-between gap-1.5">
                            @if($story->scent_mood)
                                <span class="px-2.5 py-1 rounded-full bg-[#2B1224]/80 backdrop-blur-xs border border-[#E7C873]/40 text-[10px] font-bold text-[#E7C873] truncate max-w-[58%]">
                                    ✦ {{ $story->scent_mood }}
                                </span>
                            @endif

                            @if($story->product && $story->product->is_active)
                                <span class="px-2 py-0.5 rounded-full bg-[#C2185B]/90 text-[9px] font-bold text-white truncate max-w-[48%] shadow-xs">
                                    {{ $story->product->name }}
                                </span>
                            @endif
                        </div>

                        <!-- Center Subtle Play Aura on Hover -->
                        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                            <div class="w-12 h-12 rounded-full bg-[#2B1224]/75 border border-[#E7C873]/80 text-[#E7C873] flex items-center justify-center shadow-lg opacity-85 group-hover:opacity-100 group-hover:scale-110 group-hover:bg-[#C2185B] group-hover:text-white transition-all duration-300">
                                <i class="fa-solid fa-play text-sm ml-0.5"></i>
                            </div>
                        </div>

                        <!-- Bottom Story Info & Reviewer Handle -->
                        <div class="absolute bottom-0 inset-x-0 p-3.5 sm:p-4 space-y-2">
                            <p class="text-xs sm:text-sm font-semibold text-[#FFF8F4] leading-snug line-clamp-2">
                                "{{ $story->title }}"
                            </p>
                            <div class="flex items-center justify-between gap-2 pt-1.5 border-t border-white/15">
                                <span class="text-[11px] sm:text-xs font-bold text-[#E7C873] truncate">
                                    {{ $story->reviewer_name }}
                                </span>
                                <span class="w-6 h-6 rounded-full bg-white/15 text-[#FFF8F4] flex items-center justify-center text-[9px] flex-shrink-0 group-hover:bg-[#E7C873] group-hover:text-[#2B1224] transition-colors">
                                    <i class="fa-solid fa-play ml-0.5"></i>
                                </span>
                            </div>
                        </div>
                    </button>
                @endforeach
            </div>

            <p class="sm:hidden text-[11px] text-[#E7C873]/85 font-medium text-center pt-2">
                Geser ke samping untuk melihat cerita aroma lainnya &rarr;
            </p>
        </div>

        <!-- YOUTUBE STORY MODAL PLAYER (youtube-nocookie.com lazy loaded on click) -->
        <div
            x-show="activeStory !== null"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click.self="closeStory()"
            role="dialog"
            aria-modal="true"
            aria-label="Pemutar Cerita Aroma IDF"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/85 backdrop-blur-sm p-4"
            style="display: none;"
        >
            <div class="relative w-full bg-[#2B1224] rounded-3xl border border-[#E7C873]/60 shadow-2xl overflow-hidden transition-all"
                 :class="activeStory?.is_vertical ? 'max-w-sm' : 'max-w-3xl'">
                <div class="flex items-center justify-between px-4 py-3 border-b border-[#E7C873]/25 gap-3">
                    <div class="min-w-0">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-[#E7C873] block truncate" x-text="activeStory?.reviewer"></span>
                        <h3 class="font-serif-luxury text-sm font-bold text-[#FFF8F4] truncate" x-text="activeStory?.title"></h3>
                    </div>
                    <button
                        type="button"
                        @click="closeStory()"
                        aria-label="Tutup pemutar cerita aroma"
                        class="w-8 h-8 rounded-full bg-white/10 hover:bg-[#C2185B] text-[#FFF8F4] flex items-center justify-center transition-colors flex-shrink-0 cursor-pointer"
                    >
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>

                <div class="relative w-full bg-black"
                     :class="activeStory?.is_vertical ? 'aspect-[9/16] max-h-[70vh]' : 'aspect-video'">
                    <template x-if="activeStory && activeStory.embed_url">
                        <iframe
                            :src="activeStory.embed_url"
                            :title="activeStory.title"
                            class="w-full h-full"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen
                        ></iframe>
                    </template>
                </div>

                <template x-if="activeStory && activeStory.product_url">
                    <div class="px-4 py-3 bg-[#1F0B19] border-t border-[#E7C873]/20 flex items-center justify-between gap-3">
                        <span class="text-[11px] text-[#F0CFD9] truncate">
                            Varian di video: <strong class="text-[#FFF8F4]" x-text="activeStory.product_name"></strong>
                        </span>
                        <a :href="activeStory.product_url"
                           class="px-4 py-1.5 rounded-full btn-pink-gold text-[11px] font-bold flex-shrink-0">
                            Lihat Produk
                        </a>
                    </div>
                </template>
            </div>
        </div>
    </section>
@elseif(Auth::check() && Auth::user()->isAdmin())
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10">
        <div class="rounded-2xl border border-dashed border-[#D4748B] bg-white/80 p-5 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
            <div class="flex items-center gap-3 text-[#2B1224]">
                <span class="w-10 h-10 rounded-full bg-[#FFE9F0] text-[#B0455F] flex items-center justify-center flex-shrink-0">
                    <i class="fa-solid fa-clapperboard"></i>
                </span>
                <div>
                    <strong class="block text-sm font-serif-luxury">Section "CERITA AROMA IDF" Siap Diisi</strong>
                    <span class="text-[#5A3A47]">Tambahkan minimal 1 video YouTube/Shorts di Admin Panel agar carousel review tampil untuk pengunjung.</span>
                </div>
            </div>
            <a href="{{ route('admin.aroma-stories.create') }}" class="px-5 py-2.5 rounded-full btn-pink-gold font-bold flex-shrink-0">
                + Tambah Cerita Aroma
            </a>
        </div>
    </section>
@endif

<!-- Scent Pyramid Guide Section -->
<section id="scent-pyramid" class="py-12 sm:py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="text-center max-w-2xl mx-auto mb-10 sm:mb-16">
        <span class="eyebrow-label mb-1">Edukasi Olfaktori</span>
        <h2 class="font-serif-luxury text-2xl sm:text-4xl font-bold text-[#2B1224]">Memahami Piramida Aroma</h2>
        <div class="luxury-divider"></div>
        <p class="text-sm sm:text-base text-[#5A3A47] mt-3 font-medium">Setiap racikan Parfum IDF berkembang indah seiring berjalannya waktu melalui 3 tahapan aroma.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5 sm:gap-8">
        <div class="card-luxury p-6 sm:p-8 text-center space-y-4">
            <div class="w-14 h-14 rounded-full bg-[#FFE9F0] text-[#B0455F] border border-[#F0CFD9] flex items-center justify-center mx-auto text-xl font-serif-luxury font-bold">
                01
            </div>
            <h3 class="font-serif-luxury font-bold text-xl text-[#2B1224]">Top Notes</h3>
            <span class="inline-block text-xs font-bold text-[#8A6200] bg-amber-50 border border-amber-200 px-3.5 py-1 rounded-full">Aroma Pembuka</span>
            <p class="text-xs sm:text-sm text-[#5A3A47] leading-relaxed font-medium">
                Kesan pertama saat parfum disemprotkan. Biasanya terdiri dari aroma sitrus segar, buah manis, atau dedaunan hijau yang memikat pandangan pertama.
            </p>
        </div>

        <div class="card-luxury p-6 sm:p-8 text-center space-y-4 border-[#D4748B]">
            <div class="w-14 h-14 rounded-full bg-[#2B1224] text-[#E7C873] border border-[#E7C873]/30 flex items-center justify-center mx-auto text-xl font-serif-luxury font-bold shadow-md">
                02
            </div>
            <h3 class="font-serif-luxury font-bold text-xl text-[#2B1224]">Heart / Middle Notes</h3>
            <span class="inline-block text-xs font-bold text-[#B0455F] bg-[#FFE9F0] border border-[#F0CFD9] px-3.5 py-1 rounded-full">Aroma Utama</span>
            <p class="text-xs sm:text-sm text-[#5A3A47] leading-relaxed font-medium">
                Jiwa utama dari wewangian. Muncul saat top notes mulai mereda, menghadirkan keanggunan aroma kelopak bunga, rempah-rempah halus, dan kemewahan alami.
            </p>
        </div>

        <div class="card-luxury p-6 sm:p-8 text-center space-y-4">
            <div class="w-14 h-14 rounded-full bg-[#FFE9F0] text-[#8A6200] border border-[#F0CFD9] flex items-center justify-center mx-auto text-xl font-serif-luxury font-bold">
                03
            </div>
            <h3 class="font-serif-luxury font-bold text-xl text-[#2B1224]">Base Notes</h3>
            <span class="inline-block text-xs font-bold text-purple-900 bg-purple-50 border border-purple-200 px-3.5 py-1 rounded-full">Aroma Penutup</span>
            <p class="text-xs sm:text-sm text-[#5A3A47] leading-relaxed font-medium">
                Pondasi akhir yang meninggalkan jejak lembut di kulit dan pakaian. Terdiri dari kayu cendana, amber, oud, vanila, dan musk yang memberikan kesan hangat dan mendalam.
            </p>
        </div>
    </div>
</section>
@endsection
