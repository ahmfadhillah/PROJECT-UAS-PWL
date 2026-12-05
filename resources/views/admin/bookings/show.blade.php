@extends('layouts.admin')

@section('title', 'Detail Booking')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-4xl font-bold text-neutral">{{ $booking->booking_code }}</h2>
            <p class="mt-1 text-xl opacity-70">
                Dibuat {{ $booking->created_at->locale('id')->translatedFormat('j F Y, H:i') }}
            </p>
        </div>
        <div class="flex items-center gap-3">
            <span class="badge badge-lg {{ $booking->statusBadgeClass() }}">{{ $booking->statusLabel() }}</span>
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-ghost btn-lg">Kembali</a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">

        {{-- Kolom kiri: data booking --}}
        <div class="space-y-6 lg:col-span-2">

            <div class="rounded-box bg-base-100 p-6 shadow-sm">
                <h3 class="mb-4 text-2xl font-bold text-neutral">Layanan</h3>
                <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <dt class="text-sm opacity-60">Nama layanan</dt>
                        <dd class="text-lg font-semibold">{{ $booking->service?->name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm opacity-60">Jenis</dt>
                        <dd class="text-lg font-semibold">{{ $booking->service?->typeLabel() ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm opacity-60">Tanggal</dt>
                        <dd class="text-lg font-semibold">
                            {{ $booking->booking_date->locale('id')->translatedFormat('l, j F Y') }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm opacity-60">Jam</dt>
                        <dd class="text-lg font-semibold">
                            {{ $booking->booking_time ? \Illuminate\Support\Str::substr($booking->booking_time, 0, 5) : '-' }}
                        </dd>
                    </div>
                    @if ($booking->check_out_date)
                        <div>
                            <dt class="text-sm opacity-60">Check-out</dt>
                            <dd class="text-lg font-semibold">
                                {{ $booking->check_out_date->locale('id')->translatedFormat('l, j F Y') }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm opacity-60">Lama menginap</dt>
                            <dd class="text-lg font-semibold">{{ $booking->nights ?? '-' }} malam</dd>
                        </div>
                    @endif
                    <div>
                        <dt class="text-sm opacity-60">Total harga</dt>
                        <dd class="text-lg font-semibold text-accent">
                            Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                        </dd>
                    </div>
                </dl>

                @if ($booking->notes)
                    <div class="mt-5 rounded-box bg-base-200 p-4">
                        <p class="text-sm opacity-60">Catatan booking</p>
                        <p class="mt-1 text-lg">{{ $booking->notes }}</p>
                    </div>
                @endif
            </div>

            <div class="rounded-box bg-base-100 p-6 shadow-sm">
                <h3 class="mb-4 text-2xl font-bold text-neutral">Hewan</h3>
                @if ($booking->pet)
                    @php($umur = $booking->pet->age_months)
                    <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <dt class="text-sm opacity-60">Nama</dt>
                            <dd class="text-lg font-semibold">{{ $booking->pet->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm opacity-60">Jenis</dt>
                            <dd class="text-lg font-semibold">{{ $booking->pet->speciesLabel() }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm opacity-60">Ras</dt>
                            <dd class="text-lg font-semibold">{{ $booking->pet->breed ?: '-' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm opacity-60">Umur</dt>
                            <dd class="text-lg font-semibold">
                                @if ($umur === null)
                                    -
                                @elseif ($umur >= 12)
                                    {{ intdiv($umur, 12) }} tahun{{ $umur % 12 ? ' ' . ($umur % 12) . ' bulan' : '' }}
                                @else
                                    {{ $umur }} bulan
                                @endif
                            </dd>
                        </div>
                    </dl>

                    @if ($booking->pet->medical_notes)
                        <div class="mt-5 rounded-box border border-warning bg-warning/10 p-4">
                            <p class="text-sm font-semibold">Catatan medis</p>
                            <p class="mt-1 text-lg">{{ $booking->pet->medical_notes }}</p>
                        </div>
                    @endif
                @else
                    <p class="opacity-60">Data hewan tidak ditemukan.</p>
                @endif
            </div>
        </div>

        {{-- Kolom kanan: pemilik dan ubah status --}}
        <div class="space-y-6">

            <div class="rounded-box bg-base-100 p-6 shadow-sm">
                <h3 class="mb-4 text-2xl font-bold text-neutral">Pemilik</h3>
                <dl class="space-y-4">
                    <div>
                        <dt class="text-sm opacity-60">Nama</dt>
                        <dd class="text-lg font-semibold">{{ $booking->user?->name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm opacity-60">Email</dt>
                        <dd class="break-all text-lg font-semibold">{{ $booking->user?->email ?? '-' }}</dd>
                    </div>
                    {{-- TODO: tampilkan nomor telepon + tombol WhatsApp setelah kolom phone ada di tabel users --}}
                </dl>
            </div>

            <div class="rounded-box bg-base-100 p-6 shadow-sm">
                <h3 class="mb-4 text-2xl font-bold text-neutral">Ubah Status</h3>
                <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="select select-lg w-full text-lg">
                        @foreach (\App\Models\Booking::STATUSES as $key => $label)
                            <option value="{{ $key }}" @selected($booking->status === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status') <p class="text-base text-error">{{ $message }}</p> @enderror
                    <button class="btn btn-primary btn-lg w-full">Simpan Status</button>
                </form>
            </div>
        </div>
    </div>
@endsection