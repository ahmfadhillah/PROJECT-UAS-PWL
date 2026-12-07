<!DOCTYPE html>
<html lang="id" data-theme="light" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon-cat.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>@yield('title', 'Coco Petshop Kediri')</title>
</head>

<body class="bg-[#FBF9FC] text-[#3B2D2A] min-h-screen antialiased">
    @include('layouts.navbar')

    @if (session('success'))
        <div id="flash-toast" role="status" class="fixed top-20 right-5 z-50 flex items-center gap-3 rounded-2xl border border-[#EFE3F0] bg-white px-5 py-3.5 text-sm font-semibold text-[#3B2D2A] shadow-lg transition-opacity duration-500">
            <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-success/15 text-success">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
            </span>
            <span>{{ session('success') }}</span>
        </div>
        <script>
            setTimeout(() => {
                const el = document.getElementById('flash-toast');
                if (el) {
                    el.style.opacity = '0';
                    setTimeout(() => el.remove(), 500);
                }
            }, 4000);
        </script>
    @endif

    <main>
        @yield('content')
    </main>

    @include('layouts.footer')
</body>

</html>