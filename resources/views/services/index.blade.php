<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Layanan - Coco Petshop</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#faf5fd] text-[#2e1f3d]">

@php
$services = $services ?? collect([
    (object)['id' => 1, 'name' => 'Grooming', 'description' => 'Mandi, pengeringan, potong bulu, dan perawatan kebersihan untuk kucing dan anjing.', 'price' => 75000, 'icon' => '✂️'],
    (object)['id' => 2, 'name' => 'Jasa Dokter Hewan', 'description' => 'Pemeriksaan kesehatan, vaksinasi, dan konsultasi bersama dokter hewan berpengalaman.', 'price' => 100000, 'icon' => '🩺'],
    (object)['id' => 3, 'name' => 'Pet Hotel', 'description' => 'Penitipan hewan yang nyaman dan aman saat kamu bepergian, per hari.', 'price' => 60000, 'icon' => '🏨'],
]);
$inputClass = 'mt-1 w-full rounded-xl border border-[#e6d5f0] bg-white px-4 py-3 focus:border-[#7b4a9e] focus:outline-none';
$labelClass = 'block text-sm font-bold text-[#7b4a9e]';
@endphp

    {{-- Isi halaman Layanan --}}
    <main class="mx-auto max-w-6xl px-8 py-10">
        <h1 class="text-4xl font-bold text-[#7b4a9e]">Layanan Kami</h1>
        <p class="mt-2 text-[#7a6a8a]">Pilih perawatan yang sesuai untuk sahabat kesayangan Anda.</p>

        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($services as $service)
                <div class="overflow-hidden rounded-3xl border border-[#e6d5f0] bg-white shadow-sm">
                    <div class="flex h-44 items-center justify-center bg-[#e9d9f3] text-7xl">
                        {{ $service->icon }}
                    </div>
                    <div class="p-6">
                        <h2 class="text-xl font-bold text-[#7b4a9e]">{{ $service->name }}</h2>
                        <p class="mt-2 text-[#7a6a8a]">{{ $service->description }}</p>
                        <p class="mt-4 text-xl font-bold text-[#e09c00]">
                            Rp{{ number_format($service->price, 0, ',', '.') }}
                        </p>
                        <button type="button"
                                data-service="{{ $service->id }}"
                                class="open-booking mt-4 inline-block rounded-xl bg-[#f9b000] px-5 py-2.5 text-sm font-bold text-[#4a2a66] hover:bg-[#e09c00]">
                            Booking Layanan
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </main>

    {{-- Popup form booking --}}
    <div id="booking-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
        <div class="max-h-[90vh] w-full max-w-3xl overflow-y-auto rounded-3xl bg-white p-8 shadow-xl">

            <div class="flex items-start justify-between">
                <div>
                    <h2 class="text-3xl font-bold text-[#7b4a9e]">Pemesanan Layanan</h2>
                    <p class="mt-1 text-[#7a6a8a]">Isi formulir berikut untuk mengajukan jadwal perawatan hewan.</p>
                </div>
                <button type="button" id="close-booking" class="text-3xl leading-none text-[#7a6a8a] hover:text-[#7b4a9e]" aria-label="Tutup">&times;</button>
            </div>

            @guest
                <div class="mt-6 rounded-xl border border-[#f5dcc0] bg-[#fff6e0] p-4 text-[#8a5a00]">
                    Silakan masuk sebagai customer untuk mengirim pemesanan.
                </div>
            @endguest

            <form method="POST" action="/booking" class="mt-6 grid gap-5 md:grid-cols-2">
                @csrf

                <div>
                    <label class="{{ $labelClass }}">Nama Pemilik</label>
                    <input type="text" name="owner_name" value="{{ old('owner_name') }}" placeholder="" class="{{ $inputClass }}">
                    @error('owner_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">Nama Hewan</label>
                    <input type="text" name="pet_name" value="{{ old('pet_name') }}" placeholder="" class="{{ $inputClass }}">
                    @error('pet_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">Jenis Hewan</label>
                    <select name="pet_type" class="{{ $inputClass }}">
                        <option value="">Pilih jenis hewan</option>
                        <option value="kucing" @selected(old('pet_type') == 'kucing')>Kucing</option>
                        <option value="anjing" @selected(old('pet_type') == 'anjing')>Anjing</option>
                    </select>
                    @error('pet_type') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">Layanan</label>
                    <select name="service_id" id="service-select" class="{{ $inputClass }}">
                        <option value="">Pilih layanan</option>
                        @foreach ($services as $service)
                            <option value="{{ $service->id }}" @selected(old('service_id') == $service->id)>{{ $service->name }}</option>
                        @endforeach
                    </select>
                    @error('service_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">Tanggal Booking</label>
                    <input type="date" name="booking_date" min="{{ date('Y-m-d') }}" value="{{ old('booking_date') }}" class="{{ $inputClass }}">
                    @error('booking_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="{{ $labelClass }}">Jam Booking</label>
                    <select name="booking_time" class="{{ $inputClass }}">
                        <option value="">Pilih jam</option>
                        @foreach (['09:00', '10:00', '11:00', '13:00', '14:00', '15:00', '16:00'] as $jam)
                            <option value="{{ $jam }}" @selected(old('booking_time') == $jam)>{{ $jam }}</option>
                        @endforeach
                    </select>
                    @error('booking_time') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="{{ $labelClass }}">Catatan (opsional)</label>
                    <textarea name="notes" rows="4" placeholder="Tulis kebutuhan khusus hewan Anda" class="{{ $inputClass }}">{{ old('notes') }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <button type="submit" class="rounded-xl bg-[#f9b000] px-8 py-3 font-bold text-[#4a2a66] hover:bg-[#e09c00]">
                        Kirim Pemesanan
                    </button>
                </div>
            </form>
        </div>
    </div>

<script>
    const modal = document.getElementById('booking-modal');
    const select = document.getElementById('service-select');

    function openModal(serviceId) {
        if (serviceId) select.value = serviceId;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.querySelectorAll('.open-booking').forEach(function (btn) {
        btn.addEventListener('click', function () {
            openModal(btn.dataset.service);
        });
    });

    document.getElementById('close-booking').addEventListener('click', closeModal);

    modal.addEventListener('click', function (e) {
        if (e.target === modal) closeModal();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeModal();
    });

    @if ($errors->any())
        openModal();
    @endif
</script>

</body>
</html>