<?php

declare(strict_types=1);

namespace Atendwa\SummitTheme;

use Illuminate\Support\Facades\DB;
use JsonException;

final readonly class Look
{
    public const string TABLE = 'summit_theme_settings';

    public function __construct(
        public string $accent = Accent::OWN,
        public ?Font $heading = null,
        public ?Font $body = null,
    ) {}

    /**
     * @param  array<array-key, mixed>  $choices
     */
    public static function from(array $choices): self
    {
        $text = array_map(fn (mixed $choice): string => is_string($choice) ? $choice : '', $choices);
        $accent = $text['accent'] ?? '';

        return new self(
            Accent::find($accent) instanceof Accent ? $accent : Accent::OWN,
            Font::tryFrom($text['heading'] ?? ''),
            Font::tryFrom($text['body'] ?? ''),
        );
    }

    public static function saved(string $panel): ?self
    {
        $choices = DB::table(self::TABLE)->where('panel', $panel)->value('choices');
        $choices = is_string($choices) ? json_decode($choices, associative: true) : null;

        return is_array($choices) ? self::from($choices) : null;
    }

    public static function forget(string $panel): void
    {
        DB::table(self::TABLE)->where('panel', $panel)->delete();
    }

    /**
     * @throws JsonException
     */
    public function save(string $panel): void
    {
        $choices = json_encode($this->toArray(), JSON_THROW_ON_ERROR);

        DB::table(self::TABLE)->updateOrInsert(['panel' => $panel], ['choices' => $choices, 'updated_at' => now()]);
    }

    /**
     * @return array{accent: string, heading: string|null, body: string|null}
     */
    public function toArray(): array
    {
        return ['accent' => $this->accent, 'heading' => $this->heading?->value, 'body' => $this->body?->value];
    }

    public function css(): string
    {
        $accent = $this->accent === Accent::OWN ? null : Accent::find($this->accent);

        $variables = array_filter([
            '--h-accent' => $accent?->hue,
            '--c-accent' => $accent?->strength,
            '--sk-heading' => $this->heading?->family(),
            '--sk-font' => $this->body?->family(),
        ], fn (mixed $value): bool => $value !== null);

        $lines = array_map(fn (string $name, mixed $value): string => "{$name}:{$value}", array_keys($variables), $variables);

        return ':root.fi:root{' . implode(';', $lines) . '}';
    }

    /**
     * @return array<string, string>
     */
    public function data(): array
    {
        return array_filter([
            'beside' => Accent::find($this->accent)?->companions(),
            'heading' => $this->heading?->value,
            'body' => $this->body?->value,
        ]);
    }
}
