<?php

$waNumber = env('STORE_WHATSAPP', '6289502016857');
$waDefaultMsg = env('STORE_WHATSAPP_MESSAGE', 'Halo Parfum IDF, saya ingin bertanya tentang produk.');
$igUsername = env('STORE_INSTAGRAM', 'idffragrance_official');
$ttUsername = env('STORE_TIKTOK', 'idf.fragrance.off');
$shopeeUrl = env('STORE_SHOPEE_URL', 'https://shopee.co.id/search?keyword=IDF%20FRAGRANCE%20OFFICIAL');
$youtubeUrl = env('STORE_YOUTUBE_URL') ?: null;

$youtubeEmbedUrl = null;
if ($youtubeUrl && preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/))([A-Za-z0-9_-]{11})~i', (string) $youtubeUrl, $ytMatch)) {
    $youtubeEmbedUrl = 'https://www.youtube-nocookie.com/embed/' . $ytMatch[1] . '?autoplay=1&rel=0';
}

return [
    /*
    |--------------------------------------------------------------------------
    | Parfum IDF Store Configuration
    |--------------------------------------------------------------------------
    */
    'name' => env('STORE_NAME', 'Parfum IDF'),
    'tagline' => 'PARFUM IDF - HAUTE PARFUMERIE',

    // WhatsApp Contact
    'whatsapp' => (string) $waNumber,
    'whatsapp_display' => env('STORE_WHATSAPP_DISPLAY', '0895-0201-6857'),
    'phone' => env('STORE_PHONE', '0895-0201-6857'),
    'whatsapp_default_message' => $waDefaultMsg,
    'whatsapp_url' => 'https://wa.me/' . preg_replace('/[^0-9]/', '', (string)$waNumber) . '?text=' . rawurlencode($waDefaultMsg),

    // Social Media Accounts
    'instagram' => $igUsername,
    'instagram_url' => str_starts_with((string)$igUsername, 'http') ? $igUsername : 'https://www.instagram.com/' . trim((string)$igUsername, '/') . '/',

    'tiktok' => $ttUsername,
    'tiktok_url' => str_starts_with((string)$ttUsername, 'http') ? $ttUsername : 'https://www.tiktok.com/@' . ltrim((string)$ttUsername, '@'),

    // Marketplace (Shopee)
    'shopee_name' => env('STORE_SHOPEE_NAME', 'IDF FRAGRANCE OFFICIAL'),
    'shopee_url' => $shopeeUrl,

    // YouTube Review Modal (supports youtu.be and youtube.com/watch; hidden if null)
    'youtube_url' => $youtubeUrl,
    'youtube_embed_url' => $youtubeEmbedUrl,

    // Store Contact Information (null by default per requirement)
    'email' => env('STORE_EMAIL') ?: null,
    'address' => env('STORE_ADDRESS') ?: null,

    // Hero Slider & Media Configuration (Neutral, Editable)
    'hero' => [
        'video' => 'videos/hero.mp4',
        'poster' => 'images/beranda/hero-poster.jpg',
        'autoplay_interval' => 7000,
        'slides' => [
            [
                'type' => 'video',
                'eyebrow' => 'PARFUM IDF - HAUTE PARFUMERIE',
                'headline' => 'Pesona Aroma Kemewahan Abadi',
                'subtitle' => 'Koleksi wewangian modern dengan racikan aroma pilihan untuk menemani aktivitas dan momen istimewa Anda.',
                'primary_cta' => [
                    'label' => 'Jelajahi Katalog',
                    'url' => '/katalog',
                ],
                'show_youtube' => true,
                'youtube_label' => 'Tonton Review',
                'image' => 'images/beranda/hero-produk.png',
                'background_image' => 'images/beranda/hero-poster.jpg',
            ],
            [
                'type' => 'image',
                'eyebrow' => 'KOLEKSI SIGNATURE - 50 ML',
                'headline' => 'Koleksi Parfum IDF',
                'subtitle' => 'Ragam karakter wangi floral, amber, hingga woody yang anggun untuk tampil percaya diri di berbagai suasana.',
                'primary_cta' => [
                    'label' => 'Lihat Parfum IDF',
                    'url' => '/katalog?category=parfum-idf',
                ],
                'show_youtube' => false,
                'youtube_label' => null,
                'image' => 'images/beranda/slide-parfum-idf.png',
                'background_image' => 'images/beranda/slide-parfum-idf-bg.jpg',
            ],
            [
                'type' => 'image',
                'eyebrow' => 'KOLEKSI RINGAN - 100 ML',
                'headline' => 'Koleksi Body Mist',
                'subtitle' => 'Sentuhan aroma lembut dan menyegarkan yang praktis dibawa serta nyaman digunakan sepanjang hari.',
                'primary_cta' => [
                    'label' => 'Lihat Body Mist',
                    'url' => '/katalog?category=body-mist',
                ],
                'show_youtube' => false,
                'youtube_label' => null,
                'image' => 'images/beranda/slide-body-mist.png',
                'background_image' => 'images/beranda/slide-body-mist-bg.jpg',
            ],
        ],
    ],

    // Hero Advantage Badges (3 Neutral Claims)
    'claims' => [
        [
            'icon' => 'sparkles',
            'title' => 'Pilihan Aroma Beragam',
            'description' => 'Varian floral, manis, hingga segar.',
        ],
        [
            'icon' => 'sun',
            'title' => 'Untuk Pemakaian Sehari-hari',
            'description' => 'Nyaman untuk kerja dan santai.',
        ],
        [
            'icon' => 'shield',
            'title' => 'Kemasan Rapi dan Aman',
            'description' => 'Dikemas teliti sebelum dikirim.',
        ],
    ],

    // Top Header Banner Announcement
    'top_bar_notice' => '✦ PARFUM IDF LUXURY COLLECTION - KOLEKSI WEWANGIAN EKSKLUSIF TERBAIK ✦',
];
