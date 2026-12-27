@php
    use Atendwa\SummitTheme\Theme;
    use Filament\Support\Facades\FilamentAsset;
    use Illuminate\Support\Facades\Vite;
@endphp

<link rel="stylesheet" href="{{ FilamentAsset::getStyleHref(Theme::ID, Theme::PACKAGE) }}" data-navigate-track />
<script
    src="{{ FilamentAsset::getScriptSrc(Theme::ID, Theme::PACKAGE) }}"
    @if ($nonce = Vite::cspNonce()) nonce="{{ $nonce }}" @endif
    data-navigate-track
></script>
