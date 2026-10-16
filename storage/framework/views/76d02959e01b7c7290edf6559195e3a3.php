<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMPEC-H — Penyewaan Combine Harvester Desa Tungkaran</title>
    <meta name="description" content="Sistem Informasi Manajemen Penyewaan Alat Combine Harvester berbasis web terintegrasi Google Distance Matrix API, Payment Gateway Midtrans, dan Notifikasi WhatsApp.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,400..700&family=Plus+Jakarta+Sans:wght@400..800&display=swap" rel="stylesheet">

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

    
    <noscript><style>.reveal{opacity:1!important;transform:none!important}</style></noscript>
</head>
<body class="bg-gray-300 font-sans text-ink antialiased">


<div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden" aria-hidden="true">
  <div class="absolute -top-44 -left-36 size-[560px] animate-drift rounded-full bg-[#c5de8a] opacity-70 blur-[90px] motion-reduce:animate-none"></div>
  <div class="absolute top-[18%] -right-44 size-[620px] animate-drift rounded-full bg-[#f3de8c] opacity-65 blur-[100px] [animation-delay:-6s] motion-reduce:animate-none"></div>
  <div class="absolute bottom-[-8%] left-[22%] size-[560px] animate-drift rounded-full bg-[#9fd9c6] opacity-60 blur-[100px] [animation-delay:-12s] motion-reduce:animate-none"></div>
  <div class="absolute bottom-[30%] -left-28 size-[420px] animate-drift rounded-full bg-[#c9c6f2] opacity-60 blur-[90px] [animation-delay:-3s] motion-reduce:animate-none"></div>
</div>


<svg width="0" height="0" class="absolute" aria-hidden="true" focusable="false" xmlns="http://www.w3.org/2000/svg">
  <symbol id="i-wheat" viewBox="0 0 24 24"><path d="M12 21V8"/><path d="M12 13c-3.2 0-5.2-2-5.2-5.2C10 7.8 12 9.8 12 13Z"/><path d="M12 13c3.2 0 5.2-2 5.2-5.2C14 7.8 12 9.8 12 13Z"/><path d="M12 8c-3.2 0-5.2-2-5.2-5.2C10 2.8 12 4.8 12 8Z"/><path d="M12 8c3.2 0 5.2-2 5.2-5.2C14 2.8 12 4.8 12 8Z"/></symbol>
  <symbol id="i-arrow" viewBox="0 0 24 24"><path d="M4 12h15"/><path d="M13 6l6 6-6 6"/></symbol>
  <symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
  <symbol id="i-close" viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></symbol>
  <symbol id="i-play" viewBox="0 0 24 24"><path d="M9 6.5v11l9-5.5Z"/></symbol>
  <symbol id="i-pin" viewBox="0 0 24 24"><path d="M12 21s-6-5.2-6-10a6 6 0 1 1 12 0c0 4.8-6 10-6 10Z"/><circle cx="12" cy="11" r="2.4"/></symbol>
  <symbol id="i-check" viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"/></symbol>
  <symbol id="i-card" viewBox="0 0 24 24"><rect x="3" y="6" width="18" height="13" rx="2.5"/><path d="M3 10.5h18"/><path d="M7 15h4"/></symbol>
  <symbol id="i-chat" viewBox="0 0 24 24"><path d="M20 14.5a3 3 0 0 1-3 3H9l-4 3.5V7a3 3 0 0 1 3-3h9a3 3 0 0 1 3 3Z"/></symbol>
  <symbol id="i-share" viewBox="0 0 24 24"><circle cx="6" cy="12" r="2.6"/><circle cx="17" cy="6" r="2.6"/><circle cx="17" cy="18" r="2.6"/><path d="M8.4 10.8l6.2-3.6M8.4 13.2l6.2 3.6"/></symbol>
  <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/></symbol>
  <symbol id="i-bell" viewBox="0 0 24 24"><path d="M6 16v-5a6 6 0 1 1 12 0v5l1.8 2.6H4.2Z"/><path d="M10 20.5a2 2 0 0 0 4 0"/></symbol>
  <symbol id="i-phone" viewBox="0 0 24 24"><rect x="7.5" y="3" width="9" height="18" rx="2.4"/><path d="M11 18h2"/></symbol>
  <symbol id="i-menu" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16"/></symbol>
  <symbol id="i-user" viewBox="0 0 24 24"><circle cx="12" cy="8" r="3.6"/><path d="M5 20c.8-4 3.6-6 7-6s6.2 2 7 6"/></symbol>
  <symbol id="i-shield" viewBox="0 0 24 24"><path d="M12 3l7 3v5.5c0 4.4-2.9 8-7 9.5-4.1-1.5-7-5.1-7-9.5V6Z"/><path d="M9 12l2.2 2.2L15.5 10"/></symbol>
</svg>


<header class="sticky top-3 z-[60] px-3 sm:px-6" id="nav">
  <div class="glass relative mx-auto flex max-w-[1180px] items-center justify-between gap-5 rounded-full py-2 pr-2.5 pl-5">
    <a href="#beranda" class="flex items-center" aria-label="SIMPEC-H, ke beranda">
      <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo SIMPEC-H" class="h-9 w-auto">
    </a>

    <nav id="navLinks" aria-label="Navigasi utama"
         class="absolute top-[calc(100%+10px)] right-0 left-0 hidden flex-col items-start gap-4 rounded-3xl px-6 py-5 md:static md:flex md:flex-row md:items-center md:gap-[26px] md:rounded-none md:border-0 md:bg-transparent md:p-0 md:shadow-none md:backdrop-blur-none">
      <a href="#beranda" class="text-[13px] font-semibold text-[#43483c] hover:text-olive">Beranda</a>
      <a href="#layanan" class="text-[13px] font-semibold text-[#43483c] hover:text-olive">Layanan</a>
      <a href="#temuan" class="text-[13px] font-semibold text-[#43483c] hover:text-olive">Temuan</a>
      <a href="#faq" class="text-[13px] font-semibold text-[#43483c] hover:text-olive">FAQ</a>
      <a href="#kontak" class="text-[13px] font-semibold text-[#43483c] hover:text-olive">Kontak</a>
    </nav>

    <div class="flex items-center gap-2.5">
      <a href="#mulai" class="btn hidden sm:inline-flex">Ajukan Sewa <span class="btn-ic"><svg class="ic size-[13px]"><use href="#i-arrow"/></svg></span></a>
      <button type="button" id="burger" aria-label="Buka menu" aria-expanded="false" aria-controls="navLinks"
              class="grid size-10 cursor-pointer place-items-center rounded-full border border-white/70 bg-white/60 text-ink md:hidden">
        <svg class="ic size-5"><use href="#i-menu"/></svg>
      </button>
    </div>
  </div>
