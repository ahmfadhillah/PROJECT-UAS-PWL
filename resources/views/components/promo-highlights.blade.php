@php
    $waBase = 'https://wa.me/6281515382222?text=';

    $groomingUrl = \Illuminate\Support\Facades\Route::has('booking.create')
        ? route('booking.create', ['layanan' => 'grooming'])
        : '#booking-grooming';

    $hotelUrl = \Illuminate\Support\Facades\Route::has('booking.create')
        ? route('booking.create', ['layanan' => 'pet-hotel'])
        : '#booking-pet-hotel';

    $waVetUrl = $waBase . urlencode('Halo Coco Petshop Kediri, saya ingin konsultasi dan tanya jadwal layanan Dokter Hewan untuk anabul saya.');
    $waOrderUrl = $waBase . urlencode('Halo Coco Petshop Kediri, saya ingin tanya stok atau order pakan/vitamin via WhatsApp.');
@endphp

<section id="layanan" class="w-full bg-[#FBF9FC] px-5 sm:px-8 lg:px-12 xl:px-16 py-10 sm:py-14">
    <div class="space-y-7 sm:space-y-9">
        {{-- Header --}}
        <div class="max-w-2xl space-y-2">
            <p class="text-[11px] sm:text-xs font-bold tracking-[0.14em] uppercase text-[#8E6196]">
                Layanan &amp; Fasilitas
            </p>
            <h2 class="text-2xl sm:text-3xl lg:text-[34px] font-extrabold tracking-tight text-[#3B2D2A] leading-tight">
                Perawatan Lengkap di <span class="text-[#9A679E]">Coco Petshop Kediri</span>
            </h2>
            <p class="text-sm sm:text-[15px] text-[#6A5A56] leading-relaxed">
                Dari grooming higienis hingga penitipan terpantau—booking jadwal langsung dari website atau chat admin untuk konsultasi &amp; pesan cepat.
            </p>
        </div>

        {{-- Baris Atas: 2 Kartu Utama Berwarna + Foto Studio Hewan Cutout --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 lg:gap-6">
            {{-- 1. Pet Grooming (Krem-Emas Lembut + Cutout Kucing) --}}
            <article class="group relative overflow-hidden rounded-[28px] bg-gradient-to-br from-[#FFF7E2] via-[#FFF1CC] to-[#FDE4A6] border border-[#F3D892] p-6 sm:p-8 flex flex-col justify-between min-h-[340px] shadow-[0_6px_24px_rgba(251,178,0,0.10)]">
                {{-- Dekorasi Lengkung & Gelembung Lembut --}}
                <div class="pointer-events-none absolute -right-12 -bottom-16 w-64 h-64 rounded-full bg-[#FBB200]/20"></div>
                <div class="pointer-events-none absolute right-24 top-10 w-5 h-5 rounded-full border-2 border-white/80 bg-white/35"></div>
                <div class="pointer-events-none absolute right-14 top-16 w-3 h-3 rounded-full border border-white/80 bg-white/40"></div>

                <div class="relative z-10 sm:max-w-[66%] space-y-4">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/85 border border-[#F2D999] text-[11px] font-bold tracking-[0.08em] uppercase text-[#8A5A00]">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#FBB200]"></span>
                        Pet Grooming
                    </div>

                    <div class="space-y-2">
                        <h3 class="text-xl sm:text-2xl font-extrabold tracking-tight text-[#3B2D2A] leading-snug">
                            Grooming Higienis, Kulit Sehat &amp; Bebas Jamur
                        </h3>
                        <p class="text-[13.5px] sm:text-sm text-[#5C4938] leading-relaxed">
                            Cek kulit, telinga &amp; kuku sebelum mandi dengan sampo khusus kulit sensitif, anti jamur, atau anti kutu agar anabul tetap tenang.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-1.5 pt-0.5">
                        <span class="px-2.5 py-1 rounded-full bg-white/80 text-[11px] font-semibold text-[#4A3B37]">
                            Cek kulit &amp; telinga
                        </span>
                        <span class="px-2.5 py-1 rounded-full bg-white/80 text-[11px] font-semibold text-[#4A3B37]">
                            Sampo anti jamur
                        </span>
                        <span class="px-2.5 py-1 rounded-full bg-white/80 text-[11px] font-semibold text-[#4A3B37]">
                            Ruang steril
                        </span>
                    </div>
                </div>

                <div class="relative z-10 pt-6 flex items-center gap-3">
                    <a
                        href="{{ $groomingUrl }}"
                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-[#3B2D2A] hover:bg-[#553661] text-white text-sm font-bold shadow-sm transition"
                    >
                        <span>Booking Grooming</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M9 7h8v8" />
                        </svg>
                    </a>
                </div>

                {{-- Foto Studio Kucing Transparan --}}
                <img
                    src="{{ asset('images/service-grooming-cat.png') }}"
                    alt="Kucing sehat terawat layanan Grooming Coco Petshop Kediri"
                    class="pointer-events-none select-none relative mx-auto mt-4 -mb-6 h-[185px] sm:absolute sm:-right-2 sm:bottom-0 sm:m-0 sm:h-[235px] xl:h-[260px] w-auto object-contain drop-shadow-[0_12px_20px_rgba(92,73,56,0.18)] group-hover:scale-[1.03] transition-transform duration-300"
                >
            </article>

            {{-- 2. Pet Hotel (Deep Coco Plum + Cutout Golden Retriever) --}}
            <article class="group relative overflow-hidden rounded-[28px] bg-gradient-to-br from-[#553661] via-[#664175] to-[#7D518E] border border-[#7E5490] p-6 sm:p-8 flex flex-col justify-between min-h-[340px] shadow-[0_10px_28px_rgba(85,54,97,0.22)] text-white">
                {{-- Dekorasi Lengkung Lilac & Bintang Lembut --}}
                <div class="pointer-events-none absolute -right-10 -bottom-16 w-64 h-64 rounded-full bg-[#C8A2C9]/20"></div>
                <div class="pointer-events-none absolute right-28 top-8 text-[#FBB200]/75 text-base" aria-hidden="true">&#10022;</div>
                <div class="pointer-events-none absolute right-14 top-16 text-[#F1E6F2]/60 text-xs" aria-hidden="true">&#10022;</div>

                <div class="relative z-10 sm:max-w-[66%] space-y-4">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 border border-white/20 text-[11px] font-bold tracking-[0.08em] uppercase text-[#FFE08A]">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#FBB200]"></span>
                        Pet Hotel
                    </div>

                    <div class="space-y-2">
                        <h3 class="text-xl sm:text-2xl font-extrabold tracking-tight text-white leading-snug">
                            Titip Anabul Tenang, <span class="text-[#FBB200]">Berat Badan</span> &amp; Kondisi Tercatat
                        </h3>
                        <p class="text-[13.5px] sm:text-sm text-[#EFE3F0] leading-relaxed">
                            Kerja atau mudik tanpa cemas. Umur, berat badan masuk hingga pulang dicatat rapi, plus update foto &amp; video harian via WA.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-1.5 pt-0.5">
                        <span class="px-2.5 py-1 rounded-full bg-white/15 text-[11px] font-semibold text-white">
                            Pantau berat badan
                        </span>
                        <span class="px-2.5 py-1 rounded-full bg-white/15 text-[11px] font-semibold text-white">
                            Update foto WA
                        </span>
                        <span class="px-2.5 py-1 rounded-full bg-white/15 text-[11px] font-semibold text-white">
                            Kandang bersih
                        </span>
                    </div>
                </div>

                <div class="relative z-10 pt-6 flex items-center gap-3">
                    <a
                        href="{{ $hotelUrl }}"
                        class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-[#FBB200] hover:bg-[#E5A000] text-[#3B2D2A] text-sm font-bold shadow-sm transition"
                    >
                        <span>Booking Pet Hotel</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M9 7h8v8" />
                        </svg>
                    </a>
                </div>

                {{-- Foto Studio Anjing Golden Retriever Transparan --}}
                <img
                    src="{{ asset('images/service-hotel-dog.png') }}"
                    alt="Anjing Golden Retriever nyaman di Pet Hotel Coco Petshop Kediri"
                    class="pointer-events-none select-none relative mx-auto mt-4 -mb-6 h-[185px] sm:absolute sm:right-0 sm:bottom-0 sm:m-0 sm:h-[235px] xl:h-[260px] w-auto object-contain drop-shadow-[0_14px_22px_rgba(32,16,40,0.35)] group-hover:scale-[1.03] transition-transform duration-300"
                >
            </article>
        </div>

        {{-- Baris Bawah: 2 Kartu Direct WA Berwarna Lembut + Ilustrasi Multi-tone --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 lg:gap-6">
            {{-- 3. Dokter Hewan (Soft Mint) --}}
            <article class="relative overflow-hidden rounded-[24px] bg-[#EAF6F0] border border-[#D3EADF] p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-5 transition hover:border-[#9AD0B7]">
                <div class="flex items-start gap-4">
                    <div class="w-16 h-16 rounded-2xl bg-white border border-[#D3EADF] shadow-xs flex items-center justify-center shrink-0">
                        <svg class="w-10 h-10" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                            <rect x="6" y="14" width="36" height="26" rx="7" fill="#D5EFE2" stroke="#24824E" stroke-width="2.2" />
                            <path d="M18 14V11C18 9.3 19.3 8 21 8H27C28.7 8 30 9.3 30 11V14" stroke="#24824E" stroke-width="2.2" stroke-linecap="round" />
                            <rect x="21.5" y="20" width="5" height="14" rx="2" fill="#24824E" />
                            <rect x="17" y="24.5" width="14" height="5" rx="2" fill="#24824E" />
                            <circle cx="38" cy="11" r="4" fill="#FBB200" />
                        </svg>
                    </div>

                    <div class="space-y-1">
                        <span class="text-[11px] font-bold tracking-[0.12em] uppercase text-[#1F6E43]">
                            Dokter Hewan
                        </span>
                        <h3 class="text-base sm:text-lg font-extrabold text-[#3B2D2A] leading-snug">
                            Pemeriksaan, Vaksinasi &amp; Keluhan
                        </h3>
                        <p class="text-xs sm:text-[13.5px] text-[#4C6457] leading-relaxed">
                            Konsultasikan gejala kulit, pencernaan, atau jadwal vaksinasi langsung lewat WA sebelum datang.
                        </p>
                    </div>
                </div>

                <a
                    href="{{ $waVetUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center justify-center gap-2 w-full sm:w-auto px-5 py-2.5 rounded-full bg-[#24824E] hover:bg-[#1C6B3F] text-white text-xs sm:text-sm font-bold whitespace-nowrap shrink-0 shadow-xs transition"
                >
                    <span>Konsultasi via WA</span>
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M9 7h8v8" />
                    </svg>
                </a>
            </article>

            {{-- 4. Pakan, Vitamin & Aksesoris (Soft Lilac) --}}
            <article class="relative overflow-hidden rounded-[24px] bg-[#F3EAF5] border border-[#E3D1E7] p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-5 transition hover:border-[#C8A2C9]">
                <div class="flex items-start gap-4">
                    <div class="w-16 h-16 rounded-2xl bg-white border border-[#E3D1E7] shadow-xs flex items-center justify-center shrink-0">
                        <svg class="w-10 h-10" viewBox="0 0 48 48" fill="none" aria-hidden="true">
                            <path d="M12 14C12 11.8 13.8 10 16 10H30C32.2 10 34 11.8 34 14V35C34 37.2 32.2 39 30 39H16C13.8 39 12 37.2 12 35V14Z" fill="#EAD7EE" stroke="#8E6196" stroke-width="2.2" />
                            <path d="M15 10L17 6H29L31 10" stroke="#8E6196" stroke-width="2.2" stroke-linejoin="round" />
                            <circle cx="23" cy="26" r="4" fill="#FBB200" />
                            <circle cx="19" cy="20.5" r="1.6" fill="#8E6196" />
                            <circle cx="23" cy="18.8" r="1.6" fill="#8E6196" />
                            <circle cx="27" cy="20.5" r="1.6" fill="#8E6196" />
                            <path d="M28 38H41L39.5 32H29.5L28 38Z" fill="#FBB200" stroke="#3B2D2A" stroke-width="1.8" stroke-linejoin="round" />
                        </svg>
                    </div>

                    <div class="space-y-1">
                        <span class="text-[11px] font-bold tracking-[0.12em] uppercase text-[#7A5082]">
                            Pakan, Vitamin &amp; Aksesoris
                        </span>
                        <h3 class="text-base sm:text-lg font-extrabold text-[#3B2D2A] leading-snug">
                            Stok Lengkap &amp; Free Ongkir Kediri
                        </h3>
                        <p class="text-xs sm:text-[13.5px] text-[#5E4D61] leading-relaxed">
                            Dry/wet food, obat, vitamin &amp; aksesoris anabul. Gratis antar Kota Kediri min. Rp 100.000.
                        </p>
                    </div>
                </div>

                <a
                    href="{{ $waOrderUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center justify-center gap-2 w-full sm:w-auto px-5 py-2.5 rounded-full bg-[#8E6196] hover:bg-[#7A5082] text-white text-xs sm:text-sm font-bold whitespace-nowrap shrink-0 shadow-xs transition"
                >
                    <span>Order via WA</span>
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M9 7h8v8" />
                    </svg>
                </a>
            </article>
        </div>
    </div>
</section>
