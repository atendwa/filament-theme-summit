<?php

declare(strict_types=1);

namespace Atendwa\SummitTheme\Tests\Fixtures;

use Filament\Contracts\Plugin;
use Filament\Panel;

final class OtherTheme implements Plugin
{
    public function getId(): string
    {
        return 'filament-theme-other';
    }

    public function register(Panel $panel): void {}

    public function boot(Panel $panel): void {}

    public function appearanceUrl(): string
    {
        return 'https://office.test/other-appearance';
    }

    /**
     * @return array{name: string, description: string, swatch: string}
     */
    public function card(): array
    {
        return ['name' => 'Other', 'description' => 'Another theme', 'swatch' => '#fff'];
    }
}