</header>

<main>

<section class="relative overflow-x-clip" id="beranda">
  <div class="mx-auto grid min-h-[min(90vh,820px)] max-w-[1180px] grid-cols-1 items-center gap-12 px-6 pt-10 pb-20 lg:grid-cols-[1fr_1.08fr] lg:gap-4 lg:pt-6">

    
    <div class="relative z-[2] text-center lg:text-left">
      <h1 class="reveal mt-5 font-sans text-[clamp(40px,6.2vw,78px)] leading-[1.03] font-bold tracking-[-.02em] text-[#1e2a1c]" style="--d:.08s">Panen lebih cepat.<br>Pengelolaan <span class="text-olive font-sans">lebih pasti.</span></h1>
      <p class="reveal mx-auto mt-5 max-w-[480px] text-[14px] leading-[1.7] text-body lg:mx-0" style="--d:.16s">Sistem informasi manajemen penyewaan <strong>Combine Harvester</strong> milik Desa Tungkaran: pengajuan online, perhitungan per karung, pembayaran digital, dan notifikasi WhatsApp dalam satu platform.</p>

      <div class="reveal mt-7 flex flex-wrap items-center justify-center gap-3 lg:justify-start" style="--d:.24s">
        <a href="#mulai" class="btn">Ajukan Sewa <span class="btn-ic"><svg class="ic size-[10px]"><use href="#i-arrow"/></svg></span></a>
        <button type="button" data-modal-open class="glass inline-flex cursor-pointer items-center gap-2 rounded-full px-5 py-3 text-[13px] font-semibold text-ink transition duration-300 hover:-translate-y-0.5 hover:bg-white/60">Lihat alur layanan</button>
      </div>
    </div>

    
    <div id="heroStage" class="reveal relative mx-auto w-full max-w-[640px]" style="--d:.2s;--x:0;--y:0">
      <div class="relative aspect-[1/0.92]">

        
        <div class="absolute top-[3%] left-1/2 aspect-square w-[94%] -translate-x-1/2 rounded-full border border-white/50"></div>
        <div class="absolute top-[7%] left-1/2 aspect-square w-[78%] -translate-x-1/2 rounded-full border border-white/70 bg-[radial-gradient(circle_at_30%_22%,rgba(255,255,255,.9),rgba(255,255,255,.18)_55%,rgba(255,255,255,.4))] shadow-[0_30px_80px_rgba(41,52,18,.18),inset_0_1px_0_rgba(255,255,255,.9)] backdrop-blur-xl"></div>

        
        <div class="absolute top-[6%] right-[8%] size-14 animate-float rounded-full border border-white/80 bg-[radial-gradient(circle_at_30%_30%,#fff,rgba(197,222,138,.7))] shadow-[0_14px_30px_rgba(41,52,18,.2)] backdrop-blur-md motion-reduce:animate-none" aria-hidden="true"></div>
        <div class="absolute bottom-[22%] left-[-1%] size-9 animate-float rounded-full border border-white/80 bg-[radial-gradient(circle_at_30%_30%,#fff,rgba(243,222,140,.8))] shadow-[0_10px_22px_rgba(41,52,18,.2)] backdrop-blur-md [animation-delay:-3s] motion-reduce:animate-none" aria-hidden="true"></div>

        
        <div class="absolute bottom-[11%] left-[14%] h-[6%] w-[72%] rounded-[50%] bg-[#1b291d]/40 blur-xl" aria-hidden="true"></div>

        
        <div class="absolute inset-x-[-4%] bottom-[9%] animate-float motion-reduce:animate-none">
          <picture>
            <source srcset="<?php echo e(asset('images/combine_3D.png')); ?>" type="image/webp">
            <img src="<?php echo e(asset('images/combine_3D.png')); ?>" alt="Combine Harvester Crown Bimo milik Desa Tungkaran" width="1532" height="1026" fetchpriority="high" decoding="async" draggable="false" class="hero-img h-auto w-full select-none">
          </picture>
        </div>

        
        <div class="parallax absolute top-[4%] left-0 z-[3]" style="--depth:-34">
          <div class="bg-white/30 backdrop-blur-sm flex animate-float items-center gap-2.5 rounded-2xl py-2.5 pr-4 pl-2.5 [animation-delay:-2s] motion-reduce:animate-none">
            <span class="grid size-9 place-items-center rounded-xl bg-olive text-[#f4f2e4]"><svg class="ic size-[18px]"><use href="#i-card"/></svg></span>
            <span><b class="block text-[12px] leading-tight">QRIS &amp; Virtual Account</b><span class="block text-[11px] text-muted">via Midtrans</span></span>
          </div>
        </div>

        <div class="parallax absolute top-[40%] right-[-2%] z-3 hidden sm:block" style="--depth:46">
          <div class="bg-white/30 backdrop-blur-sm flex animate-float items-center gap-2.5 rounded-2xl py-2.5 pr-4 pl-2.5 [animation-delay:-4s] motion-reduce:animate-none">
            <span class="grid size-9 place-items-center rounded-xl bg-[#2f8f5b] text-white" aria-hidden="true"><svg class="ic size-[18px]"><use href="#i-chat"/></svg></span>
            <span><b class="block text-[12px] leading-tight">Notifikasi WhatsApp</b><span class="block text-[11px] text-white">tagihan &amp; bagi hasil</span></span>
          </div>
        </div>

        <div class="parallax absolute bottom-[-4%] left-[1%] z-[3] w-[250px] sm:w-[272px]" style="--depth:-22">
          <aside class="bg-white/30 backdrop-blur-sm rounded-[18px] p-4" aria-label="Contoh tampilan status alat">
            <div class="mb-2.5 flex items-center justify-between text-[10px] font-bold tracking-[.16em] text-[#5f6556] uppercase">
              <span>Status Alat</span>
              <span class="flex items-center gap-1.5 text-olive"><span class="size-[7px] animate-pulse rounded-full bg-[#79b06a]"></span> Pratinjau</span>
            </div>
            <div class="flex gap-2.5 border-t border-black/10 py-2">
              <svg class="ic mt-0.5 size-4 shrink-0 text-olive"><use href="#i-pin"/></svg>
              <div><b class="block text-[12px]">Lokasi terakhir alat</b><span class="block text-[11px] leading-[1.4] text-muted">Blok C — Desa Panggung</span></div>
            </div>
            <div class="flex gap-2.5 border-t border-black/10 pt-2">
              <svg class="ic mt-0.5 size-4 shrink-0 text-olive"><use href="#i-share"/></svg>
              <div><b class="block text-[12px]">Jarak ke lahan berikutnya</b><span class="block text-[11px] leading-[1.4] text-muted">4,2 km · Distance Matrix API</span></div>
            </div>
          </aside>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="px-6 pt-[110px] pb-[66px] text-center">
  <span class="tag">Filosofi Kami</span>
  <p class="mx-auto mt-[26px] max-w-[840px] text-[clamp(19px,2.6vw,29px)] leading-[1.55] font-bold text-body">Di SIMPEC-H, kami bergerak melampaui <em class="font-normal text-olive">“buku catatan manual.”</em> Kami percaya <span class="bg-[linear-gradient(transparent_58%,#e9e3a9_58%)] px-0.5">transparansi hasil panen</span> lahir dari perhitungan per karung yang jujur, distribusi dana yang tercatat, dan informasi yang sampai ke petani tepat waktu.</p>
