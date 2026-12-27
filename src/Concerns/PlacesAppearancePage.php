<?php

declare(strict_types=1);

namespace Atendwa\SummitTheme\Concerns;

use Atendwa\SummitTheme\Theme;
use Atendwa\SummitTheme\Themes;
use BackedEnum;
use Closure;
use Filament\Clusters\Cluster;
use Filament\Panel;
use Filament\Support\Concerns\EvaluatesClosures;
use UnitEnum;

trait PlacesAppearancePage
{
    use EvaluatesClosures;

    private string $slug = 'appearance';

    /**
     * @var class-string<Cluster>|null
     */
    private ?string $cluster = null;

    /**
     * @var int|(Closure(mixed ...$arguments): (int|null))|null
     */
    private int|Closure|null $navigationSort = null;

    /**
     * @var bool|(Closure(mixed ...$arguments): bool)
     */
    private bool|Closure $hasNavigation = true;

    /**
     * @var string|(Closure(mixed ...$arguments): (string|null))|null
     */
    private string|Closure|null $navigationLabel = null;

    /**
     * @var string|(Closure(mixed ...$arguments): (string|null))|null
     */
    private string|Closure|null $navigationParentItem = null;

    /**
     * @var string|UnitEnum|(Closure(mixed ...$arguments): (string|UnitEnum|null))|null
     */
    private string|UnitEnum|Closure|null $navigationGroup = null;

    /**
     * @var string|BackedEnum|(Closure(mixed ...$arguments): (string|BackedEnum|null))|null
     */
    private string|BackedEnum|Closure|null $navigationIcon = 'heroicon-o-swatch';

    public function slug(string $slug): self
    {
        $this->slug = $slug;

        return $this;
    }

    /**
     * @param  class-string<Cluster>|null  $cluster
     */
    public function cluster(?string $cluster): self
    {
        $this->cluster = $cluster;

        return $this;
    }

    public function navigation(bool|Closure $condition = true): self
    {
        $this->hasNavigation = $condition;

        return $this;
    }

    public function navigationGroup(string|UnitEnum|Closure|null $group): self
    {
        $this->navigationGroup = $group;

        return $this;
    }

    public function navigationParentItem(string|Closure|null $item): self
    {
        $this->navigationParentItem = $item;

        return $this;
    }

    public function navigationIcon(string|BackedEnum|Closure|null $icon): self
    {
        $this->navigationIcon = $icon;

        return $this;
    }

    public function navigationLabel(string|Closure|null $label): self
    {
        $this->navigationLabel = $label;

        return $this;
    }

    public function navigationSort(int|Closure|null $sort): self
    {
        $this->navigationSort = $sort;

        return $this;
    }

    public function getSlug(): string
    {
        $themes = $this->panel instanceof Panel ? Themes::installed($this->panel) : [];

        return in_array(array_key_first($themes), [self::ID, null], strict: true) ? $this->slug : "{$this->slug}-" . Theme::ID;
    }

    public function hasNavigation(): bool
    {
        return $this->evaluate($this->hasNavigation);
    }

    public function getNavigationGroup(): string|UnitEnum|null
    {
        return $this->evaluate($this->navigationGroup);
    }

    public function getNavigationParentItem(): ?string
    {
        return $this->evaluate($this->navigationParentItem);
    }

    public function getNavigationIcon(): string|BackedEnum|null
    {
        return $this->evaluate($this->navigationIcon);
    }

    public function getNavigationLabel(): ?string
    {
        return $this->evaluate($this->navigationLabel);
    }

    public function getNavigationSort(): ?int
    {
        return $this->evaluate($this->navigationSort);
    }
}
