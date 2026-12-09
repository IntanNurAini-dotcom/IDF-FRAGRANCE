<?php

$waNumber = env('STORE_WHATSAPP', '6289502016857');
$waDefaultMsg = env('STORE_WHATSAPP_MESSAGE', 'Halo Parfum IDF, saya ingin bertanya tentang produk.');
$igUsername = env('STORE_INSTAGRAM', 'idffragrance_official');
$ttUsername = env('STORE_TIKTOK', 'idf.fragrance.off');
$shopeeUrl = env('STORE_SHOPEE_URL', 'https://shopee.co.id/search?keyword=IDF%20FRAGRANCE%20OFFICIAL');

return [
    /*
    |--------------------------------------------------------------------------
    | Parfum IDF Store Configuration
    |--------------------------------------------------------------------------
    */
    'name' => env('STORE_NAME', 'Parfum IDF'),
    'tagline' => 'Haute Parfumerie & Luxury Fragrances',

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

    // Store Contact Information (null by default per requirement)
    'email' => env('STORE_EMAIL') ?: null,
    'address' => env('STORE_ADDRESS') ?: null,

    // Marketing Claim Badges for Hero Section (Neutral Defaults)
    'claims' => [
        'longevity' => [
            'value' => 'Tahan Lama',
            'label' => 'Formulasi Teruji',
        ],
        'purity' => [
            'value' => 'Konsentrat Pilihan',
            'label' => 'Bahan Berkualitas',
        ],
        'ethical' => [
            'value' => 'Standar Mutu',
            'label' => 'Aman & Nyaman',
        ],
    ],

    // Top Header Banner Announcement
    'top_bar_notice' => '✦ PARFUM IDF LUXURY COLLECTION - KOLEKSI WEWANGIAN EKSKLUSIF TERBAIK ✦',
];
