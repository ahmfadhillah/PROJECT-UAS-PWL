<!DOCTYPE html>
<html lang="id" data-theme="light" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon-cat.png') }}">
    <title>Layanan & Booking - Coco Petshop Kediri</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FBF9FC] text-[#3B2D2A] min-h-screen flex flex-col antialiased">

@include('layouts.navbar')

@php
$input = 'mt-1 w-full rounded-xl border border-[#e6d5f0] bg-white px-4 py-2.5 text-sm focus:border-[#7b4a9e] focus:outline-none';
$label = 'block text-sm font-semibold text-[#5b3a78]';
@endphp

<main class="mx-auto w-full max-w-6xl flex-1 px-5 sm:px-8 py-10">
    <h1 class="text-4xl font-bold text-[#7b4a9e]">Layanan Kami</h1>
    <p class="mt-2 text-[#7a6a8a]">Pilih perawatan yang sesuai untuk peliharaan kesayangan Anda.</p>

    <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($services as $service)
            <div class="overflow-hidden rounded-3xl bg-white shadow-md border border-[#EFE3F0]">
                <div class="flex h-48 items-center justify-center bg-[#e9d9f3] text-7xl">{{ $service->defaultIcon() }}</div>
                <div class="p-6">
                    <span class="inline-block rounded-full bg-[#F1E6F2] px-3 py-0.5 text-xs font-semibold text-[#7b4a9e]">{{ $service->typeLabel() }}</span>
                    <h2 class="mt-2 text-xl font-bold text-[#7b4a9e]">{{ $service->name }}</h2>
                    <p class="mt-2 text-[#7a6a8a]">{{ $service->description }}</p>
                    <p class="mt-4 text-sm text-[#7a6a8a]">{{ $service->price_unit }}</p>
                    <p class="text-2xl font-bold text-[#e09c00]">Rp{{ number_format($service->price, 0, ',', '.') }}</p>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-3xl border border-[#EFE3F0] bg-white p-10 text-center text-[#7a6a8a]">
                Belum ada layanan aktif yang ditambahkan oleh admin.
            </div>
        @endforelse
    </div>

    <div class="mt-8 text-center">
        <button type="button" id="open-booking"
                class="cursor-pointer rounded-2xl bg-[#f9b000] px-10 py-4 text-sm font-semibold text-[#4a2a66] hover:bg-[#e09c00]">
            Booking Layanan
        </button>
    </div>
</main>

{{-- ===== Popup Booking ===== --}}
<div id="modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
    <div class="max-h-[92vh] w-full max-w-lg overflow-y-auto rounded-2xl bg-white p-6 shadow-xl">

        <div class="flex items-center justify-between">
            <h2 class="text-2xl font-bold text-[#7b4a9e]">Booking Layanan</h2>
            <button type="button" id="close-modal" class="text-3xl leading-none text-[#5b3a78]" aria-label="Tutup">&times;</button>
        </div>

        {{-- Tab --}}
        <div class="mt-4 grid grid-cols-3 gap-2">
            <button type="button" data-tab="grooming" class="tab rounded-xl border-2 px-2 py-2 text-sm font-semibold">✂️ Grooming</button>
            <button type="button" data-tab="vet" class="tab rounded-xl border-2 px-2 py-2 text-sm font-semibold">🩺 Dokter Hewan</button>
            <button type="button" data-tab="hotel" class="tab rounded-xl border-2 px-2 py-2 text-sm font-semibold">🏨 Pet Hotel</button>
        </div>

        <form id="booking-form" novalidate class="mt-4 space-y-4">

            {{-- Data umum --}}
            @guest
                <div class="rounded-xl border border-[#e6d5f0] bg-[#f7f3fb] p-3 text-xs text-[#5b3a78]">
                    Sudah punya akun? <a href="{{ route('login') }}" class="font-bold underline">Masuk</a> atau <a href="{{ route('register') }}" class="font-bold underline">Daftar</a> terlebih dahulu sebelum mengirim booking.
                </div>
            @endguest

            <div class="grid gap-4 sm:grid-cols-2">
                <div><label class="{{ $label }}">Nama pemilik</label><input id="owner" type="text" value="{{ auth()->user()?->name }}" class="{{ $input }}"></div>
                <div><label class="{{ $label }}">No. WhatsApp</label><input id="phone" type="tel" class="{{ $input }}"></div>
                <div><label class="{{ $label }}">Nama hewan</label><input id="pet" type="text" class="{{ $input }}"></div>
                <div>
                    <label class="{{ $label }}">Jenis hewan</label>
                    <select id="pet-type" class="{{ $input }}">
                        <option>Kucing</option>
                        <option>Anjing</option>
                    </select>
                </div>
            </div>

            {{-- ===== GROOMING ===== --}}
            <div data-panel="grooming" class="space-y-4">
                <div>
                    <label class="{{ $label }}">Jenis treatment</label>
                    <select id="g-treatment" class="{{ $input }}"></select>
                </div>
                <div>
                    <label class="{{ $label }}">Berat badan hewan (kg)</label>
                    <input id="g-weight" type="number" min="0.1" step="0.1" value="4" class="{{ $input }}">
                    <p class="mt-2 text-xs text-[#7a6a8a]">Hewan kecil: berat di bawah 2 kg. Hewan besar: 2 kg ke atas. Berat di atas 5 kg ada tambahan Rp10.000.</p>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="{{ $label }}">Tanggal</label><input id="g-date" type="date" class="date {{ $input }}"></div>
                    <div><label class="{{ $label }}">Jam</label><input id="g-time" type="time" value="10:00" class="{{ $input }}"></div>
                </div>
                <label class="flex items-center gap-2 text-sm"><input id="g-kurir" type="checkbox"> Pakai layanan antar (kurir)</label>
                <div id="g-alamat-box" class="hidden">
                    <label class="{{ $label }}">Alamat pengantaran</label>
                    <textarea id="g-alamat" rows="2" class="{{ $input }}"></textarea>
                </div>
                <div class="rounded-2xl bg-[#e9d9f3] p-4 text-xs text-[#5b3a78]">
                    Pesan antar memakai kurir, dikirim 2 kali sehari. Pesanan pukul 08:00–14:00 diantar pukul 14:00. Pesanan setelah pukul 14:00 diantar setelah toko tutup. Ongkir dikonfirmasi admin.
                    <p id="g-now" class="mt-2 text-xl font-bold leading-snug text-[#7b4a9e]"></p>
                </div>
            </div>

            {{-- ===== DOKTER HEWAN ===== --}}
            <div data-panel="vet" class="hidden space-y-4">
                <div>
                    <label class="{{ $label }}">Kebutuhan</label>
                    <select id="v-need" class="{{ $input }}"></select>
                </div>
                <div>
                    <label class="{{ $label }}">Keluhan / catatan</label>
                    <textarea id="v-note" rows="2" placeholder="Contoh: tidak mau makan sejak kemarin" class="{{ $input }}"></textarea>
                </div>
                <p class="text-xs text-[#7a6a8a]">Pemeriksaan dilakukan langsung di toko. Booking dikirim lewat WhatsApp.</p>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="{{ $label }}">Tanggal</label><input id="v-date" type="date" class="date {{ $input }}"></div>
                    <div><label class="{{ $label }}">Jam</label><input id="v-time" type="time" value="10:00" class="{{ $input }}"></div>
                </div>
            </div>

            {{-- ===== PET HOTEL ===== --}}
            <div data-panel="hotel" class="hidden space-y-4">
                <div>
                    <label class="{{ $label }}">Paket</label>
                    <select id="h-package" class="{{ $input }}"></select>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div><label class="{{ $label }}">Check-in</label><input id="h-in" type="date" class="date {{ $input }}"></div>
                    <div><label class="{{ $label }}">Check-out</label><input id="h-out" type="date" class="date {{ $input }}"></div>
                </div>
                <div>
                    <label class="{{ $label }}">Jumlah hewan</label>
                    <input id="h-count" type="number" min="1" max="5" value="1" class="{{ $input }}">
                </div>
                <label class="flex items-center gap-2 text-sm"><input id="h-kurir" type="checkbox"> Pakai layanan antar (kurir)</label>
                <div id="h-alamat-box" class="hidden">
                    <label class="{{ $label }}">Alamat pengantaran</label>
                    <textarea id="h-alamat" rows="2" class="{{ $input }}"></textarea>
                </div>
                <div class="rounded-2xl bg-[#e9d9f3] p-4 text-xs text-[#5b3a78]">
                    Pesan antar memakai kurir, dikirim 2 kali sehari. Pesanan pukul 08:00–14:00 diantar pukul 14:00. Pesanan setelah pukul 14:00 diantar setelah toko tutup. Ongkir dikonfirmasi admin.
                    <p id="h-now" class="mt-2 text-xl font-bold leading-snug text-[#7b4a9e]"></p>
                </div>
            </div>

            {{-- Estimasi total --}}
            <div class="rounded-2xl bg-[#e9d9f3] p-4">
                <p class="text-xs text-[#5b3a78]">Estimasi total</p>
                <p id="total" class="text-3xl font-bold text-[#7b4a9e]">Rp0</p>
                <ul id="lines" class="mt-1 list-disc pl-5 text-sm text-[#5b3a78]"></ul>
            </div>

            <p id="error" class="hidden rounded-xl bg-red-50 p-3 text-sm text-red-700"></p>

            <button type="submit" class="w-full rounded-xl bg-[#f9b000] py-3 text-sm font-semibold text-[#4a2a66] hover:bg-[#e09c00]">
                Kirim Booking
            </button>
        </form>
    </div>
</div>

@include('layouts.footer')

<script>
    // ===== Data dari database (lewat ServiceController) =====
    const WEIGHT_BIG = @json(config('petshop.weight_big', 2));
    const WEIGHT_EXTRA_FROM = @json(config('petshop.weight_extra_from', 5));
    const WEIGHT_EXTRA_FEE = @json(config('petshop.weight_extra_fee', 10000));
    const AUTO_OPEN_BOOKING = @json(request()->routeIs('booking.create'));

    const GROOMING = @json($catalog['grooming']);
    const VET = @json($catalog['vet']);
    const HOTEL = @json($catalog['hotel']);
    // ========================================================

    const $ = id => document.getElementById(id);
    const rupiah = n => 'Rp' + Number(n).toLocaleString('id-ID');
    let tab = 'grooming';

    // isi dropdown (aman jika kategori layanan belum memiliki item aktif)
    $('g-treatment').innerHTML = GROOMING.length
        ? GROOMING.map((t, i) => `<option value="${i}">${t.name}${t.note ? ' (' + t.note + ')' : ''}</option>`).join('')
        : '<option value="">Belum ada layanan Grooming aktif</option>';
    $('v-need').innerHTML = VET.length
        ? VET.map((t, i) => `<option value="${i}">${t.name} – mulai ${rupiah(t.price)}</option>`).join('')
        : '<option value="">Belum ada layanan Dokter Hewan aktif</option>';
    $('h-package').innerHTML = HOTEL.length
        ? HOTEL.map((t, i) => `<option value="${i}">${t.name} – ${rupiah(t.price)} / hari</option>`).join('')
        : '<option value="">Belum ada paket Pet Hotel aktif</option>';

    // tanggal minimal hari ini
    const today = new Date(Date.now() - new Date().getTimezoneOffset() * 60000).toISOString().slice(0, 10);
    document.querySelectorAll('.date').forEach(el => el.min = today);

    // ----- Hitung harga (hanya tampilan; server menghitung ulang) -----
    function calc() {
        let total = 0, lines = [], prefix = '';

        if (tab === 'grooming' && GROOMING.length) {
            const t = GROOMING[$('g-treatment').value];
            const w = parseFloat($('g-weight').value) || 0;
            if (w > 0) {
                const big = w >= WEIGHT_BIG;
                const base = big ? t.big : t.small;
                total += base;

                let line = `${t.name} (${big ? 'besar' : 'kecil'}): ${rupiah(base)}`;
                if (t.normal) line += ` <s class="text-[#9a8aa8]">${rupiah(big ? t.normal.big : t.normal.small)}</s>`;
                lines.push(line);
                if (t.note) lines.push(t.note);

                if (w > WEIGHT_EXTRA_FROM) {
                    total += WEIGHT_EXTRA_FEE;
                    lines.push(`Berat di atas ${WEIGHT_EXTRA_FROM} kg: +${rupiah(WEIGHT_EXTRA_FEE)}`);
                }
            }
            if ($('g-kurir').checked) lines.push('Layanan antar: ongkir dikonfirmasi admin');
        }

        if (tab === 'vet' && VET.length) {
            const v = VET[$('v-need').value];
            total = v.price;
            prefix = 'Mulai ';
            lines.push(`${v.name}: ${rupiah(v.price)}`);
        }

        if (tab === 'hotel' && HOTEL.length) {
            const p = HOTEL[$('h-package').value];
            const count = parseInt($('h-count').value) || 1;
            const inD = $('h-in').value, outD = $('h-out').value;
            if (inD && outD) {
                const days = Math.round((new Date(outD) - new Date(inD)) / 86400000);
                if (days > 0) {
                    total = p.price * days * count;
                    lines.push(`${p.name} ${rupiah(p.price)} x ${days} hari x ${count} hewan`);
                } else {
                    lines.push('Check-out harus setelah check-in');
                }
            }
            if ($('h-kurir').checked) lines.push('Layanan antar: ongkir dikonfirmasi admin');
        }

        $('total').textContent = prefix + rupiah(total);
        $('lines').innerHTML = lines.map(l => `<li>${l}</li>`).join('');
        return { total, prefix, lines };
    }

    // ----- Info kurir sesuai jam sekarang -----
    function deliveryInfo() {
        return new Date().getHours() < 14
            ? 'Jika dipesan sekarang: diantar pukul 14:00.'
            : 'Jika dipesan sekarang: diantar setelah toko tutup.';
    }

    // ----- Tab -----
    function setTab(name) {
        tab = name;
        document.querySelectorAll('.tab').forEach(b => {
            const on = b.dataset.tab === name;
            b.classList.toggle('border-[#7b4a9e]', on);
            b.classList.toggle('bg-[#e9d9f3]', on);
            b.classList.toggle('text-[#7b4a9e]', on);
            b.classList.toggle('border-[#e6d5f0]', !on);
            b.classList.toggle('text-[#5b3a78]', !on);
        });
        document.querySelectorAll('[data-panel]').forEach(p => p.classList.toggle('hidden', p.dataset.panel !== name));
        $('error').classList.add('hidden');
        $('g-now').textContent = deliveryInfo();
        $('h-now').textContent = deliveryInfo();
        calc();
    }

    document.querySelectorAll('.tab').forEach(b => b.addEventListener('click', () => setTab(b.dataset.tab)));

    // ----- Popup -----
    const modal = $('modal');
    const openModal = () => { modal.classList.remove('hidden'); modal.classList.add('flex'); setTab(tab); };
    const closeModal = () => { modal.classList.add('hidden'); modal.classList.remove('flex'); };

    $('open-booking').addEventListener('click', openModal);
    $('close-modal').addEventListener('click', closeModal);
    modal.addEventListener('click', e => { if (e.target === modal) closeModal(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

    // Buka popup otomatis jika datang dari route /booking atau parameter ?layanan=
    const paramLayanan = new URLSearchParams(window.location.search).get('layanan');
    const mapTab = { grooming: 'grooming', vet: 'vet', 'dokter-hewan': 'vet', clinic: 'vet', hotel: 'hotel', 'pet-hotel': 'hotel', boarding: 'hotel' };
    if (paramLayanan && mapTab[paramLayanan]) {
        tab = mapTab[paramLayanan];
        openModal();
    } else if (AUTO_OPEN_BOOKING) {
        openModal();
    }

    // ----- Alamat kurir -----
    $('g-kurir').addEventListener('change', e => $('g-alamat-box').classList.toggle('hidden', !e.target.checked));
    $('h-kurir').addEventListener('change', e => $('h-alamat-box').classList.toggle('hidden', !e.target.checked));

    // ----- Hitung ulang setiap ada perubahan -----
    $('booking-form').addEventListener('input', calc);
    $('booking-form').addEventListener('change', calc);

    // ----- Kirim ke server, lalu buka WhatsApp -----
    $('booking-form').addEventListener('submit', async e => {
        e.preventDefault();
        const btn = e.submitter;
        const err = msg => { $('error').textContent = msg; $('error').classList.remove('hidden'); };
        $('error').classList.add('hidden');

        if (!$('owner').value.trim() || !$('phone').value.trim() || !$('pet').value.trim()) {
            return err('Nama pemilik, No. WhatsApp, dan nama hewan wajib diisi.');
        }

        const p = {
            service_type: tab,
            owner_name: $('owner').value,
            phone: $('phone').value,
            pet_name: $('pet').value,
            pet_type: $('pet-type').value,
        };

        if (tab === 'grooming') {
            if (!GROOMING.length) return err('Layanan Grooming belum tersedia saat ini.');
            if (!$('g-date').value) return err('Pilih tanggal booking.');
            if (!(parseFloat($('g-weight').value) > 0)) return err('Isi berat badan hewan.');
            if ($('g-kurir').checked && !$('g-alamat').value.trim()) return err('Isi alamat pengantaran.');
            Object.assign(p, {
                option_id: GROOMING[$('g-treatment').value].id,
                weight: $('g-weight').value,
                booking_date: $('g-date').value,
                booking_time: $('g-time').value,
                use_courier: $('g-kurir').checked,
                address: $('g-alamat').value,
            });
        }

        if (tab === 'vet') {
            if (!VET.length) return err('Layanan Dokter Hewan belum tersedia saat ini.');
            if (!$('v-date').value) return err('Pilih tanggal booking.');
            Object.assign(p, {
                option_id: VET[$('v-need').value].id,
                booking_date: $('v-date').value,
                booking_time: $('v-time').value,
                notes: $('v-note').value,
            });
        }

        if (tab === 'hotel') {
            if (!HOTEL.length) return err('Paket Pet Hotel belum tersedia saat ini.');
            if (!$('h-in').value || !$('h-out').value) return err('Isi tanggal check-in dan check-out.');
            if ($('h-kurir').checked && !$('h-alamat').value.trim()) return err('Isi alamat pengantaran.');
            Object.assign(p, {
                option_id: HOTEL[$('h-package').value].id,
                booking_date: $('h-in').value,
                check_out: $('h-out').value,
                pet_count: $('h-count').value,
                use_courier: $('h-kurir').checked,
                address: $('h-alamat').value,
            });
        }

        // Buka tab dulu agar tidak diblokir pop-up blocker
        const wa = window.open('', '_blank');
        btn.disabled = true;
        btn.textContent = 'Mengirim...';

        try {
            const res = await fetch('{{ route('booking.store') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                },
                body: JSON.stringify(p),
            });
            const j = await res.json();

            if (!res.ok) {
                if (wa) wa.close();
                if (res.status === 401 && j.login_url) {
                    window.location.href = j.login_url;
                    return;
                }
                const first = j.errors ? Object.values(j.errors)[0][0] : j.message;
                return err(first || 'Booking gagal dikirim.');
            }

            if (wa) wa.location = j.wa_url; else window.location.href = j.wa_url;
            closeModal();
            $('booking-form').reset();
            // reset() tidak menyembunyikan kotak alamat, jadi disembunyikan manual
            $('g-alamat-box').classList.add('hidden');
            $('h-alamat-box').classList.add('hidden');
            calc();
        } catch (x) {
            if (wa) wa.close();
            err('Tidak bisa terhubung ke server. Coba lagi.');
        } finally {
            btn.disabled = false;
            btn.textContent = 'Kirim Booking';
        }
    });
</script>

</body>
</html>
