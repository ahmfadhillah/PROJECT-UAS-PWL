@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
    {{-- Panel animasi --}}
    <aside class="relative hidden lg:flex flex-col items-center justify-center overflow-hidden bg-gradient-to-br from-[#8E6196] via-[#7A5082] to-[#5b3a66] text-white p-12">
        <div class="blob w-96 h-96 bg-[#FBB003]/25 -top-20 -left-24"></div>
        <div class="blob w-80 h-80 bg-[#C8A2C9]/30 bottom-[-6rem] right-[-5rem]" style="animation-delay:-4s"></div>
        <div class="blob w-48 h-48 bg-[#f0963a]/25 top-1/3 right-10" style="animation-delay:-8s"></div>
        <div id="paws" class="absolute inset-0 pointer-events-none"></div>

        <div class="relative z-10 flex flex-col items-center text-center max-w-md">
            @include('auth._logo')

            <h2 class="text-3xl xl:text-4xl font-extrabold mt-6 anim-up d2">Halo lagi, Pet Lovers!</h2>
            <p class="mt-3 text-white/80 text-lg anim-up d3">
                Masuk untuk booking <span id="typed" class="font-bold text-[#FBB003]"></span><span class="animate-pulse">|</span>
            </p>
        </div>
    </aside>

    {{-- Form --}}
    <main class="flex items-center justify-center px-5 sm:px-8 py-10 relative overflow-hidden">
        <div class="blob lg:hidden absolute -top-24 -right-24 w-72 h-72 rounded-full bg-[#C8A2C9]/30"></div>

        <div class="w-full max-w-md relative">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[#6A5A56] hover:text-[#8E6196] transition-colors anim-up d1 group">
                <svg class="w-4 h-4 transition-transform group-hover:-translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" /></svg>
                Kembali ke Beranda
            </a>

            <img src="{{ asset('images/logo-coco.png') }}" alt="Coco Petshop Kediri" class="h-12 w-auto mt-8 anim-up d1 lg:hidden">

            <h1 class="text-3xl sm:text-4xl font-extrabold mt-6 anim-up d2">Masuk ke Akun</h1>
            <p class="text-[#6A5A56] mt-2 anim-up d2">Selamat datang kembali! Silakan isi data akunmu.</p>

            <form method="POST" action="{{ route('login.store') }}" data-auth-form="login" class="mt-8 space-y-5" novalidate>
                @csrf

                <div class="anim-up d3">
                    <div class="field">
                        <svg class="icon w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder=" " autocomplete="email" required
                            class="w-full h-14 pl-12 pr-4 rounded-2xl bg-white border {{ $errors->has('email') ? 'border-error' : 'border-[#E5D4E7]' }} outline-none focus:border-[#C8A2C9] transition-colors">
                        <label for="email">Alamat Email</label>
                        <span class="bar"></span>
                    </div>
                    <p class="err {{ $errors->has('email') ? 'show' : '' }} text-error text-sm pl-2">{{ $errors->first('email') }}</p>
                </div>

                <div class="anim-up d4">
                    <div class="field">
                        <svg class="icon w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4" /></svg>
                        <input id="password" name="password" type="password" placeholder=" " autocomplete="current-password" required
                            class="w-full h-14 pl-12 pr-12 rounded-2xl bg-white border {{ $errors->has('password') ? 'border-error' : 'border-[#E5D4E7]' }} outline-none focus:border-[#C8A2C9] transition-colors">
                        <label for="password">Kata Sandi</label>
                        @include('auth._pw-toggle')
                        <span class="bar"></span>
                    </div>
                    <p class="err {{ $errors->has('password') ? 'show' : '' }} text-error text-sm pl-2">{{ $errors->first('password') }}</p>
                </div>

                <div class="flex items-center justify-between text-sm anim-up d5">
                    <label class="flex items-center gap-2 cursor-pointer text-[#6A5A56]">
                        <input type="checkbox" name="remember" value="1" class="checkbox checkbox-sm rounded-md checked:bg-[#8E6196] checked:border-[#8E6196] checked:text-white">
                        Ingat saya
                    </label>
                </div>

                <button type="submit"
                    class="btn-auth w-full h-14 rounded-2xl bg-[#8E6196] hover:bg-[#7A5082] text-white font-bold text-base flex items-center justify-center gap-2.5 anim-up d6">
                    <img id="btnSpin" src="{{ asset('images/favicon-cat.png') }}" alt="" class="cat-spin w-6 h-6 hidden" draggable="false">
                    <span id="btnText">Masuk</span>
                    <svg id="btnArrow" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                </button>

                <p class="text-center text-[#6A5A56] anim-up d7">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-bold text-[#8E6196] hover:underline underline-offset-4">Daftar sekarang</a>
                </p>
            </form>
        </div>
    </main>
@endsection
