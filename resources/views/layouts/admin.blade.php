<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f8fafc">
    <title>@yield('title', 'Panel SIMPEC-H')</title>
    @yield('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-admin-page font-sans text-admin-ink antialiased">
    <a class="skip-link" href="#konten-utama">Lewati ke konten utama</a>

    @php
        $isAdmin = auth()->user()?->role === \App\Models\User::ROLE_ADMIN;
        $selectedYear = isset($year) ? (int) $year : now()->year;
        $availableYears = isset($yearOptions) ? $yearOptions : range(now()->year, 2000);
        $currentPeriodLabel = isset($periodLabel) ? $periodLabel : 'Periode tahun panen '.$selectedYear;
        $pendingCount = isset($metrics['pending_payments']) ? (int) $metrics['pending_payments'] : 0;
    @endphp

    <div data-admin-layout class="admin-layout min-h-screen lg:grid lg:grid-cols-[16rem_minmax(0,1fr)]">
        <div data-sidebar-overlay class="fixed inset-0 z-40 hidden bg-slate-950/35 backdrop-blur-[1px] lg:hidden" aria-hidden="true"></div>
        <x-admin.sidebar :user="auth()->user()" :is-admin="$isAdmin" />

        <div class="flex min-h-screen min-w-0 flex-col">
            <x-admin.topbar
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

                <div @class(['mb-3' => request()->routeIs('admin.dashboard'), 'mb-6' => ! request()->routeIs('admin.dashboard')])>
                    <p @class(['text-[11px] font-semibold uppercase tracking-[0.14em] text-admin-blue', 'sr-only' => request()->routeIs('admin.dashboard')])>@yield('eyebrow', 'SIMPEC-H')</p>
                    <h1 @class(['mt-1 font-semibold tracking-tight text-admin-ink', 'sr-only' => request()->routeIs('admin.dashboard'), 'text-2xl sm:text-3xl' => ! request()->routeIs('admin.dashboard')])>@yield('heading')</h1>
                    @hasSection('description')
                        <p @class(['mt-2 max-w-3xl text-sm leading-6 text-admin-muted', 'sr-only' => request()->routeIs('admin.dashboard')])>@yield('description')</p>
                    @endif
                </div>

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
