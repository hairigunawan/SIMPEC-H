@props(['title', 'description', 'width' => 'max-w-xl'])

<div data-auth-container class="mx-auto {{ $width }} rounded-3xl border-none bg-white/30 backdrop-blur-sm p-6 shadow-sm sm:p-10">
    <div class="flex items-center justify-between gap-4">
        <a data-auth-links aria-label="Kembali ke beranda" href="{{ route('landing') }}" class="text-sm font-medium text-forest hover:underline"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
            </svg>
        </a>
        <x-auth.logo />
        <p class="text-[10px] uppercase sm:text-xs">Akun petani</p>
    </div>
    <h1 data-auth-heading class="mt-5  text-xl font-semibold text-ink sm:text-2xl"><span>{{ $title }}</span></h1>
    <p data-auth-description class="mt-3 text-xs leading-5 text-body">{{ $description }}</p>

    {{ $slot }}
</div>
