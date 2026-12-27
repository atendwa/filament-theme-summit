<?php

declare(strict_types=1);

namespace Atendwa\SummitTheme;

use Filament\Contracts\Plugin;
use Filament\Panel;

final class Themes
{
    public const string COOKIE = 'filament-theme';

    public const string PREFIX = 'filament-theme-';

    /**
     * @return array<string, Plugin>
     */
    public static function installed(Panel $panel): array
    {
        return array_filter(
            $panel->getPlugins(),
            fn (string $id): bool => str_starts_with($id, self::PREFIX),
            ARRAY_FILTER_USE_KEY,
        );
    }

    public static function current(Panel $panel): ?Plugin
    {
        $themes = self::installed($panel);

        return $themes[self::chosen()] ?? array_values($themes)[0] ?? null;
    }

    public static function chosen(): string
    {
        $choice = app()->isLocal() ? request()->cookie(self::COOKIE) : null;

        return is_string($choice) ? $choice : '';
    }

    public static function canSwitch(Panel $panel): bool
    {
        return app()->isLocal() && count(self::installed($panel)) > 1;
    }

    /**
     * @return array<string, mixed>
     */
    public static function cards(Panel $panel): array
    {
        $themes = array_filter(
            self::installed($panel),
            fn (Plugin $theme): bool => method_exists($theme, 'card'),
        );

        return array_map(fn (Plugin $theme): mixed => $theme->card(), $themes);
    }

    public static function appearanceUrl(?Plugin $theme): ?string
    {
        $url = $theme instanceof Plugin && method_exists($theme, 'appearanceUrl') ? $theme->appearanceUrl() : null;

        return is_string($url) ? $url : null;
    }
}