</section>


<section class="pt-[26px] pb-[84px]">
  <div class="mx-auto flex max-w-[1180px] items-center justify-center gap-3.5 px-6 [mask-image:linear-gradient(90deg,transparent,#000_10%,#000_90%,transparent)]">
    <div class="hidden h-[170px] w-[120px] shrink-0 overflow-hidden rounded-[14px] ring-1 ring-white/70 shadow-[0_18px_40px_rgba(41,52,18,0.18)] opacity-40 lg:block" role="img" aria-label="Hamparan sawah Desa Tungkaran"><svg class="size-full" viewBox="0 0 400 300" preserveAspectRatio="xMidYMid slice"><rect width="400" height="300" fill="#cfd9ae"/><g><rect x="0" y="0" width="130" height="100" fill="#b9cd90"/><rect x="130" y="0" width="140" height="100" fill="#ddc46c"/><rect x="270" y="0" width="130" height="100" fill="#a6c07f"/><rect x="0" y="100" width="100" height="110" fill="#e4d18b"/><rect x="100" y="100" width="170" height="110" fill="#c4d49a"/><rect x="270" y="100" width="130" height="110" fill="#d9c069"/><rect x="0" y="210" width="180" height="90" fill="#a6c07f"/><rect x="180" y="210" width="220" height="90" fill="#b9cd90"/></g><g stroke="#8fa077" stroke-width="3"><path d="M130 0v100M270 0v100M100 100v110M270 100v110M0 100h400M0 210h400M180 210v90"/></g><path d="M0 160Q120 140 220 168T400 150" stroke="#e9e4cf" stroke-width="9" fill="none"/><rect x="300" y="40" width="34" height="22" fill="#f0ead2"/><path d="M296 40l21-14 21 14Z" fill="#b0563f"/></svg></div>
    <div class="hidden h-[220px] w-40 shrink-0 overflow-hidden rounded-[14px] ring-1 ring-white/70 shadow-[0_18px_40px_rgba(41,52,18,0.18)] opacity-80 sm:block" role="img" aria-label="Reel combine harvester memanen padi"><svg class="size-full" viewBox="0 0 400 300" preserveAspectRatio="xMidYMid slice"><defs><linearGradient id="g2a" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#e8c469"/><stop offset="1" stop-color="#c99a3f"/></linearGradient></defs><rect width="400" height="300" fill="url(#g2a)"/><g stroke="#a97f2c" stroke-width="4"><path d="M60 300V190M100 300V180M140 300V196M180 300V184M220 300V192"/></g><g fill="#f0d68a"><ellipse cx="60" cy="182" rx="9" ry="16"/><ellipse cx="100" cy="172" rx="9" ry="16"/><ellipse cx="140" cy="188" rx="9" ry="16"/><ellipse cx="180" cy="176" rx="9" ry="16"/><ellipse cx="220" cy="184" rx="9" ry="16"/></g><g stroke="#22301c" stroke-width="9" fill="none"><circle cx="290" cy="130" r="86"/><path d="M290 44v172M204 130h172M229 69l122 122M351 69L229 191"/></g><rect x="352" y="60" width="60" height="240" fill="#3f5a34"/></svg></div>
    <div class="h-[290px] w-[220px] shrink-0 overflow-hidden rounded-[14px] ring-1 ring-white/70 shadow-[0_18px_40px_rgba(41,52,18,0.18)]" role="img" aria-label="Petani memeriksa aplikasi di ponsel"><svg class="size-full" viewBox="0 0 400 300" preserveAspectRatio="xMidYMid slice"><rect width="400" height="170" fill="#eef4ea"/><rect y="160" width="400" height="140" fill="#d9c069"/><circle cx="330" cy="52" r="30" fill="#f6efd8"/><circle cx="200" cy="140" r="30" fill="#c98d61"/><path d="M172 132q4-28 28-28t28 28l0-8h-56Z" fill="#6d7021"/><path d="M166 136h68q6 5-2 8h-64q-8-3-2-8Z" fill="#565a19"/><path d="M160 300q4-70 40-70t40 70Z" fill="#4c6b3c"/><path d="M228 176q22 6 26 26l-16 6q-8-16-16-20Z" fill="#4c6b3c"/><rect x="240" y="188" width="26" height="44" rx="5" fill="#22301c" transform="rotate(-12 253 210)"/><rect x="244" y="194" width="18" height="30" rx="3" fill="#d4e9e0" transform="rotate(-12 253 210)"/><circle cx="190" cy="144" r="3" fill="#2b2016"/><circle cx="212" cy="144" r="3" fill="#2b2016"/><path d="M192 156q8 6 16 0" stroke="#8a5a3b" stroke-width="3" fill="none" stroke-linecap="round"/></svg></div>
    <div class="hidden h-[220px] w-40 shrink-0 overflow-hidden rounded-[14px] ring-1 ring-white/70 shadow-[0_18px_40px_rgba(41,52,18,0.18)] opacity-80 sm:block" role="img" aria-label="Karung hasil panen tersusun rapi"><svg class="size-full" viewBox="0 0 400 300" preserveAspectRatio="xMidYMid slice"><rect width="400" height="300" fill="#efe6cd"/><path d="M0 250h400v50H0Z" fill="#d8cfae"/><polygon points="60,0 150,0 90,300 20,300" fill="#ffffff" opacity=".22"/><g fill="#f4ecd8" stroke="#d8cfae" stroke-width="3"><path d="M80 250q-8-64 34-64t34 64Z"/><path d="M160 250q-8-64 34-64t34 64Z"/><path d="M240 250q-8-64 34-64t34 64Z"/><path d="M120 186q-8-62 34-62t34 62Z"/><path d="M200 186q-8-62 34-62t34 62Z"/></g><g fill="#d9b45c"><ellipse cx="154" cy="126" rx="20" ry="8"/><ellipse cx="234" cy="126" rx="20" ry="8"/></g><g stroke="#c9b06a" stroke-width="4"><path d="M114 190h40M194 190h40"/></g></svg></div>
    <div class="hidden h-[170px] w-[120px] shrink-0 overflow-hidden rounded-[14px] ring-1 ring-white/70 shadow-[0_18px_40px_rgba(41,52,18,0.18)] opacity-40 lg:block" role="img" aria-label="Suasana desa di Pelaihari"><svg class="size-full" viewBox="0 0 400 300" preserveAspectRatio="xMidYMid slice"><rect width="400" height="180" fill="#eef4ea"/><rect y="170" width="400" height="130" fill="#d9c069"/><polygon points="170,300 230,300 210,170 190,170" fill="#ddd3b2"/><rect x="70" y="140" width="60" height="40" fill="#f0ead2"/><path d="M64 140l36-24 36 24Z" fill="#b0563f"/><rect x="280" y="132" width="56" height="40" fill="#f0ead2"/><path d="M274 132l34-22 34 22Z" fill="#6d7021"/><g><rect x="150" y="140" width="8" height="34" fill="#8a6b3c"/><circle cx="154" cy="126" r="24" fill="#7f9a63"/><rect x="248" y="146" width="8" height="30" fill="#8a6b3c"/><circle cx="252" cy="132" r="20" fill="#8fae74"/></g><circle cx="60" cy="50" r="26" fill="#f6efd8"/></svg></div>
  </div>

  <div class="mt-9 flex justify-center">
    <button type="button" data-modal-open class="inline-flex cursor-pointer items-center gap-3 glass rounded-full py-[9px] pr-2.5 pl-[22px] text-[13px] font-semibold text-ink transition duration-300 hover:-translate-y-0.5 hover:bg-white/60">Lihat alur layanan <span class="grid size-8 place-items-center rounded-full bg-olive text-[#f4f2e4]"><svg class="ic size-3.5"><use href="#i-arrow"/></svg></span></button>
  </div>
