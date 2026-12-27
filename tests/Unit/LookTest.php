<?php

declare(strict_types=1);

use Atendwa\SummitTheme\Font;
use Atendwa\SummitTheme\Look;

it('leaves out whatever is not in its own lists', function (mixed $hostile): void {
    $look = Look::from(['accent' => $hostile, 'heading' => $hostile, 'body' => $hostile]);

    expect($look->toArray())->toBe(['accent' => 'original', 'heading' => null, 'body' => null])
        ->and($look->css())->toBe(':root.fi:root{}');
})->with(['nothing', '"><script>', 'red;}body{display:none', '#12345', '#0f766e;}', "#0f766e\n", 7, null, [['a']]]);

it('writes only what was chosen', function (): void {
    $look = Look::from(['accent' => 'forest', 'heading' => 'Jost', 'body' => null]);

    expect($look->css())->toBe(":root.fi:root{--h-accent:155;--c-accent:0.1;--sk-heading:'Jost Variable'}")
        ->and($look->data())->toBe(['beside' => 'mixed', 'heading' => 'Jost']);
});

it('keeps a colour of your own', function (): void {
    expect(Look::from(['accent' => '#0F766E'])->accent)->toBe('#0F766E');
});

it('ships every font it offers', function (Font $font): void {
    $css = (string) file_get_contents(dirname(__DIR__, 2) . '/resources/fonts/index.css');

    expect($css)->toContain("font-family: {$font->family()}");
})->with(Font::cases());

it('ships every file its fonts name', function (): void {
    $folder = dirname(__DIR__, 2) . '/resources/fonts';

    preg_match_all('/url\(\.\/([^)]+)\)/', (string) file_get_contents("{$folder}/index.css"), $files);

    expect($files[1])->not->toBeEmpty();

    foreach ($files[1] as $file) {
        expect("{$folder}/{$file}")->toBeFile();
    }
});
