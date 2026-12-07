@php
    $testimonials = [
        [
            'name' => 'M**** A**** M****',
            'role' => 'Ulasan Google Maps',
            'initials' => 'MA',
            'avatar_bg' => 'bg-[#F1E6F2] text-[#6B4474]',
            'source' => 'google',
            'tag' => 'Google Maps',
            'quote' => 'Tempat lengkap untuk kebutuhan hewan peliharaan. Harganya bersaing, stafnya ramah dan paham perawatan hewan jadi bisa kasih saran kalau bingung. Tempatnya bersih dan tertata rapi, bikin nyaman saat belanja.',
        ],
        [
            'name' => 'D**** B****',
            'role' => 'Ulasan Google Maps',
            'initials' => 'DB',
            'avatar_bg' => 'bg-[#FFF4D6] text-[#9A6700]',
            'source' => 'google',
            'tag' => 'Google Maps',
            'quote' => 'Produknya lengkap mulai dari makanan dry/wetfood, vitamin, dan juga bisa grooming. Kakaknya ramah banget, aku dikasih bonus!',
        ],
        [
            'name' => 'R****',
            'role' => 'Ulasan Google Maps',
            'initials' => 'R',
            'avatar_bg' => 'bg-[#F1E6F2] text-[#6B4474]',
            'source' => 'google',
            'tag' => 'Google Maps',
            'quote' => 'Belanja di sini banyak promo dan pelayanannya ramah poll!',
        ],
        [
            'name' => 'K**** A****',
            'role' => 'Ulasan Google Maps',
            'initials' => 'KA',
            'avatar_bg' => 'bg-[#FFF4D6] text-[#9A6700]',
            'source' => 'google',
            'tag' => 'Google Maps',
            'quote' => 'Harganya murah dan banyak hadiahnya. Saya sudah berlangganan di sini, mas penjualnya ramah-ramah.',
        ],
        [
            'name' => 'A**** F****',
            'role' => 'Ulasan Google Maps',
            'initials' => 'AF',
            'avatar_bg' => 'bg-[#F1E6F2] text-[#6B4474]',
            'source' => 'google',
            'tag' => 'Google Maps',
            'quote' => 'Penjualnya ramah, harga terjangkau, banyak diskon dan promo murah.',
        ],
        [
            'name' => 'A**** P****',
            'role' => 'Ulasan Google Maps',
            'initials' => 'AP',
            'avatar_bg' => 'bg-[#FFF4D6] text-[#9A6700]',
            'source' => 'google',
            'tag' => 'Google Maps',
            'quote' => 'Makanannya lengkap, pelayanannya ramah, dan banyak promo menarik!',
        ],
    ];
@endphp

@once
    <style>
        @keyframes cocoMarqueeScroll {
            0% {
                transform: translate3d(0, 0, 0);
            }
            100% {
                transform: translate3d(-50%, 0, 0);
            }
        }

        .coco-marquee-track {
            display: flex;
            width: max-content;
            animation: cocoMarqueeScroll 42s linear infinite;
            will-change: transform;
        }

        .coco-marquee-viewport:hover .coco-marquee-track,
        .coco-marquee-viewport.is-paused .coco-marquee-track {
            animation-play-state: paused;
        }

        @media (prefers-reduced-motion: reduce) {
            .coco-marquee-track {
                animation: none;
            }
        }
    </style>
@endonce

