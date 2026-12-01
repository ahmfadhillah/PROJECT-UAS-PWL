<!DOCTYPE html>
<html lang="id" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>@yield('title', 'Coco Petshop Kediri')</title>
</head>

<body class="bg-[#FBF9FC] text-[#3B2D2A] min-h-screen antialiased">
    @include('layouts.navbar')
    <main>
        @yield('content')
    </main>
</body>

</html>