<!DOCTYPE html>
<html lang="id" data-theme="coco">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/favicon-cat.png') }}">
    <title>@yield('title') - Coco Petshop Kediri</title>
    @vite(['resources/css/app.css', 'resources/css/auth.css', 'resources/js/auth.js'])
</head>

<body class="auth-page bg-[#FBF9FC] text-[#3B2D2A] min-h-screen antialiased">
    <div class="min-h-screen grid lg:grid-cols-2">
        @yield('content')
    </div>
</body>

</html>
