<?php

declare(strict_types=1);

use Atendwa\SummitTheme\ErrorPage;
use Atendwa\SummitTheme\Look;
use Atendwa\SummitTheme\SummitThemePlugin;
use Atendwa\SummitTheme\Tests\Fixtures\OtherTheme;
use Filament\Contracts\Plugin;
use Filament\Panel;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpKernel\Exception\HttpException;

it('leaves the error pages of the application alone, unless asked', function (): void {
    $this->get('/no-such-page')->assertNotFound()->assertDontSee('sk-error');
});

it('shows an error in the look of the panel, with its own words', function (): void {
    $this->restartWith([SummitThemePlugin::make()->errorPages()]);

    (new Look('forest'))->save('office');
    Route::get('trouble', fn () => abort(403, 'secret detail'));

    $this->get('/trouble')
        ->assertForbidden()
        ->assertSee('summit.css')
        ->assertSee('--h-accent:155')
        ->assertSee('This page is not open to you')
        ->assertDontSee('secret detail');
});

it('has words and a drawing for every code', function (int $code, string $title): void {
    $html = ErrorPage::for(new HttpException($code))->render();

    expect($html)->toContain($title)->toContain('<svg')
        ->and(strip_tags($html))->toMatch('/' . implode('\s*', mb_str_split((string) $code)) . '/');
})->with([
    [401, 'Please sign in'],
    [404, 'This page does not exist'],
    [418, 'This did not work'],
    [419, 'This page was open too long'],
    [502, 'Something broke on our side'],
    [503, 'We will be right back'],
]);

it('says how long to wait', function (?string $header, bool $isShown): void {
    $this->restartWith([SummitThemePlugin::make()->errorPages()]);

    Route::get('busy', fn () => abort(429, headers: array_filter(['Retry-After' => $header])));

    $response = $this->get('/busy')->assertTooManyRequests();

    $isShown ? $response->assertSee('Try again in 1 minute 30 seconds.') : $response->assertDontSee('Try again in');
})->with([['90', true], ['soon', false], [null, false]]);

it('still shows an error page when the database is gone', function (): void {
    $this->restartWith([SummitThemePlugin::make()->errorPages()]);

    Schema::drop('summit_theme_settings');
    Route::get('broken', fn (): never => throw new RuntimeException('secret detail'));

    $this->get('/broken')
        ->assertInternalServerError()
        ->assertSee('Something broke on our side')
        ->assertDontSee('secret detail')
        ->assertSee('summit.css');
});

it('answers a program in JSON, without a page', function (): void {
    $this->restartWith([SummitThemePlugin::make()->errorPages()]);

    $this->getJson('/no-such-page')->assertNotFound()->assertHeader('content-type', 'application/json');
});

it('comes right after the pages of the application, and gives way to the theme a developer chose', function (array $others, string $chosen, int $place): void {
    request()->cookies->set('filament-theme', $chosen);
    app()->detectEnvironment(fn (): string => 'local');
    config(['view.paths' => ['app', 'other']]);

    ErrorPage::register(Panel::make()->id('shop')->plugins(array_filter($others, fn (mixed $other): bool => $other instanceof Plugin)));

    $paths = array_map(fn (mixed $path): string|false => is_string($path) ? realpath($path) : false, config()->array('view.paths'));

    expect(array_search(dirname(__DIR__, 2) . '/resources/views', $paths, strict: true))->toBe($place);
})->with([
    'the only theme' => [[], '', 1],
    'the second theme' => [[new OtherTheme], '', 2],
    'the second theme, chosen' => [[new OtherTheme], 'filament-theme-summit', 1],
]);
