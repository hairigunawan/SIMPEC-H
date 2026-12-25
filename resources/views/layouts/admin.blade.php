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
        $isAdmin = auth()->user()?->peran === \App\Models\User::ROLE_ADMIN;
        $selectedYear = isset($year) ? (int) $year : now()->year;
        $availableYears = isset($yearOptions) ? $yearOptions : range(now()->year, 2000);
        $currentPeriodLabel = isset($periodLabel) ? $periodLabel : 'Periode tahun panen '.$selectedYear;
        $pendingCount = isset($metrics['pending_payments'])
            ? (int) $metrics['pending_payments']
            : \App\Models\Rental::query()
                ->where('status_pembayaran', \App\Models\Rental::PAYMENT_UNPAID)
                ->whereBetween('tanggal_panen', [sprintf('%d-01-01', $selectedYear), sprintf('%d-12-31', $selectedYear)])
                ->count();
    @endphp

    <div data-admin-layout class="admin-layout min-h-screen bg-admin-page lg:grid lg:grid-cols-[16.5rem_minmax(0,1fr)]">
        <div data-sidebar-overlay class="fixed inset-0 z-40 hidden bg-slate-950/35 backdrop-blur-[1px] lg:hidden" aria-hidden="true"></div>
        <x-admin.sidebar :user="auth()->user()" :is-admin="$isAdmin" />

        <div class="flex min-h-screen min-w-0 flex-col bg-admin-page">
            <x-admin.topbar
                :user="auth()->user()"
                :is-admin="$isAdmin"
                :year="$selectedYear"
                :year-options="$availableYears"
                :period-label="$currentPeriodLabel"
                :pending-count="$pendingCount"
            />

            <main id="konten-utama" @class([
                'admin-dashboard min-w-0 flex-1 px-4 sm:px-6 lg:px-8',
                'py-4 lg:py-5 xl:px-8' => request()->routeIs('admin.dashboard'),
                'py-6 lg:py-8 xl:px-10' => ! request()->routeIs('admin.dashboard'),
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

                <div @class(['mb-0' => request()->routeIs('admin.dashboard'),' ' => ! request()->routeIs('admin.dashboard')])>
                    <h1 @class(['mt-1 font-semibold tracking-tight text-admin-ink', 'sr-only' => request()->routeIs('admin.dashboard', 'supervisor.dashboard'), 'text-[26px] sm:text-[30px]' => ! request()->routeIs('admin.dashboard', 'supervisor.dashboard')]) data-admin-page-title>@yield('heading')</h1>
                    @hasSection('description')
                        <p @class(['mt-2 max-w-3xl text-sm leading-6 text-admin-muted', 'sr-only' => request()->routeIs('admin.dashboard', 'supervisor.dashboard')])>@yield('description')</p>
                    @endif
                </div>

                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
