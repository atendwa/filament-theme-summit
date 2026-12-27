<?php

declare(strict_types=1);

namespace Atendwa\SummitTheme;

use Atendwa\SummitTheme\Concerns\PlacesAppearancePage;
use Atendwa\SummitTheme\Pages\AppearancePage;
use Closure;
use Filament\Contracts\Plugin;
use Filament\Facades\Filament;
use Filament\Panel;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\View\View;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Support\HtmlString;
use InvalidArgumentException;

final class SummitThemePlugin implements Plugin
{
    use PlacesAppearancePage;

    public const string ID = Themes::PREFIX . Theme::ID;

    private bool $hasBehaviour = true;

    private bool $hasErrorPages = false;

    private bool|Closure|null $isAuthorized = null;

    private Look $defaults;

    private ?Panel $panel = null;

    public function __construct()
    {
        $this->defaults = new Look;
    }

    public static function make(): self
    {
        return new self;
    }

    public static function get(?Panel $panel = null): self
    {
        $panel ??= Filament::getCurrentOrDefaultPanel();
        $plugin = $panel?->hasPlugin(self::ID) ? $panel->getPlugin(self::ID) : null;

        return $plugin instanceof self ? $plugin : new self;
    }

    public function getId(): string
    {
        return self::ID;
    }

    public function authorize(bool|Closure $condition = true): self
    {
        $this->isAuthorized = $condition;

        return $this;
    }

    /**
     * @throws InvalidArgumentException
     */
    public function accent(string $accent): self
    {
        throw_if(
            ! Accent::find($accent) instanceof Accent,
            InvalidArgumentException::class,
            "[{$accent}] is not an accent. Use a colour such as #0f766e, or one of: " . implode(', ', array_keys(Accent::options())) . '.',
        );

        $this->defaults = new Look($accent, $this->defaults->heading, $this->defaults->body);

        return $this;
    }

    public function fonts(?Font $heading = null, ?Font $body = null): self
    {
        $this->defaults = new Look($this->defaults->accent, $heading, $body);

        return $this;
    }

    public function errorPages(bool $condition = true): self
    {
        $this->hasErrorPages = $condition;

        return $this;
    }

    /**
     * Whether the theme also sets how tables, actions and the menu work, and not only how they look.
     */
    public function behaviour(bool $condition = true): self
    {
        $this->hasBehaviour = $condition;

        return $this;
    }

    public function register(Panel $panel): void
    {
        $this->panel = $panel;

        if (! app()->isLocal() && filled(Themes::installed($panel))) {
            return;
        }

        when(app()->isLocal(), fn () => EncryptCookies::except([Themes::COOKIE]));
        when($this->hasErrorPages, fn () => ErrorPage::register($panel));
        when($this->hasBehaviour, fn () => Behaviour::place($panel));

        AppearancePage::placeInCluster($this->cluster);

        $panel
            ->pages([AppearancePage::class])
            ->renderHook(PanelsRenderHook::HEAD_END, fn (): HtmlString => $this->show(view('filament-theme-summit::head')))
            ->renderHook(PanelsRenderHook::BODY_START, fn (): HtmlString => $this->show(view('filament-theme-summit::look', ['look' => $this->look()])))
            ->renderHook(PanelsRenderHook::SIMPLE_LAYOUT_START, fn (): HtmlString => $this->show(view('filament-theme-summit::door')))
            ->renderHook(PanelsRenderHook::SIMPLE_LAYOUT_END, fn (): HtmlString => $this->showSwitch('login'))
            ->renderHook(PanelsRenderHook::USER_MENU_PROFILE_AFTER, fn (): HtmlString => $this->showSwitch('menu'));
    }

    public function boot(Panel $panel): void
    {
        when($this->hasBehaviour && $this->isCurrent(), Behaviour::apply(...));
    }

    public function look(): Look
    {
        $saved = rescue(fn (): ?Look => $this->panel instanceof Panel ? Look::saved($this->panel->getId()) : null, report: false);

        return $saved instanceof Look ? $saved : $this->defaults;
    }

    public function isCurrent(): bool
    {
        return $this->panel instanceof Panel && Themes::current($this->panel) === $this;
    }

    public function isAuthorized(): bool
    {
        $user = Filament::auth()->user();
        $condition = $this->isAuthorized ?? app()->isLocal();

        return $user !== null && (bool) $this->evaluate($condition, ['user' => $user], [$user::class => $user]);
    }

    public function appearanceUrl(): string
    {
        return AppearancePage::getUrl(panel: $this->panel?->getId());
    }

    /**
     * @return array{name: string, description: string, swatch: string}
     */
    public function card(): array
    {
        return ['name' => Theme::NAME, 'description' => Theme::DESCRIPTION, 'swatch' => Theme::SWATCH];
    }

    private function show(View $view): HtmlString
    {
        return new HtmlString($this->isCurrent() ? $view->render() : '');
    }

    private function showSwitch(string $place): HtmlString
    {
        return $this->panel instanceof Panel && Themes::canSwitch($this->panel)
            ? $this->show(view('filament-theme-summit::switch', ['place' => $place, 'panel' => $this->panel]))
            : new HtmlString;
    }
}
