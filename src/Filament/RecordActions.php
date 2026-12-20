<?php

namespace BoldlyGrow\Starstrux\Filament;

use Closure;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Support\Enums\Width;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\HtmlString;

/**
 * Row actions in the design system's shape: one square ghost icon button
 * (three horizontal dots) that opens a menu of the record's actions — Preview
 * in Sidebar and View {Record} first, then links to related records, then
 * filters, then edit, deprecate, deactivate, … The row itself still opens the
 * record when the table has a ->recordUrl() or ->recordAction('preview').
 *
 *     ->recordAction('preview')
 *     ->recordActions(
 *         RecordActions::menu([
 *             RecordActions::preview(
 *                 content: fn (User $record) => view('users.preview', ['user' => $record]),
 *                 url: fn (User $record) => route('users.show', $record),
 *                 recordLabel: 'User',
 *             ),
 *             RecordActions::view(url: fn (User $record) => route('users.show', $record), recordLabel: 'User'),
 *             $editAction,
 *             $deactivateAction->color('danger'),
 *         ]),
 *         position: RecordActionsPosition::BeforeColumns,
 *     )
 *
 * Returns a list (one ActionGroup), so it can be passed to ->recordActions()
 * as is, or spread into a longer list. The actions are plain Filament
 * actions, so modals, authorization and visibility behave as usual; the
 * trigger carries the menu label as its tooltip and accessible name. Give
 * every item an icon so the menu lines up. Styled in
 * components/filament.css ("Row actions").
 */
class RecordActions
{
    /**
     * @param  array<Action|ActionGroup>  $actions
     * @return list<ActionGroup>
     */
    public static function menu(array $actions, string $label = 'Actions'): array
    {
        if ($actions === []) {
            return [];
        }

        return [
            ActionGroup::make($actions)
                ->label($label)
                ->tooltip($label)
                ->icon('phosphor-dots-three')
                ->iconButton()
                ->color('gray')
                ->size('sm')
                ->dropdownPlacement('bottom-start'),
        ];
    }

    /**
     * The row's "Preview in Sidebar" action: a slide-over drawer with the
     * record's details, and two icon buttons beside its close button — View
     * {Record}, to the record's own page, and Copy Link, which copies that
     * page's address (<x-strux::drawer-tools>). The drawer has no footer; the
     * full page is one click away in the header.
     *
     * Make it the row's click with ->recordAction('preview') (or $name).
     * The closures may type their parameter as the table's own model.
     *
     * @template TModel of Model
     *
     * @param  Closure(TModel): (View|Htmlable)               $content      The drawer's body
     * @param  (Closure(TModel): ?string)|null                $url          The record's page; null hides both header icons
     * @param  string                                         $recordLabel  What the record is ("User"), for "View User"
     * @param  (Closure(TModel): (string|Htmlable))|null      $heading      The drawer's title; defaults to the table's record title
     */
    public static function preview(
        Closure $content,
        ?Closure $url = null,
        string $recordLabel = 'Record',
        ?Closure $heading = null,
        string $name = 'preview',
        string $label = 'Preview in Sidebar',
        Width | string $width = Width::Medium,
    ): Action {
        return Action::make($name)
            ->label($label)
            ->icon('phosphor-sidebar-simple')
            ->slideOver()
            ->modalWidth($width)
            ->modalHeading(fn (Model $record, Action $action): string | Htmlable => $heading !== null
                ? $heading($record)
                : (string) ($action->getRecordTitle($record) ?? $recordLabel))
            ->modalContent(function (Model $record) use ($content, $url, $recordLabel): Htmlable {
                $body = $content($record);
                $body = $body instanceof View ? $body->render() : $body->toHtml();
                $href = $url !== null ? $url($record) : null;

                $tools = filled($href)
                    ? Blade::render('<x-strux::drawer-tools :url="$url" :record-label="$label" />', ['url' => $href, 'label' => $recordLabel])
                    : '';

                return new HtmlString($tools . $body);
            })
            ->modalSubmitAction(false)
            ->modalCancelAction(false)
            ->modalFooterActions([]);
    }

    /**
     * The row's "View {Record}" action: a link to the record's own page.
     *
     * @template TModel of Model
     *
     * @param  Closure(TModel): string  $url
     */
    public static function view(Closure $url, string $recordLabel = 'Record', string $name = 'view'): Action
    {
        return Action::make($name)
            ->label('View ' . $recordLabel)
            ->icon('phosphor-frame-corners')
            ->url(fn (Model $record): string => $url($record));
    }
}
