<?php

namespace BoldlyGrow\Starstrux;

use InvalidArgumentException;

/**
 * Toasts for any page, rendered by <x-strux::toast.container>, which <x-strux::layouts.app> includes.
 *
 * Flash one for the next page the session loads, such as the page a redirect lands on, with success(), info(),
 * warning() or danger(). From a Livewire component that stays on its page, dispatch the event instead:
 *
 *     $this->dispatch(Toast::EVENT, ...Toast::payload('success', 'Sync Started'));
 *
 * Titles are short past-tense outcomes in Title Case ("Settings Saved"). Errors the user has to act on belong where
 * they can fix them, not in a toast.
 */
final class Toast
{
    public const SESSION_KEY = 'strux.toasts';

    public const EVENT = 'strux-toast';

    public const STATUSES = ['success', 'info', 'warning', 'danger'];

    public static function success(string $title, ?string $body = null): void
    {
        self::flash('success', $title, $body);
    }

    public static function info(string $title, ?string $body = null): void
    {
        self::flash('info', $title, $body);
    }

    public static function warning(string $title, ?string $body = null): void
    {
        self::flash('warning', $title, $body);
    }

    public static function danger(string $title, ?string $body = null): void
    {
        self::flash('danger', $title, $body);
    }

    /**
     * Flash a toast for the next page this session loads, after any already flashed in this request
     */
    public static function flash(string $status, string $title, ?string $body = null): void
    {
        $toasts = (array) session()->get(self::SESSION_KEY, []);
        $toasts[] = self::payload($status, $title, $body);

        session()->flash(self::SESSION_KEY, $toasts);
    }

    /**
     * A toast's event detail, for a Livewire dispatch or a flash
     *
     * @return array{status: string, title: string, body?: string}
     */
    public static function payload(string $status, string $title, ?string $body = null): array
    {
        if (! in_array($status, self::STATUSES, true)) {
            throw new InvalidArgumentException("Toast status must be one of " . implode(', ', self::STATUSES) . ", not {$status}.");
        }

        return array_filter(['status' => $status, 'title' => $title, 'body' => $body], fn ($value) => $value !== null);
    }
}