</section>


<section class="pt-[30px] pb-[92px]" id="pendekatan">
  <div class="mx-auto grid max-w-[1180px] grid-cols-1 items-center px-6 lg:grid-cols-[minmax(0,470px)_1fr]">
    <div class="relative z-[2] glass-strong rounded-[22px] p-8 lg:mr-[-72px]">
      <h2 class="mt-4 mb-1 font-sans text-[clamp(26px,3vw,36px)] leading-[1.15] font-bold">Cara modern menyewa Combine Harvester</h2>
      <p class="mb-2 text-[12.5px] text-muted">Skema bagi hasil sesuai praktik di lapangan, didigitalisasi ujung ke ujung.</p>

      <div class="mt-[15px] flex items-start gap-3.5 border-t border-black/10 pt-[15px]">
        <svg class="ic mt-0.5 size-[18px] shrink-0 text-olive"><use href="#i-check"/></svg>
        <div>
          <b class="mb-1 block text-sm">Perhitungan per Karung</b>
          <p class="text-[12.5px] leading-[1.6] text-muted">Rp35.000 per karung (acuan 60 kg). Jumlah karung dicatat Pengawas dan diverifikasi petani sebelum tagihan terbit.</p>
        </div>
      </div>
      <div class="mt-[15px] flex items-start gap-3.5 border-t border-black/10 pt-[15px]">
        <svg class="ic mt-0.5 size-[18px] shrink-0 text-olive"><use href="#i-pin"/></svg>
        <div>
          <b class="mb-1 block text-sm">Jarak & Mobilisasi</b>
          <p class="text-[12.5px] leading-[1.6] text-muted">Google Distance Matrix API menampilkan jarak alat ke titik lahan sebagai informasi pendukung. Biaya BBM solar (20–30 liter per lahan) dihitung dan dicatat aktual oleh Pengawas.</p>
        </div>
      </div>
      <div class="mt-[15px] flex items-start gap-3.5 border-t border-black/10 pt-[15px]">
        <svg class="ic mt-0.5 size-[18px] shrink-0 text-olive"><use href="#i-card"/></svg>
        <div>
          <b class="mb-1 block text-sm">Pembayaran Pasca-Panen</b>
          <p class="text-[12.5px] leading-[1.6] text-muted">Midtrans sandbox dengan QRIS & Virtual Account, atau tunai yang dikonfirmasi Pengawas di sistem.</p>
        </div>
      </div>
      <div class="mt-[15px] flex items-start gap-3.5 border-t border-black/10 pt-[15px]">
        <svg class="ic mt-0.5 size-[18px] shrink-0 text-olive"><use href="#i-chat"/></svg>
        <div>
          <b class="mb-1 block text-sm">Notifikasi WhatsApp</b>
          <p class="text-[12.5px] leading-[1.6] text-muted">OTP, persetujuan sewa, invoice, bukti bayar, dan rincian bagi hasil terkirim otomatis melalui antrean Laravel.</p>
        </div>
      </div>

      <a href="#mulai" class="btn mt-[18px]">Ajukan Sewa <span class="btn-ic"><svg class="ic size-[13px]"><use href="#i-arrow"/></svg></span></a>
    </div>

    <?php if (isset($component)) { $__componentOriginalbc843bb087146ea7bf90eaac3fe60783 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbc843bb087146ea7bf90eaac3fe60783 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.photo','data' => ['src' => 'images/alat-pertanian-modern-combine-harvester.jpg','tone' => 'green','alt' => 'Petani dan Combine Harvester di lahan padi','class' => 'h-[320px] rounded-[22px] lg:h-[540px]']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('photo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['src' => 'images/alat-pertanian-modern-combine-harvester.jpg','tone' => 'green','alt' => 'Petani dan Combine Harvester di lahan padi','class' => 'h-[320px] rounded-[22px] lg:h-[540px]']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbc843bb087146ea7bf90eaac3fe60783)): ?>
<?php $attributes = $__attributesOriginalbc843bb087146ea7bf90eaac3fe60783; ?>
<?php unset($__attributesOriginalbc843bb087146ea7bf90eaac3fe60783); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbc843bb087146ea7bf90eaac3fe60783)): ?>
<?php $component = $__componentOriginalbc843bb087146ea7bf90eaac3fe60783; ?>
<?php unset($__componentOriginalbc843bb087146ea7bf90eaac3fe60783); ?>
<?php endif; ?>
  </div>
</section>

