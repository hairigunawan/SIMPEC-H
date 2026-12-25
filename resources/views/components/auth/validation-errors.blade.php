@props(['heading'])

@if ($errors->any())
    <div data-auth-error class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
        <p class="font-semibold">{{ $heading }}</p>
        <ul class="mt-2 list-inside list-disc space-y-1">
            @foreach ($errors->getMessages() as $name => $messages)
                <li id="auth-error-{{ $name }}">{{ implode(' ', $messages) }}</li>
            @endforeach
        </ul>
    </div>
@endif
