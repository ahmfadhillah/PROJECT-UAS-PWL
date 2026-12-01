<!DOCTYPE html>
<html lang="id" data-theme="coco">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Coco Petshop</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-base-200">
    <div class="drawer lg:drawer-open">
        <input id="admin-drawer" type="checkbox" class="drawer-toggle">

        {{-- Konten --}}
        <div class="drawer-content flex flex-col">
            <div class="navbar bg-base-100 shadow-sm px-6">
                <div class="flex-none lg:hidden">
                    <label for="admin-drawer" class="btn btn-square btn-ghost">☰</label>
                </div>
                <h1 class="flex-1 text-xl font-semibold">@yield('title')</h1>
                <span class="text-sm opacity-60">Halo, Admin</span>
            </div>

            <main class="p-6 lg:p-8">
                @if (session('success'))
                    <div role="alert" class="alert alert-success mb-6">
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>

        {{-- Sidebar --}}
        <div class="drawer-side">
            <label for="admin-drawer" class="drawer-overlay"></label>
            <aside class="min-h-full w-64 bg-neutral text-neutral-content">
                <div class="px-6 py-5 text-xl font-bold border-b border-neutral-content/20">
                    Coco Petshop
                </div>
                <ul class="menu w-full p-3 gap-1 text-base">
                    <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'menu-active' : '' }}">Dashboard</a></li>
                    <li><a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'menu-active' : '' }}">Kategori</a></li>
                    <li><a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'menu-active' : '' }}">Produk</a></li>
                    <li><a href="{{ route('admin.services.index') }}" class="{{ request()->routeIs('admin.services.*') ? 'menu-active' : '' }}">Layanan</a></li>
                    <li><a href="#">Booking</a></li>
                    <li><a href="#">Laporan</a></li>
                </ul>
            </aside>
        </div>
    </div>
</body>
</html>