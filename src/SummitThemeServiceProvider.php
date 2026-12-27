<?php

declare(strict_types=1);

namespace Atendwa\SummitTheme;

use Filament\Support\Assets\Css;
use Filament\Support\Assets\Font as FontAsset;
use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;
use Illuminate\Support\ServiceProvider;

final class SummitThemeServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $resources = __DIR__ . '/../resources';

        $this->loadViewsFrom("{$resources}/views", SummitThemePlugin::ID);
        $this->loadTranslationsFrom("{$resources}/lang", SummitThemePlugin::ID);
        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');

        $this->publishes(["{$resources}/lang" => lang_path('vendor/' . SummitThemePlugin::ID)], SummitThemePlugin::ID . '-translations');

        FilamentAsset::register([
            Css::make(Theme::ID, "{$resources}/dist/theme.css")->loadedOnRequest(),
            Js::make(Theme::ID, "{$resources}/dist/theme.js")->loadedOnRequest(),
            FontAsset::make('fonts', "{$resources}/fonts"),
        ], Theme::PACKAGE);
    }
}