<section class="px-6 pt-5 pb-[92px]" id="layanan">
  <div class="mx-auto mb-11 max-w-[760px] text-center">
    <span class="tag">Layanan</span>
    <h2 class="mt-4 font-sans text-[clamp(30px,4.4vw,48px)] leading-[1.1] font-bold">Kelola penyewaan.<br>Tanpa antre, tanpa selisih.</h2>
    <p class="mx-auto mt-4 max-w-[600px] text-sm leading-[1.7] text-muted sm:text-base">Proses sewa alat panen yang praktis, transparan, dan tercatat dari pengajuan hingga pembayaran.</p>
  </div>

  <?php
    $items = [
      [
        'icon' => 'i-user',
        'title' => 'Pengajuan Sewa Online',
        'description' => 'Ajukan sewa dari mana saja, pilih tanggal panen, lalu lengkapi dokumen langsung melalui formulir online.',
        'link' => 'Ajukan sewa online',
      ],
      [
        'icon' => 'i-pin',
        'title' => 'Jadwal dan Lokasi Terukur',
        'description' => 'Lihat jadwal sewa dan informasi jarak alat ke lokasi lahan agar rencana panen lebih mudah disiapkan.',
        'link' => 'Rencanakan jadwal sewa',
      ],
      [
        'icon' => 'i-card',
        'title' => 'Pembayaran Transparan',
        'description' => 'Pantau rincian tagihan dan status pembayaran. Transaksi melalui Midtrans maupun tunai tetap tercatat.',
        'link' => 'Lihat cara pembayaran',
      ],
    ];
  ?>

  <div class="mx-auto grid max-w-[1180px] grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <article class="glass-strong group flex h-full flex-col rounded-[22px] p-6 transition duration-300 hover:-translate-y-1 hover:bg-white/75 hover:shadow-[0_18px_40px_rgba(30,42,28,0.12)] sm:p-7">
        <div class="mb-6 flex items-center justify-between">
          <span class="grid size-12 place-items-center rounded-2xl bg-olive/10 text-olive">
            <svg class="ic size-5" aria-hidden="true"><use href="#<?php echo e($item['icon']); ?>"/></svg>
          </span>
          <span class="text-[11px] font-bold tracking-[.16em] text-muted">0<?php echo e($loop->iteration); ?> / 03</span>
        </div>
        <h3 class="mb-2 text-lg font-bold tracking-[-.02em] text-ink"><?php echo e($item['title']); ?></h3>
        <p class="mb-7 text-sm leading-[1.7] text-body"><?php echo e($item['description']); ?></p>
        <a href="#mulai" class="mt-auto inline-flex w-fit items-center gap-2 text-sm font-semibold text-olive transition-colors hover:text-olive-dark">
          <?php echo e($item['link']); ?>

          <svg class="ic size-4 transition-transform group-hover:translate-x-1" aria-hidden="true"><use href="#i-arrow"/></svg>
        </a>
      </article>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
</section>


<section class="px-6 pt-[30px] pb-[92px] text-center">
  <span class="tag">Aplikasi Web</span>
  <h2 class="mx-auto mt-4 max-w-[640px] font-sans text-[clamp(30px,4.2vw,46px)] leading-[1.12] font-bold">Layanan yang Hidup<br>di Saku Anda.</h2>
  <div class="flex flex-nowrap items-start justify-center gap-3.5 pt-[30px] sm:gap-8 lg:gap-10">
    <div class="glass rounded-[18px] mx-auto bg-[#e9e3a0]/55 translate-z-2]rotate-z-20 p-5 text-left transition duration-300 hover:-translate-y-1 hover:shadow-[0_18px_40px_rgba(30,42,28,0.12)]">
      <svg class="ic size-5 text-[#3d4237] opacity-85"><use href="#i-clock"/></svg>
      <b class="mt-3.5 mb-2 block text-[17px] font-bold">Ucapkan selamat tinggal pada tunggakan tak tercatat.</b>
      <p class="text-[12.5px] leading-[1.65] text-body">SIMPEC-H mencatat setiap transaksi pasca-panen secara digital — pembayaran Midtrans maupun tunai yang dikonfirmasi Pengawas, semuanya tertelusuri.</p>
    </div>
    <div class="glass rounded-[18px] bg-[#a9dcca]/50 p-7 text-left transition duration-300 hover:-translate-y-1 hover:shadow-[0_18px_40px_rgba(30,42,28,0.12)]">
      <svg class="ic size-5 text-[#3d4237] opacity-85"><use href="#i-bell"/></svg>
      <b class="mt-3.5 mb-2 block text-[17px] font-bold">Transparansi untuk petani dan pengelola.</b>
      <p class="text-[12.5px] leading-[1.65] text-body">Rincian karung, tagihan, bukti bayar, dan bagi hasil dana dikirim otomatis ke WhatsApp seluruh pihak terkait pada setiap transaksi.</p>
    </div>
    <div class="glass rounded-[18px] bg-[#c9c6f2]/55 p-7 text-left transition duration-300 hover:-translate-y-1 hover:shadow-[0_18px_40px_rgba(30,42,28,0.12)]">
      <svg class="ic size-5 text-[#3d4237] opacity-85"><use href="#i-phone"/></svg>
      <b class="mt-3.5 mb-2 block text-[17px] font-bold">SIMPEC-H adalah companion panen Anda.</b>
      <p class="text-[12.5px] leading-[1.65] text-body">Pantau jadwal penugasan, jarak tempuh alat, dan status pembayaran dari ponsel mana pun — didukung Laravel 13, MySQL, dan Tailwind CSS.</p>
    </div>
  </div>
</section>


<section class="relative h-[min(560px,80vw)] min-h-[300px]">
  <?php if (isset($component)) { $__componentOriginalbc843bb087146ea7bf90eaac3fe60783 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbc843bb087146ea7bf90eaac3fe60783 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.photo','data' => ['src' => 'images/alur-layanan.jpg','tone' => 'sky','alt' => 'Suasana panen dengan Combine Harvester','class' => 'absolute inset-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('photo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['src' => 'images/alur-layanan.jpg','tone' => 'sky','alt' => 'Suasana panen dengan Combine Harvester','class' => 'absolute inset-0']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbc843bb087146ea7bf90eaac3fe60783)): ?>
<?php $attributes = $__attributesOriginalbc843bb087146ea7bf90eaac3fe60783; ?>
<?php unset($__attributesOriginalbc843bb087146ea7bf90eaac3fe60783); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbc843bb087146ea7bf90eaac3fe60783)): ?>
<?php $component = $__componentOriginalbc843bb087146ea7bf90eaac3fe60783; ?>
<?php unset($__componentOriginalbc843bb087146ea7bf90eaac3fe60783); ?>
<?php endif; ?>
  <button type="button" data-modal-open aria-label="Lihat alur layanan"
          class="absolute top-1/2 left-1/2 z-[2] grid size-20 -translate-x-1/2 -translate-y-1/2 cursor-pointer place-items-center rounded-full border-0 bg-paper/95 text-olive shadow-[0_18px_44px_rgba(0,0,0,0.28)] transition duration-300 hover:scale-105">
    <svg class="ml-1 size-[26px] fill-current stroke-none"><use href="#i-play"/></svg>
  </button>
  <span class="absolute bottom-5 left-6 z-[2] rounded-full bg-[rgba(20,28,18,0.4)] px-3.5 py-[9px] text-[11px] font-bold tracking-[.16em] text-[#f4f2e4] uppercase backdrop-blur-[4px]">Simak alur layanan SIMPEC-H · <?php echo e(count($steps)); ?> tahapan</span>
