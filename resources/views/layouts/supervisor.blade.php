<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f4f6f2">
    <title>@yield('title', 'Panel Pengawas — SIMPEC-H')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @yield('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sidebar min-h-screen bg-sup-page text-sup-ink antialiased">
    <a class="skip-link" href="#konten-utama">Lewati ke konten utama</a>

    @php
        $currentLabel = match (true) {
            request()->routeIs('supervisor.regions.index') => 'Sebaran Lahan',
            request()->routeIs('supervisor.harvests.index') => 'Pemanenan',
            request()->routeIs('supervisor.harvests.schedule') => 'Jadwal',
            request()->routeIs('supervisor.finance.*') => 'Keuangan',
            request()->routeIs('supervisor.machines.*') => 'Alat',
            request()->routeIs('supervisor.staff.*') => 'Staf Alat',
            request()->routeIs('supervisor.payments.*') => 'Verifikasi Pembayaran',
            default => 'Ringkasan',
        };
        $isDashboard = request()->routeIs('supervisor.dashboard');
    @endphp

    <div data-admin-layout class="admin-layout supervisor-layout min-h-screen bg-sup-page lg:grid lg:grid-cols-[16.5rem_minmax(0,1fr)]">
        <div data-sidebar-overlay class="fixed inset-0 z-40 hidden bg-sup-ink/40 backdrop-blur-[1px] lg:hidden" aria-hidden="true"></div>
        <x-admin.sidebar
            :user="auth()->user()"
            :is-admin="false"
            :pending-harvest-count="(int) ($pendingHarvestCount ?? 0)"
        />

        <div class="flex min-h-screen min-w-0 flex-col bg-sup-page">
            <x-supervisor.topbar
                :user="auth()->user()"
                :pending-count="(int) ($pendingCount ?? 0)"
                :pending-harvest-count="(int) ($pendingHarvestCount ?? 0)"
                :current-label="$currentLabel"
            />

            <main id="konten-utama" class="min-w-0 flex-1">
                <div class="mx-auto w-full max-w-[88rem] px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                    @if (session('status'))
                        <div role="status" class="mb-6 flex items-start gap-3 rounded-sup-card border border-sup-line border-l-4 border-l-sup-primary bg-sup-primary-soft/60 px-4 py-3.5 text-sm text-sup-ink shadow-sm sm:px-5">
                            <svg class="mt-0.5 size-5 shrink-0 text-sup-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>
                            <p class="leading-6">{{ session('status') }}</p>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div role="alert" class="mb-6 rounded-sup-card border border-red-200 border-l-4 border-l-red-500 bg-red-50 px-4 py-3.5 text-sm text-red-900 shadow-sm sm:px-5">
                            <p class="font-semibold">Periksa kembali data yang dimasukkan.</p>
                            <ul class="mt-2 list-inside list-disc space-y-1 leading-6">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div @class(['flex flex-wrap items-start justify-between gap-4', 'mb-6' => ! $isDashboard])>
                        <div class="min-w-0 max-w-3xl">
                            <h1 @class(['font-semibold tracking-tight text-sup-ink', 'sr-only' => $isDashboard, 'text-[26px] leading-tight sm:text-3xl' => ! $isDashboard]) data-admin-page-title>@yield('heading')</h1>
                            @hasSection('description')
                                <p @class(['mt-2 text-sm leading-6 text-sup-muted', 'sr-only' => $isDashboard])>@yield('description')</p>
                            @endif
                        </div>
                        @hasSection('actions')
                            <div class="flex flex-wrap items-center gap-2">
                                @yield('actions')
                            </div>
                        @endif
                    </div>

                    @yield('content')
                </div>
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
