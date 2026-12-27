@php
    use Atendwa\SummitTheme\Themes;

    $current = Themes::current($panel)?->getId();
@endphp

<div
    class="sk-switch sk-switch-{{ $place }}"
    role="group"
    aria-label="{{ __('filament-theme-summit::theme.switch.title') }}"
>
    <p>{{ __('filament-theme-summit::theme.switch.title') }}</p>

    @foreach (Themes::cards($panel) as $id => $card)
        <button
            type="button"
            aria-pressed="{{ $id === $current ? 'true' : 'false' }}"
            onclick="
                document.cookie = '{{ Themes::COOKIE }}={{ $id }}; path=/; max-age=31536000; samesite=lax';
                location.replace(location.href);
            "
        >
            <i style="background: {{ $card['swatch'] }}"></i>
            <span>
                {{ $card['name'] }}
                <small>{{ $card['description'] }}</small>
            </span>
        </button>
    @endforeach

    @if ($place === 'login')
        <button
            type="button"
            onclick="
                window.dispatchEvent(
                    new CustomEvent('theme-changed', {
                        detail: document.documentElement.classList.contains('dark') ? 'light' : 'dark'
                    })
                )
            "
        >
            {{ __('filament-theme-summit::theme.switch.mode') }}
        </button>
    @endif
</div>
