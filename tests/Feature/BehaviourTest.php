<?php

declare(strict_types=1);

use Atendwa\SummitTheme\SummitThemePlugin;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\TextInput;
use Filament\Support\Enums\IconPosition;
use Filament\Support\Enums\Width;
use Filament\Tables\Columns\TextColumn;

it('opens forms and records from the side, and questions in the middle', function (): void {
    $this->office()->boot();

    expect(Action::make('write')->schema([TextInput::make('name')])->isModalSlideOver())->toBeTrue()
        ->and(Action::make('sure')->requiresConfirmation()->isModalSlideOver())->toBeFalse()
        ->and(Action::make('mine')->schema([TextInput::make('name')])->slideOver(false)->isModalSlideOver())->toBeFalse()
        ->and(EditAction::make()->isModalSlideOver())->toBeTrue()
        ->and(ViewAction::make()->isModalSlideOver())->toBeTrue()
        ->and(ViewAction::make()->getIconPosition())->toBe(IconPosition::After);
});

it('marks an empty cell, unless the column has its own words', function (): void {
    $this->office()->boot();

    expect(TextColumn::make('name')->getPlaceholder())->toBe('—')
        ->and(TextColumn::make('name')->placeholder('None')->getPlaceholder())->toBe('None');
});

it('puts the menu at the top and takes the full width', function (): void {
    $panel = $this->office();

    expect($panel->hasTopNavigation())->toBeTrue()->and($panel->getMaxContentWidth())->toBe(Width::Full);
});

it('leaves all of it out when only the looks are wanted', function (): void {
    $this->restartWith([SummitThemePlugin::make()->behaviour(false)]);

    $panel = $this->office();
    $panel->boot();

    expect($panel->hasTopNavigation())->toBeFalse()
        ->and($panel->getMaxContentWidth())->toBeNull()
        ->and(ViewAction::make()->isModalSlideOver())->toBeFalse()
        ->and(TextColumn::make('name')->getPlaceholder())->toBeNull();
});
