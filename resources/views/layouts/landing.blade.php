<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f7f9f8">
    <meta name="description" content="SIMPEC-H membantu petani Desa Tungkaran dan wilayah layanan mengajukan sewa Combine Harvester, memantau pembayaran, dan melihat bagi hasil secara transparan.">
    <title>@yield('title', 'SIMPEC-H — Penyewaan Combine Harvester Desa Tungkaran')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="cursor-all-scroll min-h-screen backdrop-blur-sm bg-white font-sans text-ink antialiased">
    <a class="skip-link" href="#konten-utama">Lewati ke konten utama</a>

    @sectionMissing('hide-navigation')
    <header class="absolute inset-x-0 top-0 z-40 px-4 pt-4 sm:px-8 lg:px-12">
        <div class="mx-auto bg-white/10 pr-8 pl-8 pt-3 pb-3  rounded-4 rounded-full backdrop-blur-sm flex max-w-[1440px] items-center justify-between gap-6">
            <a href="#beranda" aria-label="SIMPEC-H, ke beranda">
                <img src="{{ asset('images/logo2.png') }}" alt="Logo SIMPEC-H" class="h-10 w-auto">
            </a>

            <nav id="site-navigation" data-open="false" class="site-navigation" aria-label="Navigasi utama">
                <a href="#beranda">Beranda</a>
                <a href="#tentang">Tentang</a>
                <a href="#layanan">Layanan</a>
                <a href="#alur">Alur</a>
                <a href="#faq">FAQ</a>
                @guest
                    <a href="{{ route('login') }}" class="md:hidden">Login Petani</a>
                    <a href="{{ route('supervisor.login') }}" class="md:hidden">Login Pengawas</a>
                    <a href="{{ route('admin.login') }}" class="md:hidden">Login Admin</a>
                @else
                    <a href="{{ route('dashboard') }}" class="md:hidden">Dashboard</a>
                @endguest
            </nav>

            <div class="flex items-center gap-3">
                <div class="z-20 hidden items-center gap-2 md:flex">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex min-h-11 items-center justify-center whitespace-nowrap rounded-full bg-white px-5 text-sm font-medium text-forest transition-colors hover:bg-mist focus-visible:outline-offset-4">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center justify-center whitespace-nowrap rounded-full border border-white/70 bg-white/10 px-5 text-sm font-medium text-white transition-colors hover:bg-white/20 focus-visible:outline-white focus-visible:outline-offset-4">Masuk</a>
                        <a href="{{ route('supervisor.login') }}" class="inline-flex min-h-11 items-center justify-center whitespace-nowrap rounded-full border border-white/70 bg-white/10 px-5 text-sm font-medium text-white transition-colors hover:bg-white/20 focus-visible:outline-white focus-visible:outline-offset-4">Login Pengawas</a>
                        <a href="{{ route('register') }}" class="inline-flex min-h-11 items-center justify-center whitespace-nowrap rounded-full border border-white/70 bg-white/10 px-5 text-sm font-medium text-white transition-colors hover:bg-white/20 focus-visible:outline-white focus-visible:outline-offset-4">Daftar Petani</a>
                    @endauth
                </div>
                <button id="menu-toggle" type="button" class="grid size-11 place-items-center rounded-full border border-white/40 text-white md:hidden" aria-label="Buka menu" aria-expanded="false" aria-controls="site-navigation">
                    <svg aria-hidden="true" class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round">
                        <path d="M4 7h16M4 12h16M4 17h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </header>
    @endif

    <main id="konten-utama">
        @yield('content')
    </main>
</body>
</html>
