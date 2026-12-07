<section class="relative w-full overflow-hidden bg-[#FBF9FC] text-[#3B2D2A] lg:min-h-[calc(100dvh-68px)] flex items-center">
    <div class="w-full px-5 sm:px-8 lg:px-12 xl:px-16 py-6 sm:py-8 lg:py-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-6 items-center">

            {{-- Kolom Kiri: Copy, CTA, & 4 Layanan Utama --}}
            <div class="lg:col-span-6 space-y-4 lg:space-y-5 relative z-10">
                {{-- Pill Nama Brand --}}
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#F1E6F2] text-[#5B3E63] text-xs sm:text-sm font-medium">
                    <svg class="w-4 h-4 shrink-0 text-[#8E6196]" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <circle cx="7.5" cy="9" r="2" />
                        <circle cx="12" cy="6.5" r="2" />
                        <circle cx="16.5" cy="9" r="2" />
                        <path d="M12 11c-2.6 0-5 2-5 4.5 0 1.6 1.2 2.5 2.7 2.5 1 0 1.7-.4 2.3-.4s1.3.4 2.3.4c1.5 0 2.7-.9 2.7-2.5 0-2.5-2.4-4.5-5-4.5z" />
                    </svg>
                    <span class="font-bold text-[#3B2D2A]">Coco Petshop</span>
                    <span class="text-[#9A679E]">&bull;</span>
                    <span>Kediri</span>
                </div>

                {{-- Headline & Subteks --}}
                <div class="space-y-3">
                    <h1 class="text-3xl sm:text-4xl lg:text-[38px] xl:text-[46px] 2xl:text-[54px] font-extrabold tracking-tight text-[#3B2D2A] leading-[1.12]">
                        Perawatan &amp; Kebutuhan
                        <span class="block mt-1">
                            Anabul Lebih <span class="text-[#9A679E]">Lengkap!</span>
                        </span>
                    </h1>
                    <p class="text-sm sm:text-[15px] lg:text-base text-[#6A5A56] leading-relaxed max-w-lg">
                        Pakan kucing &amp; anjing, obat, vitamin, dan aksesoris tersedia setiap hari.
                        Pesan jadwal Pet Grooming, Dokter Hewan, dan Pet Hotel secara online.
                    </p>
                </div>

                {{-- Tombol Aksi (Full-width di Mobile, Inline di Desktop) --}}
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-1">
                    <a
                        href="{{ route('booking.create') }}"
                        class="btn h-auto min-h-0 py-2 pl-6 pr-2 rounded-full border-none bg-[#FBB200] hover:bg-[#E5A000] text-[#3B2D2A] font-bold text-sm sm:text-[15px] shadow-sm justify-between sm:justify-center gap-3"
                    >
                        <span>Booking Layanan</span>
                        <span class="w-8 h-8 rounded-full bg-white text-[#3B2D2A] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M9 7h8v8" />
                            </svg>
                        </span>
                    </a>

                    <a
                        href="{{ route('catalog.index') }}"
                        class="btn h-auto min-h-0 py-3 px-6 rounded-full bg-white hover:bg-[#F1E6F2] text-[#3B2D2A] border border-[#3B2D2A]/20 hover:border-[#9A679E]/40 font-semibold text-sm sm:text-[15px] shadow-none"
                    >
                        Lihat Katalog
                    </a>
                </div>

                {{-- 4 Chip Layanan (Baris Rapi di Desktop) --}}
                <div class="hidden lg:flex flex-wrap items-center gap-2 pt-1">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white border border-[#EFE3F0] text-xs font-medium text-[#3B2D2A]">
                        <svg class="w-3.5 h-3.5 text-[#8E6196]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <circle cx="6" cy="6" r="2.5" /><circle cx="6" cy="18" r="2.5" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 4L8.12 15.88M14.47 14.48L20 20M8.12 8.12L12 12" />
                        </svg>
                        Pet Grooming
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white border border-[#EFE3F0] text-xs font-medium text-[#3B2D2A]">
                        <svg class="w-3.5 h-3.5 text-[#8E6196]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                        Dokter Hewan
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white border border-[#EFE3F0] text-xs font-medium text-[#3B2D2A]">
                        <svg class="w-3.5 h-3.5 text-[#8E6196]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6h-5v6H4a1 1 0 01-1-1v-9.5z" />
                        </svg>
                        Pet Hotel
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white border border-[#EFE3F0] text-xs font-medium text-[#3B2D2A]">
                        <svg class="w-3.5 h-3.5 text-[#8E6196]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 15h16l-1.5 5h-13L4 15zM7 15a5 5 0 0110 0" />
                        </svg>
                        Pakan &amp; Aksesoris
                    </span>
                </div>
            </div>

            {{-- Kolom Kanan: Bentuk Organik Ungu Lilac (#C8A2C9) + Aset Objek Hewan Transparan --}}
            <div class="lg:col-span-6 relative flex items-center justify-center lg:justify-end pt-2 lg:pt-0">
                {{-- Bentuk Oval Miring Ungu Lilac dari Palet Logo (#C8A2C9) --}}
                <svg
                    aria-hidden="true"
                    viewBox="0 0 640 560"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                    class="w-[104%] sm:w-[102%] lg:w-[108%] max-w-[660px] xl:max-w-[730px] h-auto absolute top-1/2 left-1/2 -translate-x-[47%] -translate-y-[55%] pointer-events-none select-none"
                >
                    <ellipse
                        cx="320"
                        cy="280"
                        rx="285"
                        ry="205"
                        transform="rotate(-35 320 280)"
                        fill="#C8A2C9"
                    />
                </svg>

                {{-- Gabungan Objek Hewan, Karpet Oranye, Rumah Hewan, Handuk, & Pakan --}}
                <img
                    src="{{ asset('images/hero-pets.png') }}"
                    alt="Anjing dan kucing bermain bersama perlengkapan grooming, pet hotel, dan pakan di Coco Petshop Kediri"
                    class="relative z-10 w-full max-w-[600px] xl:max-w-[680px] lg:max-h-[72dvh] h-auto object-contain select-none"
                >
            </div>

            {{-- 4 Chip Layanan Khusus Tampilan Mobile (Grid 2x2 di bawah ilustrasi) --}}
            <div class="grid grid-cols-2 gap-2.5 lg:hidden">
                <div class="flex items-center gap-2 px-3.5 py-2.5 rounded-2xl bg-white border border-[#EFE3F0] text-xs font-medium text-[#3B2D2A]">
                    <svg class="w-4 h-4 shrink-0 text-[#8E6196]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <circle cx="6" cy="6" r="2.5" /><circle cx="6" cy="18" r="2.5" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20 4L8.12 15.88M14.47 14.48L20 20M8.12 8.12L12 12" />
                    </svg>
                    <span>Pet Grooming</span>
                </div>
                <div class="flex items-center gap-2 px-3.5 py-2.5 rounded-2xl bg-white border border-[#EFE3F0] text-xs font-medium text-[#3B2D2A]">
                    <svg class="w-4 h-4 shrink-0 text-[#8E6196]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                    <span>Dokter Hewan</span>
                </div>
                <div class="flex items-center gap-2 px-3.5 py-2.5 rounded-2xl bg-white border border-[#EFE3F0] text-xs font-medium text-[#3B2D2A]">
                    <svg class="w-4 h-4 shrink-0 text-[#8E6196]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5.5v-6h-5v6H4a1 1 0 01-1-1v-9.5z" />
                    </svg>
                    <span>Pet Hotel</span>
                </div>
                <div class="flex items-center gap-2 px-3.5 py-2.5 rounded-2xl bg-white border border-[#EFE3F0] text-xs font-medium text-[#3B2D2A]">
                    <svg class="w-4 h-4 shrink-0 text-[#8E6196]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 15h16l-1.5 5h-13L4 15zM7 15a5 5 0 0110 0" />
                    </svg>
                    <span>Pakan &amp; Aksesoris</span>
                </div>
            </div>

        </div>
    </div>
</section>
