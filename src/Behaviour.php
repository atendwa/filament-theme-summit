<?php

declare(strict_types=1);

namespace Atendwa\SummitTheme;

use Closure;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\View\ActionsIconAlias;
use Filament\Actions\ViewAction;
use Filament\Panel;
use Filament\Support\Enums\IconPosition;
use Filament\Support\Enums\Width;
use Filament\Support\Facades\FilamentIcon;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Table;

/**
 * How the parts of a panel work under this theme. What a table, column or action sets for itself comes first.
 */
final class Behaviour
{
    public static function place(Panel $panel): void
    {
        $panel->topNavigation()->maxContentWidth($panel->getMaxContentWidth() ?? Width::Full);
    }

    public static function apply(): void
    {
        self::icons();
        self::tables();
        self::actions();
    }

    private static function icons(): void
    {
        FilamentIcon::register([
            ActionsIconAlias::VIEW_ACTION => Heroicon::OutlinedArrowLongRight,
            ActionsIconAlias::VIEW_ACTION_GROUPED => Heroicon::OutlinedArrowLongRight,
            ActionsIconAlias::DELETE_ACTION => Heroicon::OutlinedTrash,
            ActionsIconAlias::DELETE_ACTION_GROUPED => Heroicon::OutlinedTrash,
            ActionsIconAlias::RESTORE_ACTION => Heroicon::OutlinedArrowPath,
            ActionsIconAlias::RESTORE_ACTION_GROUPED => Heroicon::OutlinedArrowPath,
            ActionsIconAlias::RESTORE_ACTION_MODAL => Heroicon::OutlinedArrowPath,
            ActionsIconAlias::FORCE_DELETE_ACTION => Heroicon::OutlinedExclamationTriangle,
            ActionsIconAlias::FORCE_DELETE_ACTION_GROUPED => Heroicon::OutlinedExclamationTriangle,
            ActionsIconAlias::FORCE_DELETE_ACTION_MODAL => Heroicon::OutlinedExclamationTriangle,
        ]);
    }

    private static function tables(): void
    {
        TextColumn::configureUsing(fn (TextColumn $column): TextColumn => $column->placeholder('—'));

        Table::configureUsing(
            fn (Table $table): Table => $table
                ->deselectAllRecordsWhenFiltered(condition: false)
                ->filtersLayout(FiltersLayout::Modal)
                ->filtersFormWidth(Width::ExtraLarge)
                ->filtersTriggerAction(fn (Action $action): Action => $action->button()->slideOver()->icon(Heroicon::OutlinedFunnel)),
        );
    }

    private static function actions(): void
    {
        Action::configureUsing(fn (Action $action): Action => $action->slideOver(self::hasForm($action)));
        ActionGroup::configureUsing(fn (ActionGroup $group): ActionGroup => $group->color('gray'));
        CreateAction::configureUsing(fn (CreateAction $action): CreateAction => $action->slideOver());
        EditAction::configureUsing(fn (EditAction $action): EditAction => $action->slideOver());
        ViewAction::configureUsing(
            fn (ViewAction $action): ViewAction => $action->button()->iconPosition(IconPosition::After)->slideOver(),
        );
    }

    /**
     * A question without a form stays in the middle. Filament has no public way to ask an action whether it has one.
     */
    private static function hasForm(Action $action): Closure
    {
        return Closure::bind(fn (): bool => filled($this->schema), $action, Action::class);
    }
}
