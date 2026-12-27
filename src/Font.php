<?php

declare(strict_types=1);

namespace Atendwa\SummitTheme;

use Filament\Support\Contracts\HasLabel;

enum Font: string implements HasLabel
{
    case Jost = 'Jost';
    case Outfit = 'Outfit';
    case Urbanist = 'Urbanist';
    case Figtree = 'Figtree';
    case Manrope = 'Manrope';
    case DmSans = 'DM Sans';
    case Onest = 'Onest';
    case Geist = 'Geist';
    case Inter = 'Inter';

    public function getLabel(): string
    {
        return $this->value;
    }

    public function family(): string
    {
        return "'{$this->value} Variable'";
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $font) {
            $options[$font->value] = "<span style=\"font-family: {$font->family()}\">{$font->value}</span>";
        }

        return $options;
    }
}
