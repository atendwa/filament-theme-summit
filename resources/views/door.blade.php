@if (isset($code) || \Atendwa\SummitTheme\Theme::PICTURE_ON_LOGIN)
    <div class="sk-scene" aria-hidden="true">
        @include('filament-theme-summit::scene', ['code' => $code ?? null])
    </div>
@endif