</section>


<section class="pt-[92px] pb-[66px]" id="temuan">
  <div class="mb-11 px-6 text-center">
    <span class="tag">Temuan Lapangan</span>
    <h2 class="mt-4 font-sans text-[clamp(30px,4vw,44px)] leading-[1.15] font-bold">Masalah Nyata di Desa,<br>Dijawab Sistem</h2>
    <p class="mx-auto mt-3.5 max-w-[460px] text-[13px] leading-[1.7] text-muted">Hasil wawancara dengan pengelola alat dan petani Desa Tungkaran yang menjadi dasar perancangan SIMPEC-H.</p>
  </div>
  <div class="relative mx-auto max-w-[1180px] px-6">
    <div id="tTrack" class="flex snap-x snap-mandatory gap-4 overflow-x-auto pb-[18px] [scrollbar-width:thin] [scrollbar-color:#c9c4ae_transparent]">
      <?php $__currentLoopData = $findings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <article class="flex w-[300px] shrink-0 snap-start flex-col gap-3.5 glass rounded-2xl p-6 transition duration-300 hover:bg-white/60 sm:w-[330px]">
          <span class="text-[11px] font-bold tracking-[.16em] text-olive">TEMUAN 0<?php echo e($loop->iteration); ?></span>
          <b class="text-base leading-[1.35]"><?php echo e($f['title']); ?></b>
          <p class="text-[13px] leading-[1.7] text-body"><?php echo e($f['text']); ?></p>
          <div class="mt-auto rounded-xl border border-white/70 bg-white/55 p-3.5">
            <span class="mb-1 flex items-center gap-1.5 text-[10px] font-bold tracking-[.14em] text-olive uppercase"><svg class="ic size-3"><use href="#i-check"/></svg> Solusi SIMPEC-H</span>
            <p class="text-[12.5px] leading-[1.6] text-body"><?php echo e($f['solution']); ?></p>
          </div>
        </article>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div class="mt-2 flex justify-center gap-2">
      <button type="button" id="tPrev" aria-label="Temuan sebelumnya" class="grid size-10 cursor-pointer place-items-center rounded-full glass text-ink transition duration-300 hover:bg-white/70 hover:text-olive"><svg class="ic size-[15px] rotate-180"><use href="#i-arrow"/></svg></button>
      <button type="button" id="tNext" aria-label="Temuan berikutnya" class="grid size-10 cursor-pointer place-items-center rounded-full glass text-ink transition duration-300 hover:bg-white/70 hover:text-olive"><svg class="ic size-[15px]"><use href="#i-arrow"/></svg></button>
    </div>
  </div>
</section>


<?php
    $tones = [
        'sage'  => 'bg-[#c5de8a]/50',
        'sand'  => 'bg-[#f3de8c]/50',
        'mint'  => 'bg-[#9fd9c6]/50',
        'lilac' => 'bg-[#c9c6f2]/55',
    ];
?>
<section class="px-6 pt-[30px] pb-[92px] text-center" id="tim">
  <span class="tag">Tim Pengelola</span>
  <h2 class="mt-4 font-sans text-[clamp(28px,3.8vw,42px)] leading-[1.15] font-bold">Pengelola profesional,<br>layanan terpercaya</h2>
  <div class="mx-auto mt-[46px] grid max-w-[1180px] grid-cols-2 gap-4 md:grid-cols-4">
    <?php $__currentLoopData = $team; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <div class="group">
        <div class="glass <?php echo e($tones[$m['tone']] ?? ''); ?> grid aspect-[3/3.8] place-items-center rounded-[14px] transition duration-300 group-hover:-translate-y-1.5 group-hover:shadow-[0_20px_44px_rgba(30,42,28,0.16)]">
          <svg class="ic size-14 text-olive/80"><use href="#<?php echo e($m['icon']); ?>"/></svg>
        </div>
        <b class="mt-[13px] block text-[14.5px]"><?php echo e($m['name']); ?></b>
        <span class="text-xs text-muted"><?php echo e($m['role']); ?></span>
      </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
</section>


<section class="px-6 pt-[30px] pb-[100px]" id="faq">
  <div class="mx-auto grid max-w-[1180px] grid-cols-1 items-start gap-10 md:grid-cols-[.9fr_1.1fr] md:gap-16">
    <div>
      <span class="tag">Bantuan</span>
      <h2 class="mt-4 font-sans text-[clamp(30px,3.6vw,44px)] leading-[1.15] font-bold">Pertanyaan yang Sering Diajukan?</h2>
      <p class="mt-4 max-w-[340px] text-[13px] leading-[1.7] text-muted">Ringkasan aturan bisnis penyewaan Combine Harvester Desa Tungkaran sesuai hasil wawancara dengan pengelola alat dan petani.</p>
    </div>
    <div>
      <?php $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div data-acc class="glass group mb-2.5 overflow-hidden rounded-[14px] transition duration-300 [&.open]:bg-white/65 <?php echo e($i === 0 ? 'open' : ''); ?>">
          <h3>
            <button type="button" data-acc-btn id="faq-btn-<?php echo e($i); ?>" aria-controls="faq-panel-<?php echo e($i); ?>" aria-expanded="<?php echo e($i === 0 ? 'true' : 'false'); ?>"
                    class="flex w-full cursor-pointer items-center justify-between gap-4 border-0 bg-transparent px-5 py-[17px] text-left text-[13.5px] font-semibold text-ink">
              <?php echo e($f['q']); ?>

              <span class="grid size-[27px] shrink-0 place-items-center rounded-full border border-white/80 bg-white/50 text-olive transition duration-300 group-[.open]:rotate-45">
                <svg class="ic size-3"><use href="#i-plus"/></svg>
              </span>
            </button>
          </h3>
          <div data-acc-panel id="faq-panel-<?php echo e($i); ?>" role="region" aria-labelledby="faq-btn-<?php echo e($i); ?>" class="max-h-0 overflow-hidden transition-[max-height] duration-[400ms] ease-in-out">
            <p class="px-5 pb-[18px] text-[12.8px] leading-[1.7] text-muted"><?php echo e($f['a']); ?></p>
          </div>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  </div>
</section>


