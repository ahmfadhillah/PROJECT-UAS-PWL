<footer class="w-full bg-white border-t border-[#EFE3F0] text-[#3B2D2A]">
    <div class="w-full px-5 sm:px-8 lg:px-12 xl:px-16 py-8 sm:py-10">
        {{-- Baris Atas: Brand, Navigasi Ringkas & Ikon Sosial --}}
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 pb-6 border-b border-[#F4ECF6]">
            {{-- Logo & Alamat Singkat --}}
            <div class="space-y-2.5 max-w-md">
                <a href="{{ url('/') }}" class="inline-flex items-center focus:outline-none">
                    <img
                        src="{{ asset('images/logo-coco.png') }}"
                        alt="Coco Petshop Kediri"
                        class="h-9 sm:h-10 w-auto object-contain"
                    >
                </a>
                <p class="text-xs sm:text-sm text-[#6A5A56] leading-relaxed">
                    Jl. Dandang Gendis No.15, Sumber, Doko, Kec. Ngasem, Kab. Kediri &bull; Buka Setiap Hari 08.00 &ndash; 21.00 WIB
                </p>
            </div>

            {{-- Menu Ringkas & Ikon Sosmed --}}
            <div class="flex flex-col sm:flex-row sm:items-center gap-5 lg:gap-8">
                <nav aria-label="Navigasi Footer" class="flex flex-wrap items-center gap-x-6 gap-y-2 text-xs sm:text-sm font-medium text-[#6A5A56]">
                    <a href="{{ url('/') }}" class="hover:text-[#8E6196] transition-colors">Beranda</a>
                    <a href="{{ request()->is('/') ? '#promo' : url('/#promo') }}" class="hover:text-[#8E6196] transition-colors">Promo</a>
                    <a href="{{ route('layanan') }}" class="hover:text-[#8E6196] transition-colors">Layanan</a>
                    <a href="{{ request()->is('/') ? '#testimoni' : url('/#testimoni') }}" class="hover:text-[#8E6196] transition-colors">Testimoni</a>
                    <a href="{{ request()->is('/') ? '#kontak' : url('/#kontak') }}" class="hover:text-[#8E6196] transition-colors">Lokasi</a>
                </nav>

                <div class="flex items-center gap-2">
                    {{-- Instagram --}}
                    <a
                        href="https://www.instagram.com/coco_petshopkediri?cnvx=dHducXhubnpxcHg4"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Instagram Coco Petshop Kediri"
                        class="w-9 h-9 rounded-full bg-[#FBF9FC] border border-[#EFE3F0] hover:border-[#C8A2C9] hover:bg-[#F1E6F2] text-[#5B3E63] flex items-center justify-center transition"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="3" width="18" height="18" rx="5" />
                            <circle cx="12" cy="12" r="4" />
                            <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none" />
                        </svg>
                    </a>

                    {{-- TikTok --}}
                    <a
                        href="https://www.tiktok.com/@coco.petshop.kediri?_r=1&_t=ZS-9C1Dx8hd7HF"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="TikTok Coco Petshop Kediri"
                        class="w-9 h-9 rounded-full bg-[#FBF9FC] border border-[#EFE3F0] hover:border-[#C8A2C9] hover:bg-[#F1E6F2] text-[#5B3E63] flex items-center justify-center transition"
                    >
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                            <path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-5.2 1.74 2.89 2.89 0 012.31-4.64 2.93 2.93 0 01.88.13V9.4a6.84 6.84 0 00-1-.05A6.33 6.33 0 005 20.1a6.34 6.34 0 0010.86-4.43v-7a8.16 8.16 0 004.77 1.52v-3.4a4.85 4.85 0 01-1-.1z" />
                        </svg>
                    </a>

                    {{-- WhatsApp --}}
                    <a
                        href="https://wa.me/6281515382222"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="WhatsApp Coco Petshop Kediri"
                        class="w-9 h-9 rounded-full bg-[#FBF9FC] border border-[#EFE3F0] hover:border-[#25A244]/50 hover:bg-[#EBF6F0] text-[#25A244] flex items-center justify-center transition"
                    >
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                            <path d="M20.52 3.48A11.82 11.82 0 0012.06 0C5.49 0 .14 5.35.14 11.92c0 2.1.55 4.15 1.59 5.96L0 24l6.29-1.65a11.88 11.88 0 005.77 1.47h.01c6.57 0 11.92-5.35 11.92-11.92 0-3.18-1.24-6.17-3.47-8.42z" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        {{-- Baris Bawah: Copyright & Kontak WA --}}
        <div class="pt-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-[#7D6C67]">
            <p>&copy; {{ date('Y') }} Coco Petshop Kediri. Semua hak dilindungi.</p>
            <a
                href="https://wa.me/6281515382222"
                target="_blank"
                rel="noopener noreferrer"
                class="hover:text-[#8E6196] font-medium transition-colors"
            >
                WhatsApp: 0815-1538-2222
            </a>
        </div>
    </div>
</footer>
