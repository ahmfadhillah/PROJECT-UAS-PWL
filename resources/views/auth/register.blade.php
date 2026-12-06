@extends('layouts.auth')

@section('title', 'Daftar')

@section('content')
    {{-- Form --}}
    <main class="flex items-center justify-center px-5 sm:px-8 py-10 relative overflow-hidden order-2 lg:order-1">
        <div class="blob lg:hidden absolute -top-24 -left-24 w-72 h-72 rounded-full bg-[#C8A2C9]/30"></div>

        <div class="w-full max-w-md relative">
            <div class="flex items-center justify-between anim-up d1">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[#6A5A56] hover:text-[#8E6196] transition-colors group">
                    <svg class="w-4 h-4 transition-transform group-hover:-translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
                    Kembali ke Beranda
                </a>
                <img src="{{ asset('images/logo-coco.png') }}" alt="Coco Petshop Kediri" class="h-10 w-auto lg:hidden">
            </div>

            <h1 class="text-3xl sm:text-4xl font-extrabold mt-8 anim-up d2">Buat Akun Baru</h1>
            <p class="text-[#6A5A56] mt-2 anim-up d2">Gabung dan nikmati layanan terbaik untuk hewan kesayanganmu.</p>

            {{-- Progres kelengkapan data --}}
            <div class="mt-6 anim-up d3">
                <div class="flex justify-between text-xs font-semibold text-[#9b8a97] mb-2">
                    <span>Kelengkapan data</span><span id="progTxt">0%</span>
                </div>
                <div class="relative h-2 rounded-full bg-[#EFE3F0]">
                    <div id="progBar" class="absolute inset-y-0 left-0 rounded-full bg-gradient-to-r from-[#8E6196] to-[#FBB003]" style="width:0%">
                        <svg id="progPaw" class="absolute right-0 top-1/2 w-5 h-5 text-[#8E6196]" viewBox="0 0 24 24" fill="currentColor"><circle cx="5" cy="9" r="2.3" /><circle cx="9.5" cy="4.8" r="2.3" /><circle cx="14.5" cy="4.8" r="2.3" /><circle cx="19" cy="9" r="2.3" /><path d="M12 10.5c-3.5 0-7 4.5-7 7.5 0 2 1.6 3 3.3 3 1.5 0 2.4-.8 3.7-.8s2.2.8 3.7.8c1.7 0 3.3-1 3.3-3 0-3-3.5-7.5-7-7.5z" /></svg>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('register.store') }}" data-auth-form="register" class="mt-6 space-y-4" novalidate>
                @csrf

                {{-- Nama --}}
                <div class="anim-up d4">
                    <div class="field">
                        <svg class="icon w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" placeholder=" " autocomplete="name" required
                            class="w-full h-14 pl-12 pr-11 rounded-2xl bg-white border {{ $errors->has('name') ? 'border-error' : 'border-[#E5D4E7]' }} outline-none focus:border-[#C8A2C9] transition-colors">
                        <label for="name">Nama Lengkap</label>
                        <svg class="ok w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                        <span class="bar"></span>
                    </div>
                    <p class="err {{ $errors->has('name') ? 'show' : '' }} text-error text-sm pl-2">{{ $errors->first('name') }}</p>
                </div>

                {{-- Email --}}
                <div class="anim-up d5">
                    <div class="field">
                        <svg class="icon w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder=" " autocomplete="email" required
                            class="w-full h-14 pl-12 pr-11 rounded-2xl bg-white border {{ $errors->has('email') ? 'border-error' : 'border-[#E5D4E7]' }} outline-none focus:border-[#C8A2C9] transition-colors">
                        <label for="email">Alamat Email</label>
                        <svg class="ok w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                        <span class="bar"></span>
                    </div>
                    <p class="err {{ $errors->has('email') ? 'show' : '' }} text-error text-sm pl-2">{{ $errors->first('email') }}</p>
                </div>

                {{-- Kata sandi --}}
                <div class="anim-up d6">
                    <div class="field has-toggle">
                        <svg class="icon w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4" /></svg>
                        <input id="password" name="password" type="password" placeholder=" " autocomplete="new-password" required
                            class="w-full h-14 pl-12 pr-20 rounded-2xl bg-white border {{ $errors->has('password') ? 'border-error' : 'border-[#E5D4E7]' }} outline-none focus:border-[#C8A2C9] transition-colors">
                        <label for="password">Kata Sandi</label>
                        <svg class="ok w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                        @include('auth._pw-toggle')
                        <span class="bar"></span>
                    </div>
                    <p class="err {{ $errors->has('password') ? 'show' : '' }} text-error text-sm pl-2">{{ $errors->first('password') }}</p>
                </div>

                {{-- Konfirmasi kata sandi --}}
                <div class="anim-up d7">
                    <div class="field has-toggle">
                        <svg class="icon w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                        <input id="password_confirmation" name="password_confirmation" type="password" placeholder=" " autocomplete="new-password" required
                            class="w-full h-14 pl-12 pr-20 rounded-2xl bg-white border border-[#E5D4E7] outline-none focus:border-[#C8A2C9] transition-colors">
                        <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                        <svg class="ok w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                        @include('auth._pw-toggle')
                        <span class="bar"></span>
                    </div>
                    <p class="err text-error text-sm pl-2"></p>
                </div>

                <button type="submit"
                    class="btn-auth w-full h-14 rounded-2xl bg-[#8E6196] hover:bg-[#7A5082] text-white font-bold text-base flex items-center justify-center gap-2.5 anim-up d8">
                    <img id="btnSpin" src="{{ asset('images/favicon-cat.png') }}" alt="" class="cat-spin w-6 h-6 hidden" draggable="false">
                    <span id="btnText">Daftar Sekarang</span>
                    <svg id="btnArrow" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                </button>

                <p class="text-center text-[#6A5A56] anim-up d8">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-bold text-[#8E6196] hover:underline underline-offset-4">Masuk di sini</a>
                </p>
            </form>
        </div>
    </main>

    {{-- Panel animasi --}}
    <aside class="relative hidden lg:flex flex-col items-center justify-center overflow-hidden bg-gradient-to-bl from-[#8E6196] via-[#7A5082] to-[#5b3a66] text-white p-12 order-1 lg:order-2">
        <div class="blob w-96 h-96 bg-[#FBB003]/25 -top-20 -right-24"></div>
        <div class="blob w-80 h-80 bg-[#C8A2C9]/30 bottom-[-6rem] left-[-5rem]" style="animation-delay:-4s"></div>
        <div class="blob w-48 h-48 bg-[#f0963a]/25 top-1/3 left-10" style="animation-delay:-8s"></div>
        <div id="paws" class="absolute inset-0 pointer-events-none"></div>
        <span class="spark text-2xl" style="top:18%;left:22%">✦</span>
        <span class="spark text-lg" style="top:28%;right:20%;animation-delay:-.8s">✦</span>
        <span class="spark text-xl" style="bottom:24%;left:28%;animation-delay:-1.6s">✦</span>

        <div class="relative z-10 flex flex-col items-center text-center max-w-md">
            @include('auth._logo')

            <h2 class="text-3xl xl:text-4xl font-extrabold mt-6 anim-up d2">Kenalan dulu, yuk!</h2>
            <p class="mt-3 text-white/80 text-lg anim-up d3">Satu akun untuk semua kebutuhan anabul kamu.</p>

            <ul class="mt-8 space-y-3 text-left">
                @foreach ([
                    ['M6 9a3 3 0 100-6 3 3 0 000 6zm0 12a3 3 0 100-6 3 3 0 000 6zM20 4L8.12 15.88M14.47 14.48L20 20M8.12 8.12L12 12', 'Booking grooming & penitipan online', 'd4'],
                    ['M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4', 'Cek katalog pakan & aksesoris', 'd5'],
                    ['M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9', 'Pantau status booking kapan saja', 'd6'],
                ] as [$icon, $text, $delay])
                    <li class="flex items-center gap-3 bg-white/10 backdrop-blur rounded-2xl px-4 py-3 anim-up {{ $delay }}">
                        <span class="grid place-items-center w-10 h-10 rounded-xl bg-white/15 shrink-0">
                            <svg class="w-5 h-5 text-[#FBB003]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}" /></svg>
                        </span>
                        {{ $text }}
                    </li>
                @endforeach
            </ul>
        </div>
    </aside>
@endsection
