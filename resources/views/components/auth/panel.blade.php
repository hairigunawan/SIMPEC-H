@props(['title', 'description', 'width' => 'max-w-xl'])

<div class="mx-auto {{ $width }} rounded-3xl border border-line bg-white p-6 shadow-sm sm:p-10">
    <a href="{{ route('landing') }}" class="text-sm font-medium text-forest hover:underline">Kembali ke beranda</a>
    <p class="text-xs uppercase">Akun petani</p>
    <h1 class="mt-2 text-3xl font-semibold text-ink sm:text-4xl">{{ $title }}</h1>
    <p class="mt-3 text-sm leading-6 text-body">{{ $description }}</p>

    {{ $slot }}
</div>
