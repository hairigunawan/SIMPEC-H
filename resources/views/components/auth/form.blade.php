@props(['action'])

<form action="{{ $action }}" method="POST" {{ $attributes }}>
    @csrf
    {{ $slot }}
</form>