<section class="px-6 pb-[92px]" id="mulai">
  <div class="glass-strong mx-auto grid max-w-[1180px] grid-cols-1 overflow-hidden rounded-[28px] md:grid-cols-2">
    <div class="flex flex-col items-start justify-center gap-[18px] p-[clamp(32px,5vw,72px)]">
      <span class="tag">Mulai</span>
      <h2 class="font-sans text-[clamp(30px,4vw,46px)] leading-[1.1] font-bold">Siap Panen Tanpa Ribet?</h2>
      <p class="max-w-[420px] text-[13.5px] leading-[1.7] text-body">Ajukan permintaan sewa Combine Harvester sekarang — jadwal penugasan, tagihan per karung, dan bagi hasil dana tercatat otomatis serta terkirim ke WhatsApp Anda.</p>
      <button type="button" id="ctaBtn" class="btn">Ajukan Sewa Sekarang <span class="btn-ic"><svg class="ic size-[13px]"><use href="#i-arrow"/></svg></span></button>
    </div>
    <div class="relative min-h-[340px]">
      <?php if (isset($component)) { $__componentOriginalbc843bb087146ea7bf90eaac3fe60783 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbc843bb087146ea7bf90eaac3fe60783 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.photo','data' => ['src' => 'images/cta.jpg','tone' => 'gold','alt' => 'Petani tersenyum saat panen','class' => 'absolute inset-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('photo'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['src' => 'images/cta.jpg','tone' => 'gold','alt' => 'Petani tersenyum saat panen','class' => 'absolute inset-0']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbc843bb087146ea7bf90eaac3fe60783)): ?>
<?php $attributes = $__attributesOriginalbc843bb087146ea7bf90eaac3fe60783; ?>
<?php unset($__attributesOriginalbc843bb087146ea7bf90eaac3fe60783); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbc843bb087146ea7bf90eaac3fe60783)): ?>
<?php $component = $__componentOriginalbc843bb087146ea7bf90eaac3fe60783; ?>
<?php unset($__componentOriginalbc843bb087146ea7bf90eaac3fe60783); ?>
<?php endif; ?>
    </div>
  </div>
</section>
</main>


<footer class="overflow-hidden bg-forest px-6 py-[72px] text-[#cfd6c6]" id="kontak">
  <div class="mx-auto grid max-w-[1180px] grid-cols-2 gap-10 md:grid-cols-[1.2fr_repeat(3,.6fr)]">
    <div class="col-span-2 md:col-span-1">
      <div class="flex items-center gap-2.5 font-sans text-lg font-bold text-[#f0f2e4]">
        <span class="grid place-items-center">
          <a href="#beranda" class="flex items-center" aria-label="SIMPEC-H, ke beranda">
            <img src="<?php echo e(asset('images/logo2.png')); ?>" alt="Logo SIMPEC-H" class="h-9 w-auto">
        </a>
        </span>
      </div>
      <p class="mt-4 max-w-[330px] text-[12.5px] leading-[1.75] text-[#a8b49c]">Sistem informasi manajemen penyewaan Combine Harvester Desa Tungkaran, Kecamatan Pelaihari, Kabupaten Tanah Laut — terintegrasi Google Distance Matrix API, Payment Gateway Midtrans, dan WhatsApp Gateway.</p>
    </div>
    <div>
      <h4 class="mb-4 text-[11px] font-bold tracking-[.16em] text-[#8fa083] uppercase">Jelajahi</h4>
      <a href="#beranda" class="mb-2.5 block text-[13px] text-[#d6ddcb] transition duration-200 hover:translate-x-[3px] hover:text-white">Beranda</a>
      <a href="#layanan" class="mb-2.5 block text-[13px] text-[#d6ddcb] transition duration-200 hover:translate-x-[3px] hover:text-white">Layanan</a>
      <a href="#temuan" class="mb-2.5 block text-[13px] text-[#d6ddcb] transition duration-200 hover:translate-x-[3px] hover:text-white">Temuan</a>
      <a href="#faq" class="mb-2.5 block text-[13px] text-[#d6ddcb] transition duration-200 hover:translate-x-[3px] hover:text-white">FAQ</a>
    </div>
    <div>
      <h4 class="mb-4 text-[11px] font-bold tracking-[.16em] text-[#8fa083] uppercase">Instansi</h4>
      <a href="#pendekatan" class="mb-2.5 block text-[13px] text-[#d6ddcb] transition duration-200 hover:translate-x-[3px] hover:text-white">Tentang SIMPEC-H</a>
      <a href="#tim" class="mb-2.5 block text-[13px] text-[#d6ddcb] transition duration-200 hover:translate-x-[3px] hover:text-white">Pengelola Alat</a>
      <a href="#mulai" class="mb-2.5 block text-[13px] text-[#d6ddcb] transition duration-200 hover:translate-x-[3px] hover:text-white">Pemerintah Desa Tungkaran</a>
      <a href="#faq" class="mb-2.5 block text-[13px] text-[#d6ddcb] transition duration-200 hover:translate-x-[3px] hover:text-white">Bantuan</a>
    </div>
    <div>
      <h4 class="mb-4 text-[11px] font-bold tracking-[.16em] text-[#8fa083] uppercase">Ikuti Kami</h4>
      
      <a href="#kontak" class="mb-2.5 block text-[13px] text-[#d6ddcb] transition duration-200 hover:translate-x-[3px] hover:text-white">Instagram</a>
      <a href="#kontak" class="mb-2.5 block text-[13px] text-[#d6ddcb] transition duration-200 hover:translate-x-[3px] hover:text-white">WhatsApp</a>
      <a href="#kontak" class="mb-2.5 block text-[13px] text-[#d6ddcb] transition duration-200 hover:translate-x-[3px] hover:text-white">Facebook</a>
      <a href="#kontak" class="mb-2.5 block text-[13px] text-[#d6ddcb] transition duration-200 hover:translate-x-[3px] hover:text-white">Email</a>
    </div>
  </div>
  <div class="mx-auto mt-[46px] flex max-w-[1180px] flex-wrap justify-between gap-3 border-t border-white/10 pt-[18px] text-[11.5px] text-[#87957b]">
    <span>© <?php echo e(date('Y')); ?> SIMPEC-H · Seluruh hak cipta.</span>
    <span>Tugas Akhir — Hairi Gunawan (2401301125) · Politeknik Negeri Tanah Laut</span>
  </div>
  <div class="mt-2 -translate-y-[14%] text-center font-sans text-[clamp(90px,17vw,240px)] leading-[.85] font-bold text-white/[0.055] select-none" aria-hidden="true">SIMPEC-H</div>
</footer>


