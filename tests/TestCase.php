<?php

declare(strict_types=1);

namespace Atendwa\SummitTheme\Tests;

use Atendwa\SummitTheme\SummitThemeServiceProvider;
use Atendwa\SummitTheme\Tests\Fixtures\OfficePanel;
use Atendwa\SummitTheme\Tests\Fixtures\User;
use BladeUI\Heroicons\BladeHeroiconsServiceProvider;
use BladeUI\Icons\BladeIconsServiceProvider;
use Filament\Actions\ActionsServiceProvider;
use Filament\Contracts\Plugin;
use Filament\Facades\Filament;
use Filament\FilamentServiceProvider;
use Filament\Forms\FormsServiceProvider;
use Filament\Infolists\InfolistsServiceProvider;
use Filament\Notifications\NotificationsServiceProvider;
use Filament\Panel;
use Filament\Schemas\SchemasServiceProvider;
use Filament\Support\SupportServiceProvider;
use Filament\Tables\TablesServiceProvider;
use Filament\Widgets\WidgetsServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\LivewireServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;
use Override;
use RuntimeException;
use RyanChandler\BladeCaptureDirective\BladeCaptureDirectiveServiceProvider;

abstract class TestCase extends Orchestra
{
    use RefreshDatabase;

    #[Override]
    protected function tearDown(): void
    {
        parent::tearDown();

        OfficePanel::reset();
    }

    /**
     * @param  array<Plugin>  $plugins
     */
    public function restartWith(array $plugins, string $environment = 'testing'): void
    {
        OfficePanel::$environment = $environment;
        OfficePanel::$plugins = $plugins;

        $this->refreshApplication();
        $this->artisan('migrate', ['--force' => true]);
    }

    public function office(): Panel
    {
        return Filament::getPanel('office') ?? throw new RuntimeException('The panel is not there.');
    }

    public function signIn(): User
    {
        $user = new User(['id' => 1, 'name' => 'Amina Example']);

        $this->actingAs($user);

        return $user;
    }

    #[Override]
    protected function getPackageProviders($app): array
    {
        return [
            BladeCaptureDirectiveServiceProvider::class,
            BladeHeroiconsServiceProvider::class,
            NotificationsServiceProvider::class,
            BladeIconsServiceProvider::class,
            InfolistsServiceProvider::class,
            FilamentServiceProvider::class,
            LivewireServiceProvider::class,
            SupportServiceProvider::class,
            SchemasServiceProvider::class,
            ActionsServiceProvider::class,
            WidgetsServiceProvider::class,
            TablesServiceProvider::class,
            FormsServiceProvider::class,
            SummitThemeServiceProvider::class,
            OfficePanel::class,
        ];
    }

    #[Override]
    protected function defineEnvironment($app): void
    {
        $app['env'] = OfficePanel::$environment;

        $app['config']->set('app.debug', false);
        $app['config']->set('database.default', 'testing');
        $app['config']->set('auth.providers.users.model', User::class);
        $app['config']->set('app.key', 'base64:' . base64_encode(str_repeat('k', 32)));
    }
}
