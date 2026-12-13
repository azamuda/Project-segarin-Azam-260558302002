<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="SegarIn — Sistem Manajemen Stok Dapur, Pemantau Kedaluwarsa, dan Rekomendasi Resep Anti-Food-Waste Keluarga.">
    <meta name="theme-color" content="#556343">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="SegarIn">
    <meta property="og:title" content="SegarIn — Manajemen Stok Dapur &amp; Kontrol Kedaluwarsa">
    <meta property="og:description" content="Kelola stok bahan dapur lebih teratur, pantau tanggal kedaluwarsa otomatis, dan kurangi pemborosan pangan keluarga bersama SegarIn.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/smart-kitchen-3d.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="SegarIn — Manajemen Stok Dapur &amp; Kontrol Kedaluwarsa">
    <meta name="twitter:description" content="Kelola stok bahan dapur lebih teratur, pantau tanggal kedaluwarsa otomatis, dan kurangi pemborosan pangan keluarga.">
    <meta name="twitter:image" content="{{ asset('images/smart-kitchen-3d.jpg') }}">
    <title>SegarIn — Manajemen Stok Dapur &amp; Kontrol Kedaluwarsa</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700|playfair-display:500,600,700,700i" rel="stylesheet"/>

    @vite(['resources/css/app.css'])
</head>
<body class="min-h-full font-sans antialiased bg-[#F7F3EB] text-[#2C3026] flex flex-col justify-between selection:bg-[#E6EFE6] selection:text-[#39442B]">

    @include('welcome.partials.navbar')

    <main class="flex-1">
        @include('welcome.partials.hero')
        @include('welcome.partials.features-and-gallery')
        @include('welcome.partials.workflow-and-stories')
    </main>

    {{-- ── FOOTER ───────────────────────────────────────────────────────── --}}
    <x-footer />

    <script>
        function toggleMobileMenu() {
            document.getElementById('mobile-menu')?.classList.toggle('hidden');
        }
    </script>
</body>
</html>
