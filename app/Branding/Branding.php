<?php

declare(strict_types=1);

namespace App\Branding;

use App\Models\SettingRevision;
use App\Models\User;
use App\Settings\Settings;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

/**
 * Brand colours, fonts and logo files. The live values are settings under
 * branding.*; a draft is kept in branding.draft until it is published, and
 * every publish is a revision that can be restored.
 */
final class Branding
{
    /** Colour tokens editors may change, with the shipped values. */
    public const COLOURS = [
        'ink' => ['Ink: dark backgrounds and body text', '#12171c'],
        'cream' => ['Cream: light backgrounds and text on dark', '#f6f2ea'],
        'brass' => ['Brass: buttons and accents on dark', '#c9a25a'],
        'brass_dark' => ['Dark brass: small headings on light', '#8a6a2b'],
    ];

    /** Text and background pairs the website uses, with the minimum WCAG ratio. */
    public const PAIRS = [
        ['ink', 'cream', 4.5, 'Body text on cream'],
        ['cream', 'ink', 4.5, 'Light text on dark sections'],
        ['brass', 'ink', 4.5, 'Brass headings on dark sections'],
        ['brass_dark', 'cream', 4.5, 'Small brass headings on cream'],
        ['ink', 'brass', 4.5, 'Button text on brass buttons'],
    ];

    /** Font choices are limited to files served by the website itself. */
    public const DISPLAY_FONTS = [
        'fraunces' => ['Fraunces (standard)', "'Fraunces', 'Iowan Old Style', 'Palatino Linotype', Georgia, serif"],
        'georgia' => ['Georgia, a classic serif', "Georgia, 'Iowan Old Style', 'Times New Roman', serif"],
        'system' => ['The visitor device sans serif', "ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif"],
    ];

    public const BODY_FONTS = [
        'inter' => ['Inter (standard)', "'Inter', ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif"],
        'system' => ['The visitor device sans serif', "ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif"],
    ];

    public const SESSION_PREVIEW = 'branding.preview';

    public function __construct(private readonly Settings $settings) {}

    /** @return array<string, string|null> */
    public static function defaults(): array
    {
        return [
            ...array_map(fn (array $c): string => $c[1], self::COLOURS),
            'display_font' => 'fraunces',
            'body_font' => 'inter',
            'logo' => null,
        ];
    }

    /** @return array<string, string|null> the published values */
    public function live(): array
    {
        $saved = (array) config('jpos.branding', []);

        return collect(self::defaults())->map(fn ($default, string $key) => $saved[$key] ?? $default)->all();
    }

    /** @return array<string, string|null> the draft, or the live values when there is none */
    public function draft(): array
    {
        return [...$this->live(), ...array_filter((array) config('jpos.branding.draft', []), fn ($v) => $v !== null)];
    }

    public function hasDraft(): bool
    {
        return filled(config('jpos.branding.draft')) && $this->draft() !== $this->live();
    }

    /** What this visitor should see: the draft while an editor is previewing it. */
    public function forRequest(?Request $request): array
    {
        $user = $request?->user();
        $previewing = $request?->hasSession() && $request->session()->get(self::SESSION_PREVIEW) && $user?->can('branding.manage');

        return $previewing ? $this->draft() : $this->live();
    }

    /**
     * Fails with messages naming each pair that does not meet its ratio.
     *
     * @param  array<string, string|null>  $values
     */
    public static function assertReadable(array $values): void
    {
        $errors = [];
        foreach (self::PAIRS as [$fg, $bg, $minimum, $label]) {
            $ratio = Contrast::ratio((string) $values[$fg], (string) $values[$bg]);
            if ($ratio === null || $ratio < $minimum) {
                $errors[$fg][] = "{$label} has a contrast of ".($ratio ?? 0).':1. It needs at least '.$minimum.':1 to stay readable.';
            }
        }
        if ($errors) {
            throw ValidationException::withMessages(array_map(fn (array $m): string => implode(' ', $m), $errors));
        }
    }

    /** @param array<string, string|null> $values */
    public function saveDraft(array $values, User $user): void
    {
        $this->settings->save('branding_draft', ['branding.draft' => $values], $user, 'Draft saved');
    }

    public function publish(User $user, string $label = 'Published'): void
    {
        $values = $this->draft();
        self::assertReadable($values);
        $this->settings->save('branding', [
            ...collect($values)->mapWithKeys(fn ($v, string $k): array => ["branding.{$k}" => $v])->all(),
            'branding.draft' => null,
        ], $user, $label);
    }

    /** Copies a published revision back into the draft so it can be previewed before publishing. */
    public function restoreToDraft(SettingRevision $revision, User $user): void
    {
        abort_unless($revision->group === 'branding', 404);
        $values = collect($revision->values)
            ->filter(fn ($v, string $k): bool => $k !== 'branding.draft')
            ->mapWithKeys(fn ($v, string $k): array => [substr($k, strlen('branding.')) => $v])
            ->only(array_keys(self::defaults()))->all();
        $this->saveDraft([...self::defaults(), ...$values], $user);
    }

    /** The CSS custom properties for the given values; empty when nothing differs from the stylesheet. */
    public static function css(array $values): string
    {
        $vars = [];
        foreach (self::COLOURS as $key => [, $default]) {
            if (strtolower((string) $values[$key]) !== $default && preg_match('/^#[0-9a-fA-F]{6}$/', (string) $values[$key])) {
                $vars[] = '--color-'.str_replace('_', '-', $key).': '.strtolower($values[$key]);
            }
        }
        if (($values['display_font'] ?? 'fraunces') !== 'fraunces' && isset(self::DISPLAY_FONTS[$values['display_font']])) {
            $vars[] = '--font-display: '.self::DISPLAY_FONTS[$values['display_font']][1];
        }
        if (($values['body_font'] ?? 'inter') !== 'inter' && isset(self::BODY_FONTS[$values['body_font']])) {
            $vars[] = '--font-sans: '.self::BODY_FONTS[$values['body_font']][1];
        }

        return $vars ? ':root{'.implode(';', $vars).'}' : '';
    }
}
