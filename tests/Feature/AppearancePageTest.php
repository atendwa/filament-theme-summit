<?php

declare(strict_types=1);

use Atendwa\SummitTheme\Font;
use Atendwa\SummitTheme\Look;
use Atendwa\SummitTheme\Pages\AppearancePage;
use Atendwa\SummitTheme\SummitThemePlugin;
use Atendwa\SummitTheme\Tests\Fixtures\SettingsCluster;
use Atendwa\SummitTheme\Tests\Fixtures\User;
use Filament\Actions\Testing\TestAction;
use Livewire\Livewire;

it('saves one look for everyone', function (): void {
    $this->signIn();

    Livewire::test(AppearancePage::class)
        ->set('data.accent', 'custom')
        ->set('data.custom', '#0f766e')
        ->set('data.heading', 'Jost')
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseCount('summit_theme_settings', 1);

    expect(Look::saved('office')?->toArray())->toBe(['accent' => '#0f766e', 'heading' => 'Jost', 'body' => null]);
});

it('shows a choice before it is saved', function (): void {
    $this->signIn();

    Livewire::test(AppearancePage::class)
        ->set('data.accent', 'forest')
        ->assertDispatched('look-changed', css: ':root.fi:root{--h-accent:155;--c-accent:0.1}', data: ['beside' => 'mixed']);

    expect(Look::saved('office'))->toBeNull();
});

it('refuses what is not a colour or a font', function (string $field, string $value): void {
    $this->signIn();

    Livewire::test(AppearancePage::class)
        ->set('data.accent', 'custom')
        ->set($field, $value)
        ->call('save')
        ->assertHasErrors([$field]);

    expect(Look::saved('office'))->toBeNull();
})->with([
    'a colour' => ['data.custom', 'red;}'],
    'an accent' => ['data.accent', '<script>'],
    'a font' => ['data.heading', '<script>'],
]);

it('goes back to the defaults of the panel', function (): void {
    $this->restartWith([SummitThemePlugin::make()->authorize()->accent('plum')->fonts(body: Font::Inter)]);
    $this->signIn();

    (new Look('rose'))->save('office');

    Livewire::test(AppearancePage::class)
        ->assertSet('data.accent', 'rose')
        ->callAction(TestAction::make('reset')->schemaComponent('form-actions', schema: 'content'))
        ->assertSet('data.accent', 'plum')
        ->assertSet('data.body', 'Inter');

    expect(Look::saved('office'))->toBeNull();
});

it('opens only for whom the panel allows', function (bool|Closure|null $condition, bool $isOpen): void {
    $plugin = SummitThemePlugin::make();

    $this->restartWith([$condition === null ? $plugin : $plugin->authorize($condition)]);
    $this->signIn();

    $this->get('/office/appearance')->assertStatus($isOpen ? 200 : 403);
})->with([
    'nobody, when nothing was said' => [null, false],
    'everyone' => [true, true],
    'nobody' => [false, false],
    'somebody by a rule' => [fn (): Closure => fn (User $user): bool => $user->id === 1, true],
    'somebody else by a rule' => [fn (): Closure => fn (User $user): bool => $user->id === 2, false],
]);

it('never opens for a visitor', function (): void {
    $this->get('/office/appearance')->assertRedirect('/office/login');

    expect(SummitThemePlugin::get()->isAuthorized())->toBeFalse();
});

it('refuses to save once access is gone', function (): void {
    $isOpen = true;
    $this->restartWith([
        SummitThemePlugin::make()->authorize(function () use (&$isOpen): bool {
            return $isOpen;
        }),
    ]);
    $this->signIn();

    $page = Livewire::test(AppearancePage::class);
    $isOpen = false;

    $page->call('save')->assertForbidden();
});

it('stands in the menu where the panel puts it', function (): void {
    $this->restartWith([
        SummitThemePlugin::make()
            ->authorize()
            ->slug('look')
            ->navigationSort(7)
            ->navigationLabel('Style')
            ->navigationGroup(fn (): string => 'Settings')
            ->navigationParentItem('System')
            ->navigationIcon('heroicon-o-sun'),
    ]);

    expect(AppearancePage::getSlug())->toBe('look')
        ->and(AppearancePage::getNavigationSort())->toBe(7)
        ->and(AppearancePage::getNavigationLabel())->toBe('Style')
        ->and(AppearancePage::getNavigationGroup())->toBe('Settings')
        ->and(AppearancePage::getNavigationParentItem())->toBe('System')
        ->and(AppearancePage::getNavigationIcon())->toBe('heroicon-o-sun')
        ->and(AppearancePage::shouldRegisterNavigation())->toBeTrue();
});

it('can be left out of the menu', function (): void {
    $this->restartWith([SummitThemePlugin::make()->authorize()->navigation(condition: false)]);

    expect(AppearancePage::shouldRegisterNavigation())->toBeFalse();
});

it('can be part of a cluster', function (): void {
    $this->restartWith([SummitThemePlugin::make()->authorize()->cluster(SettingsCluster::class)]);
    $this->signIn();

    $this->get('/office/settings/appearance')->assertOk();
});
