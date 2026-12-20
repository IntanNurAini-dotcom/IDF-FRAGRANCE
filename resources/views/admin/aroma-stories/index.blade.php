@extends('layouts.admin')

@section('title', 'Cerita Aroma IDF (Review Video)')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="font-serif-luxury font-bold text-2xl text-pink-950">Cerita Aroma IDF</h2>
            <p class="text-xs text-gray-500 mt-0.5">Kelola kartu video review YouTube Shorts / YouTube yang tampil pada carousel vertikal di beranda.</p>
        </div>
        <a href="{{ route('admin.aroma-stories.create') }}" class="px-5 py-2.5 rounded-full btn-pink-gold font-bold text-xs flex items-center gap-2 shadow-md">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Cerita Aroma</span>
        </a>
    </div>

    <div class="bg-amber-50/80 border border-amber-200 rounded-2xl p-4 text-xs text-amber-900 flex items-start gap-3">
        <i class="fa-solid fa-lightbulb text-amber-600 text-base mt-0.5"></i>
        <div>
            <strong class="block">Tips Tampilan Terbaik (5–8 Kartu):</strong>
            <span>Gunakan link YouTube Shorts vertikal (`youtube.com/shorts/...`) atau video YouTube biasa (`youtu.be/...`), lalu unggah foto background potret rasio 9:16 agar tampilan carousel seragam dan estetik.</span>
        </div>
    </div>

    @if($stories->isEmpty())
        <div class="bg-white rounded-2xl border border-pink-100 p-12 text-center space-y-3 shadow-sm">
            <div class="w-16 h-16 rounded-full bg-pink-100 text-pink-500 flex items-center justify-center mx-auto text-2xl">
                <i class="fa-solid fa-clapperboard"></i>
            </div>
            <h3 class="font-serif-luxury font-bold text-lg text-pink-950">Belum Ada Cerita Aroma</h3>
            <p class="text-xs text-gray-500 max-w-md mx-auto">Tambahkan video review pertama untuk menampilkan section "Cerita Aroma IDF" di halaman beranda toko.</p>
            <a href="{{ route('admin.aroma-stories.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full btn-pink-gold text-xs font-bold mt-2">
                <i class="fa-solid fa-plus"></i> Tambah Sekarang
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            @foreach($stories as $story)
                <div class="bg-white rounded-2xl border border-pink-100 shadow-sm overflow-hidden flex flex-col justify-between">
                    <div class="relative aspect-[9/16] bg-[#2B1224] overflow-hidden max-h-72">
                        <img src="{{ $story->thumbnail_url }}" alt="{{ $story->title }}" class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#170513] via-transparent to-[#170513]/40"></div>

                        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $story->is_active ? 'bg-emerald-100 text-emerald-900' : 'bg-gray-200 text-gray-700' }}">
                                {{ $story->is_active ? 'Aktif' : 'Non-Aktif' }}
                            </span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#2B1224]/85 text-[#E7C873] border border-[#E7C873]/40">
                                Urutan #{{ $story->sort_order }}
                            </span>
                        </div>

                        <div class="absolute bottom-3 left-3 right-3 text-white space-y-1">
                            @if($story->scent_mood)
                                <span class="inline-block px-2 py-0.5 rounded-full bg-[#C2185B] text-[10px] font-bold">{{ $story->scent_mood }}</span>
                            @endif
                            <h3 class="font-bold text-sm leading-snug line-clamp-2">{{ $story->title }}</h3>
                            <p class="text-xs text-[#E7C873] font-semibold">{{ $story->reviewer_name }}</p>
                        </div>
                    </div>

                    <div class="p-4 space-y-3 text-xs">
                        @if($story->product)
                            <div class="flex items-center justify-between bg-pink-50/70 px-3 py-1.5 rounded-xl border border-pink-100">
                                <span class="text-gray-500">Produk:</span>
                                <span class="font-bold text-pink-950 truncate max-w-[140px]">{{ $story->product->name }}</span>
                            </div>
                        @endif

                        <div class="flex items-center justify-between gap-2 pt-1">
                            <a href="{{ $story->youtube_url }}" target="_blank" rel="noopener noreferrer"
                               class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-[11px] flex items-center gap-1">
                                <i class="fa-brands fa-youtube"></i> YouTube
                            </a>

                            <div class="flex items-center gap-1.5">
                                <a href="{{ route('admin.aroma-stories.edit', $story->id) }}"
                                   class="px-3 py-1.5 rounded-xl bg-amber-100 hover:bg-amber-200 text-amber-900 border border-amber-300 font-bold text-[11px]">
                                    Edit
                                </a>

                                <form action="{{ route('admin.aroma-stories.destroy', $story->id) }}" method="POST"
                                      onsubmit="return confirm('Hapus Cerita Aroma {{ addslashes($story->title) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-800 border border-rose-200 font-bold text-[11px]">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pt-4">
            {{ $stories->links() }}
        </div>
    @endif
</div>
@endsection