<div id="modalAlur" class="fixed inset-0 z-[100] hidden items-center justify-center p-5" role="dialog" aria-modal="true" aria-labelledby="mTitle">
  <div class="absolute inset-0 bg-[rgba(18,24,15,0.55)] backdrop-blur-[3px]" data-modal-close></div>
  <div class="relative max-h-[86vh] w-full max-w-[660px] glass-strong animate-pop overflow-auto rounded-[22px] bg-white/80 p-8">
    <button type="button" data-modal-close aria-label="Tutup" class="absolute top-3.5 right-3.5 grid size-9 cursor-pointer place-items-center rounded-full border border-white/80 bg-white/70 text-ink transition duration-300 hover:border-olive hover:bg-olive hover:text-[#f4f2e4]"><svg class="ic size-3.5"><use href="#i-close"/></svg></button>
    <span class="tag">Alur Layanan</span>
    <h3 id="mTitle" class="mt-3.5 mb-1.5 font-sans text-[26px]"><?php echo e(count($steps)); ?> tahapan penyewaan alat</h3>
    <p class="text-[12.5px] leading-[1.6] text-muted">Dari pendaftaran petani hingga laporan pendapatan bersih kas Desa Tungkaran — seluruhnya tercatat di SIMPEC-H.</p>
    <ol class="mt-6 mb-1.5 list-none">
      <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $st): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <li class="relative pb-6 pl-[54px] last:pb-0">
          <span class="absolute top-0 left-0 grid size-9 place-items-center rounded-full bg-olive text-[13px] font-bold text-[#f4f2e4]"><?php echo e($i + 1); ?></span>
          <b class="mb-1 block text-sm"><?php echo e($st['title']); ?></b>
          <p class="text-[12.5px] leading-[1.65] text-muted"><?php echo e($st['desc']); ?></p>
        </li>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ol>
  </div>
</div>

<div id="toast" role="status" aria-live="polite"
     class="pointer-events-none fixed bottom-[26px] left-1/2 z-[130] flex max-w-[calc(100vw-40px)] -translate-x-1/2 translate-y-5 items-center gap-[9px] rounded-full bg-forest px-[22px] py-3.5 text-[12.5px] font-semibold text-[#eef2e6] opacity-0 shadow-[0_16px_44px_rgba(0,0,0,0.32)] transition duration-[350ms] [&.show]:translate-y-0 [&.show]:opacity-100">
  <svg class="ic size-[15px] shrink-0 text-[#bcd6a8]"><use href="#i-check"/></svg>
  <span id="toastMsg"></span>
</div>

<script>
(function () {
  var $ = function (sel, ctx) { return (ctx || document).querySelector(sel); };
  var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); };

  /* ----- Menu mobile ----- */
  var burger = $('#burger');
  var navLinks = $('#navLinks');
  function setMenu(open) {
    navLinks.classList.toggle('hidden', !open);
    navLinks.classList.toggle('flex', open);
    burger.setAttribute('aria-expanded', open ? 'true' : 'false');
  }
  burger.addEventListener('click', function () {
    setMenu(burger.getAttribute('aria-expanded') !== 'true');
  });
  $$('a', navLinks).forEach(function (a) {
    a.addEventListener('click', function () { setMenu(false); });
  });

  /* ----- Accordion FAQ (satu terbuka sekali waktu) ----- */
  var accs = $$('[data-acc]');
  function setAcc(acc, open) {
    var panel = $('[data-acc-panel]', acc);
    acc.classList.toggle('open', open);
    $('[data-acc-btn]', acc).setAttribute('aria-expanded', open ? 'true' : 'false');
    panel.style.maxHeight = open ? panel.scrollHeight + 'px' : '0px';
  }
  accs.forEach(function (acc) {
    setAcc(acc, acc.classList.contains('open'));
    $('[data-acc-btn]', acc).addEventListener('click', function () {
      var willOpen = !acc.classList.contains('open');
      accs.forEach(function (other) { setAcc(other, other === acc && willOpen); });
    });
  });
  window.addEventListener('resize', function () {
    accs.forEach(function (acc) {
      if (acc.classList.contains('open')) {
        $('[data-acc-panel]', acc).style.maxHeight = $('[data-acc-panel]', acc).scrollHeight + 'px';
      }
    });
  });

  /* ----- Modal alur layanan ----- */
  var modal = $('#modalAlur');
  var lastFocus = null;
  function openModal() {
    lastFocus = document.activeElement;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
    $('button[data-modal-close]', modal).focus();
  }
  function closeModal() {
    if (modal.classList.contains('hidden')) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
    if (lastFocus) lastFocus.focus();
  }
  $$('[data-modal-open]').forEach(function (b) { b.addEventListener('click', openModal); });
  $$('[data-modal-close]').forEach(function (b) { b.addEventListener('click', closeModal); });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { closeModal(); setMenu(false); }
  });

  /* ----- Toast ----- */
  var toast = $('#toast');
  var toastMsg = $('#toastMsg');
  var toastTimer = null;
  function showToast(msg) {
    toastMsg.textContent = msg;
    toast.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { toast.classList.remove('show'); }, 3600);
  }
  $('#ctaBtn').addEventListener('click', function () {
    showToast('Demo landing — pendaftaran petani (NIK + OTP WhatsApp) tersedia di dalam sistem SIMPEC-H.');
  });

  /* ----- Slider temuan ----- */
  var track = $('#tTrack');
  function slide(dir) {
    var card = track.firstElementChild;
    var step = card ? card.offsetWidth + 16 : 350;
    track.scrollBy({ left: dir * step, behavior: 'smooth' });
  }
  $('#tNext').addEventListener('click', function () { slide(1); });
  $('#tPrev').addEventListener('click', function () { slide(-1); });

  /* ----- Tilt 3D & parallax hero (hanya perangkat dengan kursor) ----- */
  var hero = $('#beranda');
  var stage = $('#heroStage');
  var canTilt = window.matchMedia('(hover: hover) and (pointer: fine)').matches &&
                !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (hero && stage && canTilt) {
    var raf = null, px = 0, py = 0;
    function applyTilt() {
      stage.style.setProperty('--x', px.toFixed(3));
      stage.style.setProperty('--y', py.toFixed(3));
      raf = null;
    }
    hero.addEventListener('pointermove', function (e) {
      px = e.clientX / window.innerWidth - 0.5;
      py = (e.clientY - hero.getBoundingClientRect().top) / hero.offsetHeight - 0.5;
      if (!raf) raf = requestAnimationFrame(applyTilt);
    });
    hero.addEventListener('pointerleave', function () {
      px = 0; py = 0;
      if (!raf) raf = requestAnimationFrame(applyTilt);
    });
  }

  /* ----- Reveal on scroll ----- */
  var reveals = $$('.reveal');
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
      });
    }, { threshold: 0.12 });
    reveals.forEach(function (el) { io.observe(el); });
  } else {
    reveals.forEach(function (el) { el.classList.add('in'); });
  }
})();
</script>
</body>
</html>
<?php /**PATH C:\Users\MyBook Hype\SIMPEC-H\resources\views/landing.blade.php ENDPATH**/ ?>