{{-- Logo + jejak kaki untuk panel animasi --}}
<div class="logo-wrap">
    <div id="logoBox">
        <img src="{{ asset('images/logo-coco.png') }}" alt="Coco Petshop Kediri" class="logo-img" draggable="false">
    </div>
    <div class="trail" aria-hidden="true">
        @for ($i = 0; $i < 7; $i++)
            <svg viewBox="0 0 24 24" fill="currentColor" style="animation-delay: {{ number_format(1.2 + $i * 0.3, 1) }}s">
                <circle cx="5" cy="9" r="2.3" /><circle cx="9.5" cy="4.8" r="2.3" /><circle cx="14.5" cy="4.8" r="2.3" /><circle cx="19" cy="9" r="2.3" />
                <path d="M12 10.5c-3.5 0-7 4.5-7 7.5 0 2 1.6 3 3.3 3 1.5 0 2.4-.8 3.7-.8s2.2.8 3.7.8c1.7 0 3.3-1 3.3-3 0-3-3.5-7.5-7-7.5z" />
            </svg>
        @endfor
    </div>
</div>
