@php
    use Filament\Support\Facades\FilamentAsset;

    $dark = $panel->getDarkModeBrandLogo();
    $logo = $panel->getBrandLogo();
    $name = $panel->getBrandName();
    $theme = 'filament-theme-summit';
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="fi">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta name="robots" content="noindex" />
        <title>{{ $title }} - {{ $name }}</title>
        @if ($panel->getFavicon())
            <link rel="icon" href="{{ $panel->getFavicon() }}" />
        @endif

        {!! FilamentAsset::renderStyles() !!}
        {{ $panel->getTheme()->getHtml() }}
        <script>
            const mode = localStorage.getItem('filament:theme:mode') ?? @js($panel->getDefaultThemeMode()->value);
            const isDark = mode === 'dark' || (mode === 'system' && matchMedia('(prefers-color-scheme: dark)').matches);

            document.documentElement.classList.toggle('dark', isDark);
        </script>
        @include("{$theme}::head")
    </head>
    <body class="fi-body">
        @include("{$theme}::look")
        <div class="fi-simple-layout sk-error">
            @include("{$theme}::door")
            <div class="fi-simple-main-ctn">
                <main class="fi-simple-main fi-width-lg">
                    <header class="fi-simple-header">
                        @if (is_string($logo))
                            <img
                                src="{{ $logo }}"
                                alt="{{ $name }}"
                                class="fi-logo fi-logo-light"
                                style="height: 3rem"
                            />
                            @if (is_string($dark))
                                <img
                                    src="{{ $dark }}"
                                    alt="{{ $name }}"
                                    class="fi-logo fi-logo-dark"
                                    style="height: 3rem"
                                />
                            @endif
                        @endif

                        <p class="sk-error-code">{{ __("{$theme}::theme.errors.code", ['code' => $code]) }}</p>
                        <h1 class="fi-simple-header-heading">{{ $title }}</h1>
                        <p class="fi-simple-header-subheading">
                            {{ $text }}
                            @if ($wait)
                                {{ __("{$theme}::theme.errors.wait", ['time' => $wait]) }}
                            @endif
                        </p>
                    </header>
                    <div class="sk-error-actions">
                        @if ($canRetry)
                            <x-filament::button tag="a" :href="url()->full()">
                                {{ __("{$theme}::theme.errors.retry") }}
                            </x-filament::button>
                        @endif

                        <x-filament::button
                            tag="a"
                            :href="url($panel->getPath())"
                            :color="$canRetry ? 'gray' : 'primary'"
                        >
                            {{ __("{$theme}::theme.errors." . ($code === '401' ? 'login' : 'home')) }}
                        </x-filament::button>
                        <x-filament::button color="gray" id="back" onclick="history.back()" hidden>
                            {{ __("{$theme}::theme.errors.back") }}
                        </x-filament::button>
                    </div>
                </main>
            </div>
        </div>
        <script>
            document.getElementById('back').hidden = history.length < 2;
        </script>
    </body>
</html>