<section id="testimoni" class="w-full bg-[#FBF9FC] py-10 sm:py-14 overflow-hidden">
    {{-- Header + Rating Google Maps Asli --}}
    <div class="px-5 sm:px-8 lg:px-12 xl:px-16 mb-7 sm:mb-9">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div class="space-y-1.5">
                <p class="text-[11px] sm:text-xs font-bold tracking-[0.14em] uppercase text-[#8E6196]">
                    Cerita Pelanggan
                </p>
                <h2 class="text-2xl sm:text-3xl lg:text-[32px] font-extrabold tracking-tight text-[#3B2D2A] leading-tight">
                    Dipercaya Pemilik Anabul di <span class="text-[#9A679E]">Kediri</span>
                </h2>
            </div>

            {{-- Badge Rating Google Maps --}}
            <a
                href="https://maps.app.goo.gl/kfRo1L9cqQh3CVQQ9"
                target="_blank"
                rel="noopener noreferrer"
                class="group inline-flex items-center gap-3 self-start md:self-auto px-4 py-2.5 rounded-2xl bg-white border border-[#EFE3F0] hover:border-[#C8A2C9] shadow-xs hover:shadow-sm transition"
            >
                <span class="w-8 h-8 rounded-full bg-[#FBF9FC] border border-[#EFE3F0] flex items-center justify-center shrink-0">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.3h6.45a5.52 5.52 0 0 1-2.39 3.62v3h3.87c2.26-2.08 3.56-5.15 3.56-8.65z"/>
                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.07 7.93-2.91l-3.87-3c-1.07.72-2.45 1.15-4.06 1.15-3.12 0-5.77-2.11-6.72-4.95H1.28v3.1A12 12 0 0 0 12 24z"/>
                        <path fill="#FBBC05" d="M5.28 14.29A7.2 7.2 0 0 1 4.9 12c0-.79.14-1.56.38-2.29v-3.1H1.28A12 12 0 0 0 0 12c0 1.94.46 3.77 1.28 5.39l4-3.1z"/>
                        <path fill="#EA4335" d="M12 4.76c1.76 0 3.34.61 4.59 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0A12 12 0 0 0 1.28 6.61l4 3.1c.95-2.84 3.6-4.95 6.72-4.95z"/>
                    </svg>
                </span>
                <div class="leading-tight">
                    <div class="flex items-center gap-1.5">
                        <span class="text-sm font-extrabold text-[#3B2D2A]">4.7</span>
                        <div class="flex items-center text-[#FBB200]" aria-label="Rating 4.7 dari 5 bintang">
                            @for ($s = 0; $s < 5; $s++)
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.96a1 1 0 0 0 .95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.368 2.447a1 1 0 0 0-.364 1.118l1.287 3.96c.3.922-.755 1.688-1.54 1.118l-3.367-2.447a1 1 0 0 0-1.176 0l-3.367 2.447c-.784.57-1.838-.196-1.539-1.118l1.287-3.96a1 1 0 0 0-.364-1.118L2.063 9.387c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 0 0 .95-.69l1.286-3.96z"/>
                                </svg>
                            @endfor
                        </div>
                    </div>
                    <p class="text-[11px] text-[#6A5A56] group-hover:text-[#8E6196] transition">
                        23 ulasan di Google Maps &rarr;
                    </p>
                </div>
            </a>
        </div>
    </div>

    {{-- Marquee Motion Viewport --}}
    <div id="coco-testimonials-viewport" class="coco-marquee-viewport relative w-full overflow-hidden py-2">
        {{-- Soft Edge Fade Masks --}}
        <div class="pointer-events-none absolute inset-y-0 left-0 w-8 sm:w-16 lg:w-24 bg-gradient-to-r from-[#FBF9FC] to-transparent z-10"></div>
        <div class="pointer-events-none absolute inset-y-0 right-0 w-8 sm:w-16 lg:w-24 bg-gradient-to-l from-[#FBF9FC] to-transparent z-10"></div>

        <div class="coco-marquee-track">
            @for ($loopSet = 0; $loopSet < 2; $loopSet++)
                <div class="flex items-stretch gap-4 sm:gap-5 pr-4 sm:pr-5" @if($loopSet === 1) aria-hidden="true" @endif>
                    @foreach ($testimonials as $item)
                        <article class="w-[290px] sm:w-[360px] shrink-0 bg-white rounded-2xl border border-[#EFE3F0] hover:border-[#C8A2C9] p-5 sm:p-6 flex flex-col justify-between gap-4 shadow-[0_2px_12px_rgba(59,45,42,0.03)] hover:shadow-[0_10px_24px_rgba(142,97,150,0.10)] hover:-translate-y-1 transition-all duration-300">
                            <div class="space-y-3">
                                {{-- Bintang & Badge Sumber --}}
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-0.5 text-[#FBB200]" aria-label="5 dari 5 bintang">
                                        @for ($i = 0; $i < 5; $i++)
                                            <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.96a1 1 0 0 0 .95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.368 2.447a1 1 0 0 0-.364 1.118l1.287 3.96c.3.922-.755 1.688-1.54 1.118l-3.367-2.447a1 1 0 0 0-1.176 0l-3.367 2.447c-.784.57-1.838-.196-1.539-1.118l1.287-3.96a1 1 0 0 0-.364-1.118L2.063 9.387c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 0 0 .95-.69l1.286-3.96z"/>
                                            </svg>
                                        @endfor
                                    </div>

                                    @if ($item['source'] === 'google')
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-[#FBF9FC] border border-[#EFE3F0] text-[10px] font-semibold text-[#6A5A56]">
                                            <svg class="w-3 h-3" viewBox="0 0 24 24" aria-hidden="true">
                                                <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.3h6.45a5.52 5.52 0 0 1-2.39 3.62v3h3.87c2.26-2.08 3.56-5.15 3.56-8.65z"/>
                                                <path fill="#34A853" d="M12 24c3.24 0 5.95-1.07 7.93-2.91l-3.87-3c-1.07.72-2.45 1.15-4.06 1.15-3.12 0-5.77-2.11-6.72-4.95H1.28v3.1A12 12 0 0 0 12 24z"/>
                                                <path fill="#FBBC05" d="M5.28 14.29A7.2 7.2 0 0 1 4.9 12c0-.79.14-1.56.38-2.29v-3.1H1.28A12 12 0 0 0 0 12c0 1.94.46 3.77 1.28 5.39l4-3.1z"/>
                                                <path fill="#EA4335" d="M12 4.76c1.76 0 3.34.61 4.59 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0A12 12 0 0 0 1.28 6.61l4 3.1c.95-2.84 3.6-4.95 6.72-4.95z"/>
                                            </svg>
                                            Google Maps
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#F1E6F2] text-[10px] font-semibold text-[#6B4474]">
                                            {{ $item['tag'] }}
                                        </span>
                                    @endif
                                </div>

                                {{-- Isi Testimoni --}}
                                <p class="text-[13.5px] sm:text-[14.5px] leading-relaxed text-[#4A3B37]">
                                    "{{ $item['quote'] }}"
                                </p>
                            </div>

                            {{-- Identitas Pelanggan --}}
                            <div class="pt-3.5 border-t border-[#F4ECF6] flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full {{ $item['avatar_bg'] }} flex items-center justify-center text-xs font-extrabold shrink-0">
                                    {{ $item['initials'] }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-[#3B2D2A] truncate">
                                        {{ $item['name'] }}
                                    </p>
                                    <p class="text-xs text-[#7D6C67] truncate">
                                        {{ $item['role'] }}
                                    </p>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endfor
        </div>
    </div>

    {{-- Kontrol Jeda/Putar Ringkas (Ramah Mobile & Aksesibilitas) --}}
    <div class="px-5 sm:px-8 lg:px-12 xl:px-16 mt-5 flex flex-wrap items-center justify-between gap-3 text-xs text-[#7D6C67]">
        <button
            type="button"
            id="coco-testimonials-toggle"
            class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-[#EFE3F0] hover:border-[#C8A2C9] text-[#3B2D2A] font-semibold transition cursor-pointer"
        >
            <svg id="coco-testi-icon-pause" class="w-3.5 h-3.5 text-[#8E6196]" viewBox="0 0 16 16" fill="currentColor">
                <rect x="3" y="2.5" width="3" height="11" rx="0.8" />
                <rect x="10" y="2.5" width="3" height="11" rx="0.8" />
            </svg>
            <svg id="coco-testi-icon-play" class="w-3.5 h-3.5 text-[#8E6196] hidden" viewBox="0 0 16 16" fill="currentColor">
                <path d="M4 2.5L13 8L4 13.5V2.5Z" />
            </svg>
            <span id="coco-testi-label">Jeda gerak</span>
        </button>

        <span class="hidden sm:inline text-[11px]">
            Arahkan kursor ke kartu untuk berhenti sebentar saat membaca
        </span>
    </div>
</section>

@once
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const viewport = document.getElementById('coco-testimonials-viewport');
            const toggleBtn = document.getElementById('coco-testimonials-toggle');
            const iconPause = document.getElementById('coco-testi-icon-pause');
            const iconPlay = document.getElementById('coco-testi-icon-play');
            const label = document.getElementById('coco-testi-label');

            if (!viewport || !toggleBtn) return;

            let paused = false;

            function setPaused(nextState) {
                paused = nextState;
                viewport.classList.toggle('is-paused', paused);
                iconPause?.classList.toggle('hidden', paused);
                iconPlay?.classList.toggle('hidden', !paused);
                if (label) {
                    label.textContent = paused ? 'Lanjutkan gerak' : 'Jeda gerak';
                }
            }

            toggleBtn.addEventListener('click', () => setPaused(!paused));

            // Di perangkat sentuh, ketuk kartu untuk jeda/lanjutkan agar mudah dibaca
            viewport.addEventListener('click', (e) => {
                if (window.matchMedia('(hover: none)').matches && e.target.closest('article')) {
                    setPaused(!paused);
                }
            });
        });
    </script>
@endonce
