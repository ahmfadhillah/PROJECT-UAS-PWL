<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') - Admin Panel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800">
    <div class="flex min-h-screen">

        <aside class="w-64 bg-slate-900 text-slate-200 flex flex-col">
            <div class="px-6 py-5 text-xl font-bold text-white border-b border-slate-700">
                Admin Panel
            </div>
            <nav class="flex-1 px-3 py-4 space-y-1">
                <a href="{{ route('admin.dashboard') }}"
                   class="block rounded-lg px-3 py-2 hover:bg-slate-800 {{ request()->routeIs('admin.dashboard') ? 'bg-slate-800 font-medium text-white' : '' }}">Dashboard</a>
                <a href="{{ route('admin.categories.index') }}"
                   class="block rounded-lg px-3 py-2 hover:bg-slate-800 {{ request()->routeIs('admin.categories.*') ? 'bg-slate-800 font-medium text-white' : '' }}">Kategori</a>
                <a href="{{ route('admin.products.index') }}"
                   class="block rounded-lg px-3 py-2 hover:bg-slate-800 {{ request()->routeIs('admin.products.*') ? 'bg-slate-800 font-medium text-white' : '' }}">Produk</a>
                <a href="{{ route('admin.services.index') }}"
                   class="block rounded-lg px-3 py-2 hover:bg-slate-800 {{ request()->routeIs('admin.services.*') ? 'bg-slate-800 font-medium text-white' : '' }}">Layanan</a>
                <a href="#" class="block rounded-lg px-3 py-2 hover:bg-slate-800">Booking</a>
                <a href="#" class="block rounded-lg px-3 py-2 hover:bg-slate-800">Laporan</a>
            </nav>
        </aside>

        <div class="flex-1 flex flex-col">
            <header class="bg-white shadow-sm px-8 py-4 flex items-center justify-between">
                <h1 class="text-xl font-semibold">@yield('title')</h1>
                <span class="text-sm text-gray-500">Halo, Admin</span>
            </header>

            <main class="flex-1 p-8">
                @if (session('success'))
                    <div class="mb-6 rounded-lg bg-emerald-100 px-4 py-3 text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>