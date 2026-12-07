@php
    $instagramUrl = 'https://www.instagram.com/coco_petshopkediri?cnvx=dHducXhubnpxcHg4';
    $tiktokUrl = 'https://www.tiktok.com/@coco.petshop.kediri?_r=1&_t=ZS-9C1Dx8hd7HF';
@endphp

<section id="sosmed" class="w-full bg-[#FBF9FC] px-5 sm:px-8 lg:px-12 xl:px-16 pt-2 pb-10 sm:pb-12">
    <div class="rounded-[26px] bg-white border border-[#EFE3F0] p-6 sm:p-8 shadow-xs">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            {{-- Teks Ajakan --}}
            <div class="space-y-1.5 max-w-xl">
                <p class="text-[11px] sm:text-xs font-bold tracking-[0.14em] uppercase text-[#8E6196]">
                    Kunjungi Media Sosial Kami
                </p>
                <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight text-[#3B2D2A] leading-snug">
                    Intip Hasil Grooming &amp; Info <span class="text-[#9A679E]">Promo Terbaru</span>
                </h2>
                <p class="text-sm text-[#6A5A56] leading-relaxed">
                    Lihat keseharian anabul, tips perawatan, dan promo dadakan langsung di akun resmi Instagram &amp; TikTok Coco Petshop Kediri.
                </p>
            </div>

            {{-- Kartu Instagram & TikTok --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 w-full lg:w-auto shrink-0">
                {{-- Instagram --}}
                <a
                    href="{{ $instagramUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="group flex items-center justify-between gap-4 px-4 py-3.5 rounded-2xl bg-[#FDF6FA] hover:bg-[#FCEBF5] border border-[#F1D8E8] hover:border-[#DD2A7B]/40 transition"
                >
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-[#F58529] via-[#DD2A7B] to-[#8134AF] text-white flex items-center justify-center shrink-0 shadow-xs">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <rect x="3" y="3" width="18" height="18" rx="5" />
                                <circle cx="12" cy="12" r="4" />
                                <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none" />
                            </svg>
                        </span>
                        <div class="leading-tight min-w-0">
                            <p class="text-sm font-extrabold text-[#3B2D2A]">Instagram</p>
                            <p class="text-xs font-medium text-[#6A5A56] truncate">@coco_petshopkediri</p>
                        </div>
                    </div>
                    <span class="w-8 h-8 rounded-full bg-white border border-[#F1D8E8] text-[#8E6196] group-hover:bg-[#DD2A7B] group-hover:text-white group-hover:border-[#DD2A7B] flex items-center justify-center shrink-0 transition">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M9 7h8v8" />
                        </svg>
                    </span>
                </a>

                {{-- TikTok --}}
                <a
                    href="{{ $tiktokUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="group flex items-center justify-between gap-4 px-4 py-3.5 rounded-2xl bg-[#F8F5FA] hover:bg-[#EFE7F3] border border-[#E6D5EA] hover:border-[#3B2D2A]/35 transition"
                >
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-11 h-11 rounded-2xl bg-[#1C1520] text-white flex items-center justify-center shrink-0 shadow-xs">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-5.2 1.74 2.89 2.89 0 012.31-4.64 2.93 2.93 0 01.88.13V9.4a6.84 6.84 0 00-1-.05A6.33 6.33 0 005 20.1a6.34 6.34 0 0010.86-4.43v-7a8.16 8.16 0 004.77 1.52v-3.4a4.85 4.85 0 01-1-.1z" />
                            </svg>
                        </span>
                        <div class="leading-tight min-w-0">
                            <p class="text-sm font-extrabold text-[#3B2D2A]">TikTok</p>
                            <p class="text-xs font-medium text-[#6A5A56] truncate">@coco.petshop.kediri</p>
                        </div>
                    </div>
                    <span class="w-8 h-8 rounded-full bg-white border border-[#E6D5EA] text-[#3B2D2A] group-hover:bg-[#1C1520] group-hover:text-white group-hover:border-[#1C1520] flex items-center justify-center shrink-0 transition">
                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M9 7h8v8" />
                        </svg>
                    </span>
                </a>
            </div>
        </div>
    </div>
</section>
