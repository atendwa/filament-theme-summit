@php
    use Illuminate\Support\Facades\Vite;
@endphp

<style
    id="sk-look"
    @if ($nonce = Vite::cspNonce()) nonce="{{ $nonce }}" @endif
    @foreach ($look->data() as $name => $value)
        data-{{ $name }}="{{ $value }}"
    @endforeach
>
    {!! $look->css() !!}
</style>
