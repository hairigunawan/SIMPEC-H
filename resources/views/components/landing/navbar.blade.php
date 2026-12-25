<header class="harvest-nav" data-landing-nav>
    <a class="harvest-brand" href="#beranda" aria-label="SIMPEC-H, ke beranda">
        <img src="{{ asset('images/logo.png') }}" alt="SIMPEC-H">
    </a>
    <button class="harvest-toggle" type="button" aria-label="Menu utama" aria-expanded="false" aria-controls="harvest-panel">
        <span></span><span></span><span></span>
    </button>
    <nav id="harvest-panel" aria-label="Navigasi utama">
        <div class="harvest-links">
            <span data-nav-indicator aria-hidden="true"></span>
            @foreach (['beranda' => 'Beranda', 'tentang' => 'Tentang', 'layanan' => 'Layanan', 'alur' => 'Alur', 'faq' => 'FAQ'] as $id => $label)
                <a href="#{{ $id }}" @if ($loop->first) aria-current="location" @endif>{{ $label }}</a>
            @endforeach
        </div>
        <div class="harvest-actions">
            @guest
                <div class="harvest-login">
                    <button type="button" aria-expanded="false" aria-controls="harvest-roles">
                        Masuk
                        <svg aria-hidden="true" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg>
                    </button>
                    <div id="harvest-roles">
                        <a href="{{ route('login') }}" aria-label="Login Petani">Petani</a>
                        <a href="{{ route('supervisor.login') }}" aria-label="Login Pengawas">Pengawas</a>
                        <a href="{{ route('admin.login') }}" aria-label="Login Admin">Admin</a>
                    </div>
                </div>
                <a class="harvest-cta" href="{{ route('register') }}">
                    Daftar Petani
                    <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M5 19 19 5M6 5h13v13"/></svg>
                </a>
            @else
                <a class="harvest-cta" href="{{ route('dashboard') }}">Dashboard</a>
            @endguest
        </div>
    </nav>
</header>
