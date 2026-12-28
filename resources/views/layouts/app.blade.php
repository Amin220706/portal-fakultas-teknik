<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'Portal resmi Fakultas Teknik — informasi akademik, berita, program studi, fasilitas, dan layanan laboratorium.')">
    <title>@yield('title', $siteName ?? 'Fakultas Teknik') — {{ $siteTagline ?? 'Portal Resmi Fakultas Teknik' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400,0..1,0" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface text-on-surface font-sans antialiased flex flex-col">
    <a href="#konten-utama" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[100] focus:rounded-[8px] focus:bg-accent focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-on-accent">Lompat ke konten utama</a>

    <x-navbar :site-name="$siteName ?? 'Fakultas Teknik'" />

    <main id="konten-utama" class="flex-1">
        @yield('content')
    </main>

    <x-footer
        :site-name="$siteName ?? 'Fakultas Teknik'"
        :site-tagline="$siteTagline ?? 'Portal Resmi Fakultas Teknik'"
        :address="$siteAddress ?? ''"
        :phone="$sitePhone ?? ''"
        :email="$siteEmail ?? ''"
        :links="$siteLinks ?? []"
    />

    @stack('scripts')
</body>
</html>
