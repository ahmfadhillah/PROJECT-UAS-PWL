<section id="promo" class="w-full bg-[#FBF9FC] px-5 sm:px-8 lg:px-12 xl:px-16 pt-6 sm:pt-8 pb-6 md:pb-10">
    <div class="relative w-full">
        {{-- Slider Viewport (Touch-Swipe di Mobile + Auto-Slide) --}}
        <div
            id="coco-banner-viewport"
            class="relative w-full overflow-hidden rounded-2xl border border-[#EFE3F0] shadow-sm bg-[#5D3B6B] touch-pan-y select-none"
        >
            <div id="coco-banner-track" class="flex transition-transform duration-500 ease-out">
                <div class="w-full shrink-0">
                    <img
                        src="{{ asset('images/banner-promo-1.png') }}"
                        alt="Promo Delivery Order Free Ongkir Area Kota Kediri Minimal Order Rp 100.000 — Coco Petshop"
                        class="w-full h-auto block pointer-events-none"
                        draggable="false"
                    >
                </div>
                <div class="w-full shrink-0">
                    <img
                        src="{{ asset('images/banner-promo-2.png') }}"
                        alt="Perawatan Anabul Lengkap: Grooming, Dokter Hewan dan Pet Hotel — Coco Petshop Kediri"
                        class="w-full h-auto block pointer-events-none"
                        draggable="false"
                    >
                </div>
            </div>

            {{-- Tombol Panah Kiri/Kanan (Khusus Desktop md+, Disembunyikan di Mobile) --}}
            <button
                type="button"
                id="coco-banner-prev"
                aria-label="Banner sebelumnya"
                class="hidden md:flex absolute left-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/95 hover:bg-white text-[#3B2D2A] shadow-md items-center justify-center transition cursor-pointer z-20"
            >
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </button>

            <button
                type="button"
                id="coco-banner-next"
                aria-label="Banner berikutnya"
                class="hidden md:flex absolute right-4 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-white/95 hover:bg-white text-[#3B2D2A] shadow-md items-center justify-center transition cursor-pointer z-20"
            >
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                </svg>
            </button>
        </div>

        {{-- Pil Indikator: Ramping di bawah banner pada Mobile, melayang rapi di tepi bawah pada Desktop --}}
        <div class="mt-3 md:mt-0 md:absolute md:-bottom-4 md:left-1/2 md:-translate-x-1/2 z-20 flex justify-center">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 md:px-4 md:py-2 rounded-full bg-white border border-[#EFE3F0] shadow-sm md:shadow-md">
                <button
                    type="button"
                    id="coco-banner-toggle"
                    aria-label="Jeda atau lanjutkan slider"
                    class="text-[#3B2D2A] hover:text-[#8E6196] cursor-pointer flex items-center"
                >
                    <svg id="coco-banner-icon-pause" class="w-3 h-3 md:w-3.5 md:h-3.5" viewBox="0 0 16 16" fill="currentColor">
                        <rect x="3" y="2.5" width="3" height="11" rx="0.8" />
                        <rect x="10" y="2.5" width="3" height="11" rx="0.8" />
                    </svg>
                    <svg id="coco-banner-icon-play" class="w-3 h-3 md:w-3.5 md:h-3.5 hidden" viewBox="0 0 16 16" fill="currentColor">
                        <path d="M4 2.5L13 8L4 13.5V2.5Z" />
                    </svg>
                </button>

                <button
                    type="button"
                    data-banner-dot="0"
                    aria-label="Banner 1"
                    class="h-1.5 w-7 md:w-8 rounded-full bg-[#3B2D2A] transition-all cursor-pointer"
                ></button>
                <button
                    type="button"
                    data-banner-dot="1"
                    aria-label="Banner 2"
                    class="h-1.5 w-4 md:w-5 rounded-full bg-[#D8C9DC] hover:bg-[#8E6196] transition-all cursor-pointer"
                ></button>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const viewport = document.getElementById('coco-banner-viewport');
        const track = document.getElementById('coco-banner-track');
        if (!viewport || !track) return;

        const totalSlides = track.children.length;
        const dots = document.querySelectorAll('[data-banner-dot]');
        const prevBtn = document.getElementById('coco-banner-prev');
        const nextBtn = document.getElementById('coco-banner-next');
        const toggleBtn = document.getElementById('coco-banner-toggle');
        const iconPause = document.getElementById('coco-banner-icon-pause');
        const iconPlay = document.getElementById('coco-banner-icon-play');

        let index = 0;
        let autoPlay = true;

        function goTo(nextIndex) {
            index = (nextIndex + totalSlides) % totalSlides;
            track.style.transform = `translateX(-${index * 100}%)`;
            dots.forEach((dot, i) => {
                dot.className = i === index
                    ? 'h-1.5 w-7 md:w-8 rounded-full bg-[#3B2D2A] transition-all cursor-pointer'
                    : 'h-1.5 w-4 md:w-5 rounded-full bg-[#D8C9DC] hover:bg-[#8E6196] transition-all cursor-pointer';
            });
        }

        prevBtn?.addEventListener('click', () => goTo(index - 1));
        nextBtn?.addEventListener('click', () => goTo(index + 1));
        dots.forEach((dot) => {
            dot.addEventListener('click', () => goTo(Number(dot.dataset.bannerDot)));
        });

        toggleBtn?.addEventListener('click', () => {
            autoPlay = !autoPlay;
            iconPause?.classList.toggle('hidden', !autoPlay);
            iconPlay?.classList.toggle('hidden', autoPlay);
        });

        // Touch swipe support untuk layar sentuh Mobile
        let startX = 0;
        let endX = 0;
        viewport.addEventListener('touchstart', (e) => {
            startX = e.changedTouches[0].screenX;
        }, { passive: true });

        viewport.addEventListener('touchend', (e) => {
            endX = e.changedTouches[0].screenX;
            const diff = startX - endX;
            if (Math.abs(diff) > 40) {
                goTo(diff > 0 ? index + 1 : index - 1);
            }
        }, { passive: true });

        setInterval(() => {
            if (autoPlay) goTo(index + 1);
        }, 4500);
    });
</script>
