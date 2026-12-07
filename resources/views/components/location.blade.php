@php
    $waMessage = urlencode('Halo Coco Petshop Kediri, saya ingin bertanya mengenai layanan atau produk yang tersedia.');
    $waUrl = "https://wa.me/6281515382222?text={$waMessage}";
    $mapsLink = 'https://maps.app.goo.gl/kfRo1L9cqQh3CVQQ9';
    $mapsEmbedUrl = 'https://maps.google.com/maps?q=Coco+Petshop,+Jl.+Dandang+Gendis+No.15,+Sumber,+Doko,+Kec.+Ngasem,+Kabupaten+Kediri,+Jawa+Timur+64182&ll=-7.8180797,112.0435041&z=17&hl=id&output=embed';
@endphp

<section id="kontak" class="w-full bg-[#FBF9FC] px-5 sm:px-8 lg:px-12 xl:px-16 pt-2 pb-12 sm:pb-16">
    <div class="rounded-[28px] bg-[#F3EAF5] border border-[#E6D5EA] p-5 sm:p-8 lg:p-10 shadow-[0_6px_24px_rgba(142,97,150,0.08)]">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-10 items-stretch">
            {{-- Kolom Info Lokasi, Jam Buka & WhatsApp --}}
            <div class="lg:col-span-5 flex flex-col justify-between gap-6">
                <div class="space-y-5">
                    <div class="space-y-1.5 text-center lg:text-left">
                        <span class="inline-block px-3 py-1 rounded-full bg-white/85 border border-[#E6D5EA] text-[11px] font-bold tracking-[0.12em] uppercase text-[#8E6196]">
                            Kunjungi Toko Kami
                        </span>
                        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#3B2D2A] leading-tight">
                            Lokasi <span class="text-[#8E6196]">Coco Petshop</span>
                        </h2>
                        <p class="text-sm text-[#6A5A56]">
                            Datang langsung untuk belanja kebutuhan anabul, konsultasi pakan, atau reservasi grooming &amp; pet hotel.
                        </p>
                    </div>

                    {{-- Detail Alamat, Jam Buka & WA --}}
                    <div class="space-y-3.5 text-sm sm:text-[15px] text-[#3B2D2A]">
                        {{-- Alamat --}}
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5 w-9 h-9 rounded-xl bg-white border border-[#E6D5EA] text-[#8E6196] flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </span>
                            <p class="leading-relaxed font-medium">
                                Jl. Dandang Gendis No.15, Sumber, Doko, Kec. Ngasem, Kabupaten Kediri, Jawa Timur 64182
                            </p>
                        </div>

                        {{-- Jam Buka --}}
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-xl bg-white border border-[#E6D5EA] text-[#8E6196] flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </span>
                            <div>
                                <p class="font-semibold leading-tight">Buka Setiap Hari</p>
                                <p class="text-xs sm:text-sm text-[#6A5A56]">08.00 – 21.00 WIB</p>
                            </div>
                        </div>

                        {{-- WhatsApp --}}
                        <a
                            href="{{ $waUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="group flex items-center gap-3 w-fit"
                        >
                            <span class="w-9 h-9 rounded-xl bg-white border border-[#E6D5EA] text-[#25A244] group-hover:bg-[#25A244] group-hover:text-white group-hover:border-[#25A244] flex items-center justify-center shrink-0 transition">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M20.52 3.48A11.82 11.82 0 0012.06 0C5.49 0 .14 5.35.14 11.92c0 2.1.55 4.15 1.59 5.96L0 24l6.29-1.65a11.88 11.88 0 005.77 1.47h.01c6.57 0 11.92-5.35 11.92-11.92 0-3.18-1.24-6.17-3.47-8.42zM12.06 21.8h-.01a9.9 9.9 0 01-5.04-1.38l-.36-.21-3.73.98 1-3.64-.24-.37a9.86 9.86 0 01-1.52-5.26c0-5.46 4.44-9.9 9.9-9.9 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 012.9 7c0 5.46-4.44 9.88-9.9 9.88zm5.43-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.26-.46-2.39-1.48-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.61-.92-2.2-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.21 5.09 4.5.71.31 1.27.49 1.7.63.72.23 1.37.2 1.88.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35z"/>
                                </svg>
                            </span>
                            <div>
                                <p class="text-base font-extrabold tracking-wide text-[#3B2D2A] group-hover:text-[#8E6196] transition">
                                    0815-1538-2222
                                </p>
                                <p class="text-xs text-[#6A5A56]">Klik untuk langsung chat WhatsApp</p>
                            </div>
                        </a>
                    </div>
                </div>

                {{-- Tombol Aksi Langsung --}}
                <div class="flex flex-col sm:flex-row lg:flex-col xl:flex-row gap-2.5 pt-1">
                    <a
                        href="{{ $waUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full bg-[#FBB200] hover:bg-[#E5A000] text-[#3B2D2A] text-sm font-bold shadow-xs transition"
                    >
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M20.52 3.48A11.82 11.82 0 0012.06 0C5.49 0 .14 5.35.14 11.92c0 2.1.55 4.15 1.59 5.96L0 24l6.29-1.65a11.88 11.88 0 005.77 1.47h.01c6.57 0 11.92-5.35 11.92-11.92 0-3.18-1.24-6.17-3.47-8.42z"/>
                        </svg>
                        Chat WhatsApp
                    </a>
                    <a
                        href="{{ $mapsLink }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full bg-white hover:bg-[#FBF9FC] text-[#3B2D2A] border border-[#DFCBE3] text-sm font-bold transition"
                    >
                        Buka di Google Maps
                        <svg class="w-4 h-4 text-[#8E6196]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Kolom Peta Google Maps Interaktif --}}
            <div class="lg:col-span-7">
                <div class="relative w-full h-[300px] sm:h-[360px] lg:h-full lg:min-h-[380px] rounded-2xl overflow-hidden bg-white border-2 border-white shadow-sm">
                    <iframe
                        src="{{ $mapsEmbedUrl }}"
                        title="Peta Lokasi Coco Petshop Kediri"
                        class="w-full h-full border-0"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen
                    ></iframe>

                    {{-- Tombol Cepat Buka di Maps (di kanan atas agar tidak menumpuk info Google di kiri atas) --}}
                    <a
                        href="{{ $mapsLink }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="absolute top-3 right-3 inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white/95 hover:bg-white text-[#3B2D2A] text-xs font-bold shadow-md border border-[#EFE3F0] transition"
                    >
                        Buka di Maps
                        <svg class="w-3.5 h-3.5 text-[#8E6196]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.3">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
