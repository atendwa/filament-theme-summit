<?php

declare(strict_types=1);

namespace Atendwa\SummitTheme;

final readonly class Accent
{
    public const string OWN = 'original';

    private const float STRONGEST = .2;

    public function __construct(public float $hue, public float $strength) {}

    /**
     * @return array<string, self>
     */
    public static function options(): array
    {
        return [
            self::OWN => new self(Theme::HUE, Theme::STRENGTH),
            'ocean' => new self(256, .16),
            'lagoon' => new self(205, .1),
            'forest' => new self(155, .1),
            'copper' => new self(52, .11),
            'rose' => new self(5, .17),
            'plum' => new self(328, .15),
            'violet' => new self(288, .18),
            'graphite' => new self(265, .02),
        ];
    }

    public static function find(string $name): ?self
    {
        return self::options()[$name] ?? self::fromHex($name);
    }

    /**
     * @link https://bottosson.github.io/posts/oklab
     */
    public static function fromHex(string $colour): ?self
    {
        if (preg_match('/^#[0-9a-f]{6}$/iD', $colour) !== 1) {
            return null;
        }

        [$red, $green, $blue] = array_map(self::toLinear(...), mb_str_split(mb_substr($colour, 1), 2));

        $long = (.4122214708 * $red + .5363325363 * $green + .0514459929 * $blue) ** (1 / 3);
        $medium = (.2119034982 * $red + .6806995451 * $green + .1073969566 * $blue) ** (1 / 3);
        $short = (.0883024619 * $red + .2817188376 * $green + .6299787005 * $blue) ** (1 / 3);

        $a = 1.9779984951 * $long - 2.428592205 * $medium + .4505937099 * $short;
        $b = .0259040371 * $long + .7827717662 * $medium - .808675766 * $short;

        $hue = fmod(rad2deg(atan2($b, $a)) + 360, 360);

        return new self(round($hue, 1), round(min(hypot($a, $b), self::STRONGEST), 3));
    }

    public function swatch(): string
    {
        return "oklch(.55 {$this->strength} {$this->hue})";
    }

    public function companions(): string
    {
        return match (true) {
            $this->hue >= 335, $this->hue <= 110 => 'cool',
            $this->hue <= 225 => 'mixed',
            default => 'warm',
        };
    }

    private static function toLinear(string $part): float
    {
        $value = hexdec($part) / 255;

        return $value <= .04045 ? $value / 12.92 : (($value + .055) / 1.055) ** 2.4;
    }
}
