<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f6f6f3">
    <title>@yield('title', 'Panel SIMPEC-H')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    @yield('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-admin-canvas font-sidebar text-admin-ink antialiased">
    <a class="skip-link" href="#konten-utama">Lewati ke konten utama</a>

    @php
        $currentLabel = match (true) {
            request()->routeIs('supervisor.harvests.index') => 'Pemanenan',
            request()->routeIs('supervisor.harvests.schedule') => 'Jadwal',
            request()->routeIs('supervisor.finance.*') => 'Keuangan',
            request()->routeIs('supervisor.machines.*') => 'Alat',
            request()->routeIs('supervisor.staff.*') => 'Staf Alat',
            request()->routeIs('supervisor.payments.*') => 'Verifikasi Pembayaran',
            default => 'Ringkasan',
        };
    @endphp

    <div data-admin-layout class="admin-layout min-h-screen bg-admin-page lg:grid lg:grid-cols-[16.5rem_minmax(0,1fr)]">
        <div data-sidebar-overlay class="fixed inset-0 z-40 hidden bg-slate-950/35 backdrop-blur-[1px] lg:hidden" aria-hidden="true"></div>
        <x-admin.sidebar
            :user="auth()->user()"
            :is-admin="false"
            :pending-harvest-count="(int) ($pendingHarvestCount ?? 0)"
        />

        <div class="flex min-h-screen min-w-0 flex-col bg-admin-page">
            <x-supervisor.topbar
                :user="auth()->user()"
                :pending-count="(int) ($pendingCount ?? 0)"
                :current-label="$currentLabel"
            />

            <main id="konten-utama" @class([
                'admin-dashboard min-w-0 flex-1 px-4 sm:px-6 lg:px-8',
                'py-4 lg:py-5 xl:px-8' => request()->routeIs('supervisor.dashboard'),
                'py-6 lg:py-8 xl:px-10' => ! request()->routeIs('supervisor.dashboard'),
            ])>
                @if (session('status'))
                    <div role="status" class="mb-6 rounded-admin-control border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-900">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="mb-6 rounded-admin-control border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-900">
                        <p class="font-semibold">Periksa kembali data yang dimasukkan.</p>
                        <ul class="mt-2 list-inside list-disc">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <h1 @class(['mt-1 font-semibold tracking-tight text-admin-ink', 'sr-only' => request()->routeIs('supervisor.dashboard'), 'text-[26px] sm:text-[30px]' => ! request()->routeIs('supervisor.dashboard')]) data-admin-page-title>@yield('heading')</h1>
                    @hasSection('description')
                        <p @class(['mt-2 max-w-3xl text-sm leading-6 text-admin-muted', 'sr-only' => request()->routeIs('supervisor.dashboard')])>@yield('description')</p>
                    @endif
                </div>

                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
