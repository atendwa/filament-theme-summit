<?php

declare(strict_types=1);

namespace Atendwa\SummitTheme\Pages;

use Atendwa\SummitTheme\Accent;
use Atendwa\SummitTheme\Font;
use Atendwa\SummitTheme\Look;
use Atendwa\SummitTheme\SummitThemePlugin;
use Atendwa\SummitTheme\Themes;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Clusters\Cluster;
use Filament\Facades\Filament;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Panel;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Illuminate\Support\HtmlString;
use JsonException;
use Override;
use UnitEnum;

/**
 * @property Schema $form
 */
final class AppearancePage extends Page
{
    private const string CUSTOM = 'custom';

    private const string FIRST_CUSTOM = '#0f766e';

    /**
     * @var array<string, mixed>
     */
    public array $data = [];

    /**
     * @var class-string<Cluster>|null
     */
    protected static ?string $cluster = null;

    /**
     * @param  class-string<Cluster>|null  $cluster
     */
    public static function placeInCluster(?string $cluster): void
    {
        self::$cluster = $cluster;
    }

    #[Override]
    public static function canAccess(): bool
    {
        return SummitThemePlugin::get()->isAuthorized();
    }

    #[Override]
    public static function shouldRegisterNavigation(): bool
    {
        $plugin = SummitThemePlugin::get();

        return $plugin->hasNavigation() && $plugin->isCurrent();
    }

    #[Override]
    public static function getSlug(?Panel $panel = null): string
    {
        return SummitThemePlugin::get($panel)->getSlug();
    }

    #[Override]
    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return SummitThemePlugin::get()->getNavigationGroup();
    }

    #[Override]
    public static function getNavigationParentItem(): ?string
    {
        return SummitThemePlugin::get()->getNavigationParentItem();
    }

    #[Override]
    public static function getNavigationIcon(): string|BackedEnum|null
    {
        return SummitThemePlugin::get()->getNavigationIcon();
    }

    #[Override]
    public static function getNavigationLabel(): string
    {
        return SummitThemePlugin::get()->getNavigationLabel() ?? self::text('title');
    }

    #[Override]
    public static function getNavigationSort(): ?int
    {
        return SummitThemePlugin::get()->getNavigationSort();
    }

    #[Override]
    public function getTitle(): string
    {
        return self::text('title');
    }

    #[Override]
    public function getSubheading(): string
    {
        return self::text('subheading');
    }

    public function mount(): void
    {
        $theme = Themes::current($this->panel());
        $url = SummitThemePlugin::get()->isCurrent() ? null : Themes::appearanceUrl($theme);

        blank($url) ? $this->load() : $this->redirect($url);
    }

    public function form(Schema $schema): Schema
    {
        return $schema->statePath('data')->live()->components([
            Section::make(self::text('colour.title'))->description(self::text('colour.description'))->columns(2)->schema([
                Radio::make('accent')
                    ->extraAttributes(['class' => 'sk-colours'])
                    ->options(fn (): array => $this->colours())
                    ->columnSpanFull()
                    ->hiddenLabel()
                    ->required()
                    ->inline(),
                ColorPicker::make('custom')
                    ->visible(fn (Get $get): bool => $get('accent') === self::CUSTOM)
                    ->label(self::text('colour.custom'))
                    ->regex('/^#[0-9a-f]{6}$/iD')
                    ->required()
                    ->hex(),
            ]),
            Section::make(self::text('fonts.title'))->description(self::text('fonts.description'))->columns(2)->schema([
                $this->font('heading'),
                $this->font('body'),
                View::make('filament-theme-summit::sample')->columnSpanFull(),
            ]),
        ]);
    }

    #[Override]
    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(self::text('theme.title'))
                ->description(self::text('theme.description'))
                ->visible(Themes::canSwitch($this->panel()))
                ->schema([
                    View::make('filament-theme-summit::switch')->viewData(['place' => 'page', 'panel' => $this->panel()]),
                ]),
            Form::make([EmbeddedSchema::make('form')])->id('form')->livewireSubmitHandler('save')->footer([
                Actions::make([
                    Action::make('save')->label(self::text('save'))->submit('save'),
                    Action::make('reset')->label(self::text('reset'))->color('gray')->action(fn () => $this->restore()),
                ])->key('form-actions'),
            ]),
        ]);
    }

    public function updated(): void
    {
        $this->preview($this->chosen());
    }

    /**
     * @throws JsonException
     */
    public function save(): void
    {
        abort_if(! self::canAccess(), 403);

        $this->form->getState();
        $this->chosen()->save($this->panel()->getId());

        Notification::make()->title(self::text('saved'))->success()->send();
    }

    private function restore(): void
    {
        abort_if(! self::canAccess(), 403);

        Look::forget($this->panel()->getId());
        $this->load();

        Notification::make()->title(self::text('restored'))->success()->send();
    }

    private function load(): void
    {
        $look = SummitThemePlugin::get()->look();
        $isCustom = str_starts_with($look->accent, '#');

        $this->form->fill([
            ...$look->toArray(),
            'accent' => $isCustom ? self::CUSTOM : $look->accent,
            'custom' => $isCustom ? $look->accent : self::FIRST_CUSTOM,
        ]);

        $this->preview($look);
    }

    private function preview(Look $look): void
    {
        $this->dispatch('look-changed', css: $look->css(), data: $look->data());
    }

    private function chosen(): Look
    {
        $isCustom = ($this->data['accent'] ?? null) === self::CUSTOM;

        return Look::from([...$this->data, 'accent' => $this->data[$isCustom ? 'custom' : 'accent'] ?? null]);
    }

    private function font(string $name): Select
    {
        return Select::make($name)
            ->placeholder(self::text('fonts.placeholder'))
            ->label(self::text("fonts.{$name}"))
            ->native(condition: false)
            ->options(Font::options())
            ->allowHtml();
    }

    /**
     * @return array<string, HtmlString>
     */
    private function colours(): array
    {
        $rainbow = 'conic-gradient(#e5484d, #f5a524, #30a46c, #3e63dd, #8e4ec6, #e5484d)';
        $swatches = array_map(fn (Accent $accent): string => $accent->swatch(), Accent::options());
        $options = [];

        foreach ([...$swatches, self::CUSTOM => $rainbow] as $name => $swatch) {
            $options[$name] = new HtmlString("<i style=\"background: {$swatch}\"></i>" . e(self::text("colour.{$name}")));
        }

        return $options;
    }

    private function panel(): Panel
    {
        return Filament::getCurrentOrDefaultPanel() ?? Filament::getDefaultPanel();
    }

    private static function text(string $key): string
    {
        return (string) trans(SummitThemePlugin::ID . "::theme.appearance.{$key}");
    }
}
