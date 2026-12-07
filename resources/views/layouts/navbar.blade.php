<header class="w-full bg-[#FBF9FC]/95 backdrop-blur-sm sticky top-0 z-30">
    <div class="navbar w-full px-5 sm:px-8 lg:px-12 xl:px-16 py-2.5 lg:py-3 min-h-0">
        {{-- Brand Logo --}}
        <div class="navbar-start">
            <a href="{{ url('/') }}" class="flex items-center gap-2 focus:outline-none">
                <img
                    src="{{ asset('images/logo-coco.png') }}"
                    alt="Coco Petshop Kediri"
                    class="h-9 sm:h-10 lg:h-11 w-auto object-contain"
                >
            </a>
        </div>

        {{-- Desktop Navigation --}}
        <div class="navbar-center hidden lg:flex">
            <ul class="flex items-center gap-10 text-sm sm:text-[15px] font-medium text-[#6A5A56]">
                <li>
                    <a
                        href="{{ url('/') }}"
                        class="py-1 transition-colors {{ request()->is('/') ? "relative inline-block font-semibold text-[#3B2D2A] after:content-[''] after:absolute after:left-1/2 after:-translate-x-1/2 after:-bottom-1.5 after:w-1.5 after:h-1.5 after:rounded-full after:bg-[#C8A2C9]" : 'hover:text-[#3B2D2A]' }}"
                    >
                        Beranda
                    </a>
                </li>
                <li>
                    <a
                        href="{{ route('catalog.index') }}"
                        class="py-1 transition-colors {{ request()->routeIs('catalog.*') ? "relative inline-block font-semibold text-[#3B2D2A] after:content-[''] after:absolute after:left-1/2 after:-translate-x-1/2 after:-bottom-1.5 after:w-1.5 after:h-1.5 after:rounded-full after:bg-[#C8A2C9]" : 'hover:text-[#3B2D2A]' }}"
                    >
                        Katalog Produk
                    </a>
                </li>
                <li>
                    <a
                        href="{{ route('layanan') }}"
                        class="py-1 transition-colors {{ request()->routeIs('layanan', 'booking.create') ? "relative inline-block font-semibold text-[#3B2D2A] after:content-[''] after:absolute after:left-1/2 after:-translate-x-1/2 after:-bottom-1.5 after:w-1.5 after:h-1.5 after:rounded-full after:bg-[#C8A2C9]" : 'hover:text-[#3B2D2A]' }}"
                    >
                        Layanan
                    </a>
                </li>
                <li>
                    <a href="{{ request()->is('/') ? '#kontak' : url('/#kontak') }}" class="py-1 hover:text-[#3B2D2A] transition-colors">
                        Kontak
                    </a>
                </li>
            </ul>
        </div>

        {{-- Auth Actions & Mobile Hamburger (DaisyUI Dropdown) --}}
        <div class="navbar-end gap-2">
            @auth
                @if (auth()->user()->isAdmin())
                    <a
                        href="{{ route('admin.dashboard') }}"
                        class="btn btn-ghost btn-sm sm:btn-md rounded-full text-sm font-semibold text-[#3B2D2A] hover:bg-[#F1E6F2]"
                    >
                        Dashboard
                    </a>
                @endif
                <span class="hidden md:inline text-sm font-semibold text-[#6A5A56] max-w-32 truncate">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="btn btn-sm sm:btn-md rounded-full border-none bg-[#8E6196] hover:bg-[#7A5082] text-white px-5 text-sm font-semibold"
                    >
                        Keluar
                    </button>
                </form>
            @else
                <a
                    href="{{ route('login') }}"
                    class="btn btn-ghost btn-sm sm:btn-md rounded-full text-sm font-semibold text-[#3B2D2A] hover:bg-[#F1E6F2]"
                >
                    Masuk
                </a>
                <a
                    href="{{ route('register') }}"
                    class="hidden sm:inline-flex btn btn-sm sm:btn-md rounded-full border-none bg-[#8E6196] hover:bg-[#7A5082] text-white px-5 text-sm font-semibold"
                >
                    Daftar
                </a>
            @endauth

            {{-- Mobile Menu Button --}}
            <div class="dropdown dropdown-end lg:hidden">
                <div
                    tabindex="0"
                    role="button"
                    aria-label="Buka menu navigasi"
                    class="btn btn-ghost btn-square rounded-xl border border-[#E5D4E7] text-[#3B2D2A] hover:bg-[#F1E6F2]"
                >
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </div>
                <ul
                    tabindex="0"
                    class="menu menu-sm dropdown-content bg-white border border-[#EFE3F0] rounded-2xl z-40 mt-3 w-56 p-3 shadow-lg text-[#3B2D2A] gap-1"
                >
                    <li><a href="{{ url('/') }}" class="rounded-xl {{ request()->is('/') ? 'font-semibold bg-[#F1E6F2]/70' : 'hover:bg-[#F1E6F2]/60' }}">Beranda</a></li>
                    <li><a href="{{ route('catalog.index') }}" class="rounded-xl {{ request()->routeIs('catalog.*') ? 'font-semibold bg-[#F1E6F2]/70' : 'hover:bg-[#F1E6F2]/60' }}">Katalog Produk</a></li>
                    <li><a href="{{ route('layanan') }}" class="rounded-xl {{ request()->routeIs('layanan', 'booking.create') ? 'font-semibold bg-[#F1E6F2]/70' : 'hover:bg-[#F1E6F2]/60' }}">Layanan</a></li>
                    <li><a href="{{ request()->is('/') ? '#kontak' : url('/#kontak') }}" class="rounded-xl hover:bg-[#F1E6F2]/60">Kontak</a></li>
                    @guest
                        <li class="pt-2 mt-1 border-t border-[#EFE3F0]">
                            <a href="{{ route('register') }}" class="btn btn-sm rounded-full border-none bg-[#8E6196] text-white justify-center">
                                Daftar Akun
                            </a>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </div>
</header>
