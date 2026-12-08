@extends('layouts.master')

@section('title', 'Katalog Produk — Coco Petshop Kediri')

@section('content')
    @php
        $waNumber = config('petshop.wa_number', '6281515382222');
        $waGeneralUrl = 'https://wa.me/' . $waNumber . '?text=' . rawurlencode('Halo Coco Petshop Kediri, saya ingin tanya stok produk pakan/vitamin/aksesoris anabul.');
    @endphp

    <section class="w-full bg-[#FBF9FC] px-5 sm:px-8 lg:px-12 xl:px-16 pt-6 sm:pt-10 pb-14 sm:pb-20">
        <div class="space-y-7 sm:space-y-8">
            {{-- Header & Pencarian --}}
            <div class="relative overflow-hidden rounded-[28px] bg-gradient-to-br from-[#F3EAF5] via-[#FBF6FC] to-[#FFF6DF] border border-[#E6D5EA] p-6 sm:p-8 lg:p-10">
                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                    <div class="space-y-2.5 max-w-2xl">
                        <div class="inline-flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/90 border border-[#E6D5EA] text-[11px] font-bold tracking-[0.12em] uppercase text-[#8E6196]">
                                Katalog Produk
                            </span>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#FFF3CC] border border-[#F3D892] text-[11px] font-bold text-[#8A5A00]">
                                Free Ongkir Kota Kediri min. Rp100.000
                            </span>
                        </div>

                        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-[#3B2D2A] leading-tight">
                            Kebutuhan Harian <span class="text-[#9A679E]">Anabul Kesayangan</span>
                        </h1>
                        <p class="text-sm sm:text-[15px] text-[#6A5A56] leading-relaxed">
                            Pilih pakan kering &amp; basah, vitamin, obat-obatan, hingga aksesoris pilihan. Klik pesan pada produk untuk konfirmasi stok dan pengantaran langsung lewat WhatsApp.
                        </p>
                    </div>

                    {{-- Form Cari Produk --}}
                    <form method="GET" action="{{ route('catalog.index') }}" class="w-full lg:w-96 shrink-0">
                        @if ($activeCategory)
                            <input type="hidden" name="kategori" value="{{ $activeCategory->slug }}">
                        @endif
                        <div class="flex items-center gap-2 rounded-full bg-white border border-[#DFCBE3] focus-within:border-[#8E6196] p-1.5 shadow-xs">
                            <svg class="w-4 h-4 ml-3 text-[#8E6196] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M16.65 10.825a5.825 5.825 0 11-11.65 0 5.825 5.825 0 0111.65 0z" />
                            </svg>
                            <input
                                type="search"
                                name="q"
                                value="{{ request('q') }}"
                                placeholder="Cari pakan, vitamin, pasir..."
                                class="w-full bg-transparent text-sm text-[#3B2D2A] placeholder:text-[#9C8B86] focus:outline-none px-1 py-1.5"
                            >
                            @if (request()->filled('q'))
                                <a
                                    href="{{ route('catalog.index', $activeCategory ? ['kategori' => $activeCategory->slug] : []) }}"
                                    aria-label="Hapus kata kunci"
                                    class="text-xs font-semibold text-[#7D6C67] hover:text-[#3B2D2A] px-2"
                                >
                                    Reset
                                </a>
                            @endif
                            <button
                                type="submit"
                                class="px-4 py-2 rounded-full bg-[#8E6196] hover:bg-[#7A5082] text-white text-xs sm:text-sm font-bold transition cursor-pointer shrink-0"
                            >
                                Cari
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Filter Kategori --}}
                @if ($categories->isNotEmpty())
                    <div class="mt-6 pt-5 border-t border-[#E6D5EA]/70 flex flex-wrap items-center gap-2">
                        <a
                            href="{{ route('catalog.index', request()->only('q')) }}"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs sm:text-sm font-bold transition {{ ! $activeCategory ? 'bg-[#3B2D2A] text-white shadow-xs' : 'bg-white/90 text-[#5B4B47] border border-[#E6D5EA] hover:border-[#8E6196]' }}"
                        >
                            <span>Semua</span>
                            <span class="px-2 py-0.5 rounded-full text-[11px] {{ ! $activeCategory ? 'bg-white/20 text-white' : 'bg-[#F3EAF5] text-[#6B4474]' }}">
                                {{ $totalProducts }}
                            </span>
                        </a>

                        @foreach ($categories as $category)
                            @php
                                $isSelected = $activeCategory && $activeCategory->id === $category->id;
                            @endphp
                            <a
                                href="{{ route('catalog.index', array_filter(['kategori' => $category->slug, 'q' => request('q')])) }}"
                                class="inline-flex items-center gap-2 px-4 py-2 rounded-full text-xs sm:text-sm font-bold transition {{ $isSelected ? 'bg-[#8E6196] text-white shadow-xs' : 'bg-white/90 text-[#5B4B47] border border-[#E6D5EA] hover:border-[#8E6196]' }}"
                            >
                                <span>{{ $category->name }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[11px] {{ $isSelected ? 'bg-white/20 text-white' : 'bg-[#F3EAF5] text-[#6B4474]' }}">
                                    {{ $category->products_count }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Info Hasil Filter --}}
            @if ($activeCategory || request()->filled('q'))
                <div class="flex flex-wrap items-center justify-between gap-3 text-sm text-[#6A5A56]">
                    <p>
                        Menampilkan <span class="font-bold text-[#3B2D2A]">{{ $products->total() }}</span> produk
                        @if ($activeCategory)
                            pada kategori <span class="font-bold text-[#8E6196]">{{ $activeCategory->name }}</span>
                        @endif
                        @if (request()->filled('q'))
                            untuk pencarian <span class="font-bold text-[#3B2D2A]">"{{ request('q') }}"</span>
                        @endif
                    </p>
                    <a href="{{ route('catalog.index') }}" class="text-xs sm:text-sm font-bold text-[#8E6196] hover:underline">
                        Tampilkan semua produk
                    </a>
                </div>
            @endif

            {{-- Grid Produk --}}
            @if ($products->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 sm:gap-6">
                    @foreach ($products as $product)
                        @php
                            $habis = $product->stock <= 0;
                            $menipis = ! $habis && $product->isLowStock();
                            $hargaFormatted = 'Rp' . number_format($product->price, 0, ',', '.');
                            $pesanWa = $habis
                                ? "Halo Coco Petshop Kediri, apakah produk *{$product->name}* ({$hargaFormatted}) akan restock dalam waktu dekat?"
                                : "Halo Coco Petshop Kediri, saya ingin memesan produk *{$product->name}* ({$hargaFormatted}). Apakah stoknya masih tersedia?";
                            $waProductUrl = 'https://wa.me/' . $waNumber . '?text=' . rawurlencode($pesanWa);
                        @endphp

                        <article class="group bg-white rounded-[24px] border border-[#EFE3F0] hover:border-[#C8A2C9] overflow-hidden flex flex-col justify-between shadow-[0_2px_12px_rgba(59,45,42,0.03)] hover:shadow-[0_12px_28px_rgba(142,97,150,0.12)] transition-all duration-300">
                            <div>
                                {{-- Gambar Produk --}}
                                <div class="relative aspect-square w-full bg-[#F7F1F9] overflow-hidden flex items-center justify-center">
                                    @if ($product->image)
                                        <img
                                            src="{{ asset('storage/' . $product->image) }}"
                                            alt="{{ $product->name }}"
                                            loading="lazy"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300 {{ $habis ? 'grayscale opacity-75' : '' }}"
                                        >
                                    @else
                                        <div class="flex flex-col items-center gap-2 text-[#9A679E]/70 select-none">
                                            <svg class="w-14 h-14" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                                                <path d="M12 14C12 11.8 13.8 10 16 10H32C34.2 10 36 11.8 36 14V36C36 38.2 34.2 40 32 40H16C13.8 40 12 38.2 12 36V14Z" fill="#EAD7EE" stroke="#8E6196" stroke-width="2.2" />
                                                <path d="M16 10L18 6H30L32 10" stroke="#8E6196" stroke-width="2.2" stroke-linejoin="round" />
                                                <circle cx="24" cy="26" r="4.5" fill="#FBB200" />
                                                <circle cx="19.5" cy="20" r="1.8" fill="#8E6196" />
                                                <circle cx="24" cy="18" r="1.8" fill="#8E6196" />
                                                <circle cx="28.5" cy="20" r="1.8" fill="#8E6196" />
                                            </svg>
                                            <span class="text-xs font-semibold">Coco Petshop</span>
                                        </div>
                                    @endif

                                    {{-- Badge Kategori & Stok --}}
                                    <div class="absolute top-3 left-3 right-3 flex items-start justify-between gap-2">
                                        @if ($product->category)
                                            <span class="px-2.5 py-1 rounded-full bg-white/95 border border-[#EFE3F0] text-[11px] font-bold text-[#6B4474] shadow-2xs truncate max-w-[60%]">
                                                {{ $product->category->name }}
                                            </span>
                                        @else
                                            <span></span>
                                        @endif

                                        @if ($habis)
                                            <span class="px-2.5 py-1 rounded-full bg-[#3B2D2A]/90 text-[11px] font-bold text-white shrink-0">
                                                Stok Habis
                                            </span>
                                        @elseif ($menipis)
                                            <span class="px-2.5 py-1 rounded-full bg-[#FFF3CC] border border-[#F3D892] text-[11px] font-bold text-[#8A5A00] shrink-0">
                                                Sisa {{ $product->stock }}
                                            </span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full bg-[#EAF6F0] border border-[#BFE4D0] text-[11px] font-bold text-[#1F6E43] shrink-0">
                                                Stok {{ $product->stock }}
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                {{-- Detail Produk --}}
                                <div class="p-5 space-y-2">
                                    <h2 class="text-base sm:text-[17px] font-extrabold text-[#3B2D2A] leading-snug line-clamp-2">
                                        {{ $product->name }}
                                    </h2>
                                    @if ($product->description)
                                        <p class="text-xs sm:text-[13px] text-[#6A5A56] leading-relaxed line-clamp-2">
                                            {{ $product->description }}
                                        </p>
                                    @endif
                                </div>
                            </div>

                            {{-- Harga & Tombol Order WA --}}
                            <div class="px-5 pb-5 pt-2 flex items-center justify-between gap-3 border-t border-[#F6EFF8]">
                                <div>
                                    <p class="text-[11px] font-medium text-[#7D6C67]">Harga</p>
                                    <p class="text-lg sm:text-xl font-extrabold text-[#8E6196]">
                                        {{ $hargaFormatted }}
                                    </p>
                                </div>

                                <a
                                    href="{{ $waProductUrl }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-full text-xs sm:text-[13px] font-bold transition shrink-0 {{ $habis ? 'bg-[#F3EAF5] hover:bg-[#E6D5EA] text-[#5B3E63]' : 'bg-[#FBB200] hover:bg-[#E5A000] text-[#3B2D2A] shadow-2xs' }}"
                                >
                                    <span>{{ $habis ? 'Tanya Restock' : 'Pesan via WA' }}</span>
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M9 7h8v8" />
                                    </svg>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($products->hasPages())
                    <div class="pt-4">
                        {{ $products->links() }}
                    </div>
                @endif
            @else
                {{-- Empty State --}}
                <div class="rounded-[26px] bg-white border border-[#EFE3F0] p-10 sm:p-14 text-center max-w-xl mx-auto space-y-4">
                    <div class="w-14 h-14 rounded-2xl bg-[#F3EAF5] text-[#8E6196] flex items-center justify-center mx-auto">
                        <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                        </svg>
                    </div>

                    @if ($activeCategory || request()->filled('q'))
                        <div class="space-y-1.5">
                            <h2 class="text-lg sm:text-xl font-extrabold text-[#3B2D2A]">Produk tidak ditemukan</h2>
                            <p class="text-sm text-[#6A5A56]">
                                Belum ada produk yang cocok dengan filter pencarianmu. Coba kata kunci lain atau lihat seluruh produk.
                            </p>
                        </div>
                        <div class="pt-1">
                            <a
                                href="{{ route('catalog.index') }}"
                                class="inline-flex items-center justify-center px-5 py-2.5 rounded-full bg-[#8E6196] hover:bg-[#7A5082] text-white text-sm font-bold transition"
                            >
                                Reset Filter
                            </a>
                        </div>
                    @else
                        <div class="space-y-1.5">
                            <h2 class="text-lg sm:text-xl font-extrabold text-[#3B2D2A]">Katalog produk sedang disiapkan</h2>
                            <p class="text-sm text-[#6A5A56]">
                                Admin belum menambahkan daftar produk ke katalog online. Kamu tetap bisa menanyakan stok pakan, vitamin, dan aksesoris langsung melalui WhatsApp kami.
                            </p>
                        </div>
                        <div class="pt-1">
                            <a
                                href="{{ $waGeneralUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-[#FBB200] hover:bg-[#E5A000] text-[#3B2D2A] text-sm font-bold transition"
                            >
                                <span>Tanya Stok via WhatsApp</span>
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M9 7h8v8" />
                                </svg>
                            </a>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </section>
@endsection
