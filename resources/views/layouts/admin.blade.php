<!DOCTYPE html>
<html lang="id" data-theme="coco">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon-cat.png') }}">
    <title>@yield('title', 'Admin') - Coco Petshop</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-base-200">
    <div class="drawer lg:drawer-open">
        <input id="admin-drawer" type="checkbox" class="drawer-toggle">

        {{-- Konten --}}
        <div class="drawer-content flex min-w-0 flex-col">
            <div class="navbar bg-base-100 shadow-sm px-4 sm:px-6 lg:hidden">
                <div class="flex-none lg:hidden">
                    <label for="admin-drawer" class="btn btn-square btn-ghost">☰</label>
                </div>
                <h1 class="flex-1 text-xl font-bold sm:text-2xl">@yield('title')</h1>
            </div>

            <main class="min-w-0 p-4 sm:p-6 lg:p-8">
                @if (session('success'))
                    <div id="flash-success" role="alert"
                         class="alert alert-success mb-6 text-base shadow-sm transition-opacity duration-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>

                    <script>
                        setTimeout(() => {
                            const el = document.getElementById('flash-success');
                            if (el) {
                                el.style.opacity = '0';
                                setTimeout(() => el.remove(), 500);
                            }
                        }, 4000);
                    </script>
                @endif

                @yield('content')
            </main>
        </div>

        {{-- Sidebar --}}
        <div class="drawer-side z-40">
            <label for="admin-drawer" class="drawer-overlay"></label>
            <aside class="flex min-h-full w-64 flex-col bg-neutral text-neutral-content">
                {{-- Logo --}}
                <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-center gap-2 px-6 py-6 border-b border-neutral-content/20">
                    <img src="{{ asset('images/logo-coco.png') }}" alt="Logo Coco Petshop" class="h-20 w-auto rounded-lg">
                    <span class="text-sm tracking-wide opacity-80">Panel Admin</span>
                </a>

                <ul class="menu w-full p-3 gap-1 text-base">
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'menu-active' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955a1.126 1.126 0 011.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" /></svg>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'menu-active' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z" /><path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z" /></svg>
                            Kategori
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'menu-active' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" /></svg>
                            Produk
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.services.index') }}" class="{{ request()->routeIs('admin.services.*') ? 'menu-active' : '' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg>
                            Layanan
                        </a>
                    </li>
                    <li>
    <a href="{{ route('admin.bookings.index') }}" class="{{ request()->routeIs('admin.bookings.*') ? 'menu-active' : '' }}">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg>
        Booking
    </a>
</li>
                    <li>
    <a href="{{ route('admin.reports.index') }}" class="{{ request()->routeIs('admin.reports.*') ? 'menu-active' : '' }}">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" /></svg>
        Laporan
    </a>
</li>
                </ul>

                {{-- Profil admin (menempel di dasar sidebar) --}}
                <div class="mt-auto flex items-center gap-3 border-t border-neutral-content/20 px-6 py-5">
                    <div class="avatar avatar-placeholder">
                        <div class="bg-primary text-primary-content w-11 rounded-full">
                            <span class="text-lg font-bold">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                        </div>
                    </div>
                    <div class="leading-tight min-w-0 flex-1">
                        <p class="font-semibold truncate">{{ auth()->user()->name }}</p>
                        <p class="text-sm opacity-60">Administrator</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-ghost btn-sm btn-square" title="Keluar" aria-label="Keluar">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="h-5 w-5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" /></svg>
                        </button>
                    </form>
                </div>
            </aside>
        </div>
    </div>

    {{-- Modal konfirmasi hapus (dipakai semua halaman admin) --}}
    <dialog id="modal-hapus" class="modal">
        <div class="modal-box p-8">
            <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-error/10 text-error">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-9 w-9" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                </svg>
            </div>
            <h3 class="text-center text-2xl font-bold text-neutral">Hapus data ini?</h3>
            <p class="mt-2 text-center text-lg opacity-70">
                <span id="modal-hapus-nama" class="font-semibold"></span> akan dihapus dan tidak bisa dikembalikan.
            </p>
            <div class="mt-8 flex justify-center gap-3">
                <button type="button" class="btn btn-ghost btn-lg" onclick="document.getElementById('modal-hapus').close()">Batal</button>
                <button type="button" id="modal-hapus-ok" class="btn btn-error btn-lg px-8">Ya, Hapus</button>
            </div>
        </div>
        <form method="dialog" class="modal-backdrop"><button>tutup</button></form>
    </dialog>

    <script>
        let formHapus = null;

        function konfirmasiHapus(form, nama) {
            formHapus = form;
            document.getElementById('modal-hapus-nama').textContent = nama;
            document.getElementById('modal-hapus').showModal();
        }

        document.getElementById('modal-hapus-ok').addEventListener('click', () => {
            if (formHapus) formHapus.submit();
        });
    </script>
</body>
</html>