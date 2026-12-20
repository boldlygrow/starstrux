<?php

namespace BoldlyGrow\Starstrux\Filament;

use Filament\Actions\Action;
use Illuminate\Support\Str;
use InvalidArgumentException;

/**
 * Header-band actions in the design system's terms: our button styles by
 * name, and links (external by default) as buttons or icon-only squares.
 *
 *     ->headerActions([
 *         HeaderActions::link('Directory docs', 'https://docs.example.com/directory',
 *             icon: 'phosphor-book-open-text', iconOnly: true),
 *         HeaderActions::style(Action::make('sync')->label('Sync now')->action(…), 'tertiary'),
 *         ...ExportActions::make(),
 *     ])
 *
 * Header buttons are the table's compact (32px) size, in a band as tall as
 * the app sidebar's header row; see components/filament.css ("Header band
 * buttons"). Icon-only links are square buttons of the same height, with the
 * label as tooltip and accessible name.
 */
class HeaderActions
{
    /**
     * Our button styles → Filament colour + outline (buttons.css maps them
     * back onto our recipes).
     *
     * @var array<string, array{0: string, 1: bool}>
     */
    public const STYLES = [
        'primary' => ['primary', false],
        'secondary' => ['gray', false],
        'tertiary' => ['info', false],
        'primary-outline' => ['primary', true],
        'secondary-outline' => ['gray', true],
        'tertiary-outline' => ['info', true],
        'success' => ['success', false],
        'warning' => ['warning', false],
        'danger' => ['danger', false],
    ];

    /**
     * Give any Filament action one of our button styles.
     *
     * @param  key-of<self::STYLES>  $style
     */
    public static function style(Action $action, string $style): Action
    {
        [$color, $outlined] = self::STYLES[$style]
            ?? throw new InvalidArgumentException("Unknown button style [{$style}]. Use one of: " . implode(', ', array_keys(self::STYLES)) . '.');

        return $action->button()->color($color)->outlined($outlined);
    }

    /**
     * A link button. External links open in a new tab; pass $newTab: false
     * for a page in the app.
     *
     * @param  key-of<self::STYLES>  $style
     */
    public static function link(
        string $label,
        string $url,
        ?string $icon = null,
        string $style = 'secondary',
        bool $iconOnly = false,
        bool $newTab = true,
        ?string $name = null,
    ): Action {
        $action = static::style(
            Action::make($name ?? 'link' . Str::studly(Str::slug($label)))
                ->label($label)
                ->url($url, shouldOpenInNewTab: $newTab),
            $style,
        );

        if ($icon !== null) {
            $action->icon($icon);
        }

        if ($iconOnly) {
            $action
                ->hiddenLabel()
                ->tooltip($label)
                ->extraAttributes(['class' => 'strux-btn-icon-only'], merge: true);
        }

        return $action;
    }
}
