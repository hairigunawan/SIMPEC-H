<button
    type="submit" data-auth-submit data-auth-button
    {{ $attributes->merge(['class' => 'inline-flex min-h-12 items-center justify-center rounded-full bg-forest px-6 text-sm font-semibold text-white transition hover:bg-forest/90 focus-visible:outline-offset-4']) }}
>
    <span data-submit-label>{{ $slot }}</span>
</button>
