<?php

declare(strict_types=1);

use Atendwa\SummitTheme\Accent;

it('works the hue and strength out of a colour', function (string $colour, float $hue, float $strength): void {
    $accent = Accent::fromHex($colour);

    expect($accent?->hue)->toEqualWithDelta($hue, .5)
        ->and($accent?->strength)->toEqualWithDelta($strength, .002);
})->with([
    'a teal' => ['#0f766e', 186.4, .086],
    'a blue' => ['#3b82f6', 259.8, .188],
    'a red stronger than text allows' => ['#ff0000', 29.2, .2],
]);

it('takes a grey as a colour without strength', function (): void {
    expect(Accent::fromHex('#808080')?->strength)->toEqualWithDelta(0, .001);
});

it('gives each accent companions that differ from it in a chart', function (float $hue, string $set): void {
    expect((new Accent($hue, .1))->companions())->toBe($set);
})->with([
    [334.9, 'warm'], [335.0, 'cool'], [110.0, 'cool'], [110.1, 'mixed'], [225.0, 'mixed'], [225.1, 'warm'],
]);
