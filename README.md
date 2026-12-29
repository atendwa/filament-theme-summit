# atendwa/filament-theme-summit

[![PHP](https://img.shields.io/packagist/dependency-v/atendwa/filament-theme-summit/php?label=php&color=777BB4)](https://packagist.org/packages/atendwa/filament-theme-summit)
[![Laravel](https://img.shields.io/packagist/dependency-v/atendwa/filament-theme-summit/illuminate%2Fsupport?label=laravel&color=FF2D20)](https://packagist.org/packages/atendwa/filament-theme-summit)
[![Filament](https://img.shields.io/packagist/dependency-v/atendwa/filament-theme-summit/filament%2Ffilament?label=filament&color=FDAE4B)](https://packagist.org/packages/atendwa/filament-theme-summit)
[![Release](https://img.shields.io/packagist/v/atendwa/filament-theme-summit?label=release&color=007EC6)](https://packagist.org/packages/atendwa/filament-theme-summit)
[![License](https://img.shields.io/packagist/l/atendwa/filament-theme-summit?label=license&color=97CA00)](https://github.com/atendwa/filament-theme-summit/blob/develop/LICENSE.md)
[![Tests](https://github.com/atendwa/filament-theme-summit/actions/workflows/tests.yml/badge.svg?branch=develop)](https://github.com/atendwa/filament-theme-summit/actions/workflows/tests.yml)
[![Quality](https://github.com/atendwa/filament-theme-summit/actions/workflows/quality.yml/badge.svg?branch=develop)](https://github.com/atendwa/filament-theme-summit/actions/workflows/quality.yml)

A Filament theme: one night-blue panel of figures over calm white cards, in light and dark mode.

<img class="filament-hidden" src="https://raw.githubusercontent.com/atendwa/filament-theme-summit/develop/art/cover.jpg" alt="The Summit theme for Filament">

![The dashboard in the Summit theme](https://raw.githubusercontent.com/atendwa/filament-theme-summit/develop/art/dashboard.jpg)

![The same dashboard in dark mode](https://raw.githubusercontent.com/atendwa/filament-theme-summit/develop/art/dashboard-dark.jpg)

| Tables | Records |
|---|---|
| ![A table with tabs, badges and stacked columns](https://raw.githubusercontent.com/atendwa/filament-theme-summit/develop/art/table.jpg) | ![A record with its details on cards](https://raw.githubusercontent.com/atendwa/filament-theme-summit/develop/art/record.jpg) |

| Forms | Filters open from the side |
|---|---|
| ![A form with sections and a repeater](https://raw.githubusercontent.com/atendwa/filament-theme-summit/develop/art/form.jpg) | ![The filters of a table in a panel at the side](https://raw.githubusercontent.com/atendwa/filament-theme-summit/develop/art/filters.jpg) |

| Tables in dark mode | The login page |
|---|---|
| ![The same table in dark mode](https://raw.githubusercontent.com/atendwa/filament-theme-summit/develop/art/table-dark.jpg) | ![The login page](https://raw.githubusercontent.com/atendwa/filament-theme-summit/develop/art/login.jpg) |

[Every component on one page](https://github.com/atendwa/filament-theme-summit/blob/develop/art/components.jpg), also
[in dark mode](https://github.com/atendwa/filament-theme-summit/blob/develop/art/components-dark.jpg), and [on a phone](https://github.com/atendwa/filament-theme-summit/blob/develop/art/phone.jpg).

It styles every component of Filament, the login page, charts and, if you want, the error pages. It works beside a custom theme of your own.

## Requirements

- PHP 8.3 or newer
- Laravel 12 or 13
- Filament 5.12.1 or newer

## Installation

```bash
composer require atendwa/filament-theme-summit
php artisan migrate
php artisan filament:assets
```

Add the plugin to your panel:

```php
use Atendwa\SummitTheme\SummitThemePlugin;

$panel->plugin(
    SummitThemePlugin::make()
        ->authorize(fn (User $user): bool => $user->can('manage appearance')),
);
```

`filament:upgrade`, which Filament adds to your Composer scripts, publishes the assets again after each update.

## Configuration

### Who may change the appearance

The plugin adds an Appearance page, where the accent colour and the fonts are chosen. A choice holds for everyone who uses the panel.

![The Appearance page, with colours, fonts and an example](https://raw.githubusercontent.com/atendwa/filament-theme-summit/develop/art/appearance.jpg)

`authorize()` says who may open that page. Without it, the page is open in local development and closed everywhere else.

```php
->authorize()                                                    // everyone who is signed in
->authorize(fn (User $user): bool => $user->can('manage appearance'))
->authorize(false)                                               // nobody
```

### Colour and fonts

These hold until somebody saves a choice on the page:

```php
use Atendwa\SummitTheme\Font;

->accent('forest')
->fonts(heading: Font::Jost, body: Font::Inter)
```

`accent()` takes `original`, `ocean`, `lagoon`, `forest`, `copper`, `rose`, `plum`, `violet`, `graphite`, or a colour such as `#0f766e`. The theme
works every shade out from it with a fixed lightness, so that text stays readable.

The fonts are Jost, Outfit, Urbanist, Figtree, Manrope, DM Sans, Onest, Geist and Inter. They come from your own server.

### Where the page stands

| Method | Default |
|---|---|
| `slug('appearance')` | `appearance` |
| `cluster(Settings::class)` | none. One cluster holds for every panel |
| `navigation(false)` | in the navigation |
| `navigationGroup('Settings')` | none |
| `navigationParentItem('System')` | none |
| `navigationLabel('Style')` | Appearance |
| `navigationIcon('heroicon-o-sun')` | `heroicon-o-swatch` |
| `navigationSort(10)` | none |

`navigation()` and the `navigation…` methods also take a closure.

### Error pages

```php
->errorPages()
```

This draws the pages for errors such as 403, 404 and 500 in the theme, for the whole application. A view of your own in `resources/views/errors`
comes first.

![The page for error 404 in the theme](https://raw.githubusercontent.com/atendwa/filament-theme-summit/develop/art/error.jpg)

### How the panel works

The theme also sets how some parts work:

- the menu stands at the top, and pages take the full width
- filters, forms and records open from the side
- the View button has an arrow, menus of actions are grey, and Restore and Delete have their own icons
- an empty cell shows "—", and rows stay selected when you filter

What a table, column or action sets for itself comes first. For a menu on the left, call `topNavigation(false)` on the panel after the plugin. To
take only the looks:

```php
->behaviour(false)
```

### Texts and translations

```bash
php artisan vendor:publish --tag=filament-theme-summit-translations
```

## Usage

### Charts

Filament's chart widgets take their colours from the theme. A dataset whose colour means something keeps its own:

```php
['label' => 'Failed', 'data' => [3, 1, 4], 'borderColor' => '#dc2626', 'hasMeaning' => true]
```

A doughnut can show a figure in the middle:

```php
protected function getOptions(): array
{
    return ['plugins' => ['filamentTheme' => ['middle' => ['48', 'orders']]]];
}
```

### Try several themes

Add more than one of these themes to a panel, and in local development you can switch between them in the user menu, on the login page and on the
Appearance page. Your browser remembers which one you chose. Outside local development the first theme on the panel is used, and the others do nothing.

- [Summit](https://github.com/atendwa/filament-theme-summit)
- [Codebook](https://github.com/atendwa/filament-theme-codebook)
- [Harbour](https://github.com/atendwa/filament-theme-harbour)
- [Abacus](https://github.com/atendwa/filament-theme-abacus)

## Extending

Corners, lines and surfaces are CSS variables. Set them in your own stylesheet, on `:root.fi` and `:root.fi.dark`:

| Variable | What it changes |
|---|---|
| `--sk-page`, `--sk-surface` | the page, and the cards on it |
| `--sk-line` | lines between rows and around cards |
| `--sk-radius-card`, `--sk-radius-control`, `--sk-radius-badge` | corners |
| `--sk-heading-weight` | weight of headings |
| `--sk-chart-1` to `--sk-chart-6` | colours of charts, in this order |

## Testing

```bash
composer install
composer quality
```

After a change to `resources/css` or `resources/js`, run `npm install` and `npm run build`, and commit `resources/dist`.

## Changelog

See [CHANGELOG.md](https://github.com/atendwa/filament-theme-summit/blob/develop/CHANGELOG.md).

## License

MIT. See [LICENSE.md](https://github.com/atendwa/filament-theme-summit/blob/develop/LICENSE.md). The fonts are under the
[SIL Open Font License](https://github.com/atendwa/filament-theme-summit/blob/develop/resources/fonts/OFL.txt).
