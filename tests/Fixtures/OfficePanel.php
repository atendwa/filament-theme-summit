<?php

declare(strict_types=1);

namespace Atendwa\SummitTheme\Tests\Fixtures;

use Atendwa\SummitTheme\SummitThemePlugin;
use Filament\Contracts\Plugin;
use Filament\Http\Middleware\Authenticate;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Override;

final class OfficePanel extends PanelProvider
{
    public static string $environment = 'testing';

    /**
     * @var array<Plugin>|null
     */
    public static ?array $plugins = null;

    public static function reset(): void
    {
        self::$environment = 'testing';
        self::$plugins = null;
    }

    #[Override]
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->login()
            ->default()
            ->id('office')
            ->path('office')
            ->pages([Dashboard::class, SettingsCluster::class])
            ->plugins(self::$plugins ?? [SummitThemePlugin::make()->authorize()])
            ->middleware([EncryptCookies::class, StartSession::class, ShareErrorsFromSession::class])
            ->authMiddleware([Authenticate::class]);
    }
}
