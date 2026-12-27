<?php

declare(strict_types=1);

namespace Atendwa\SummitTheme;

use Carbon\CarbonInterval;
use Filament\Facades\Filament;
use Filament\Panel;
use Illuminate\Contracts\View\View;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

final class ErrorPage
{
    private const array CODES = [401, 403, 404, 419, 429, 503];

    public static function register(Panel $panel): void
    {
        $own = __DIR__ . '/../resources/views';
        $paths = config()->array('view.paths');
        $isFirst = blank(Themes::installed($panel));
        $place = $isFirst || Themes::chosen() === SummitThemePlugin::ID ? 1 : count($paths);

        array_splice($paths, $place, 0, [$own]);

        config()->set('view.paths', array_values(array_unique($paths, SORT_REGULAR)));
    }

    public static function for(HttpExceptionInterface $exception): View
    {
        $code = $exception->getStatusCode();
        $words = self::words($code);
        $panel = self::panel();
        $wait = $exception->getHeaders()['Retry-After'] ?? null;

        return view('filament-theme-summit::error', [
            'code' => (string) $code,
            'panel' => $panel,
            'look' => SummitThemePlugin::get($panel)->look(),
            'title' => __(SummitThemePlugin::ID . "::theme.errors.{$words}.title"),
            'text' => __(SummitThemePlugin::ID . "::theme.errors.{$words}.text"),
            'canRetry' => ($code === 429 || $code >= 500) && request()->isMethod('GET'),
            'wait' => is_numeric($wait) && $wait >= 1 ? CarbonInterval::seconds((int) $wait)->cascade()->forHumans() : null,
        ]);
    }

    private static function panel(): Panel
    {
        $default = Filament::getDefaultPanel();

        return collect([$default, ...Filament::getPanels()])
            ->first(fn (Panel $panel): bool => $panel->hasPlugin(SummitThemePlugin::ID)) ?? $default;
    }

    private static function words(int $code): string
    {
        return match (true) {
            in_array($code, self::CODES, strict: true) => (string) $code,
            $code >= 500 => 'server',
            default => 'request',
        };
    }
}
