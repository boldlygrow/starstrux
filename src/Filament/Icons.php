<?php

namespace BoldlyGrow\Starstrux\Filament;

use Filament\Actions\View\ActionsIconAlias;
use Filament\Notifications\View\NotificationsIconAlias;
use Filament\QueryBuilder\View\QueryBuilderIconAlias;
use Filament\Support\Facades\FilamentIcon;
use Filament\Support\View\SupportIconAlias;
use Filament\Tables\View\TablesIconAlias;

/**
 * Filament draws its own chrome (filter and column triggers, search, sort,
 * pagination, chips, modals, toasts, the query builder) with Heroicons. The
 * design system's icon family is Phosphor, so Starstrux swaps them through
 * Filament's icon aliases. Registered by StarstruxServiceProvider; an app can still
 * override any alias with its own FilamentIcon::register() call after boot.
 *
 * Icons a table sets itself (->icon(), ->emptyStateIcon()) are untouched.
 * The select chevron is a CSS background, swapped in components/filament.css.
 */
class Icons
{
    /** @return array<string, string> */
    public static function map(): array
    {
        return [
            // Table chrome
            TablesIconAlias::ACTIONS_FILTER => 'phosphor-funnel',
            TablesIconAlias::ACTIONS_COLUMN_MANAGER => 'phosphor-columns',
            TablesIconAlias::ACTIONS_GROUP => 'phosphor-rows',
            TablesIconAlias::ACTIONS_OPEN_BULK_ACTIONS => 'phosphor-dots-three-vertical',
            TablesIconAlias::ACTIONS_ENABLE_REORDERING => 'phosphor-arrows-down-up',
            TablesIconAlias::ACTIONS_DISABLE_REORDERING => 'phosphor-check',
            TablesIconAlias::SEARCH_FIELD => 'phosphor-magnifying-glass',
            TablesIconAlias::HEADER_CELL_SORT_BUTTON => 'phosphor-caret-up-down',
            TablesIconAlias::HEADER_CELL_SORT_ASC_BUTTON => 'phosphor-caret-up',
            TablesIconAlias::HEADER_CELL_SORT_DESC_BUTTON => 'phosphor-caret-down',
            TablesIconAlias::FILTERS_REMOVE_ALL_BUTTON => 'phosphor-x',
            TablesIconAlias::REORDER_HANDLE => 'phosphor-dots-six-vertical',
            TablesIconAlias::COLUMNS_COLLAPSE_BUTTON => 'phosphor-caret-down',
            TablesIconAlias::GROUPING_COLLAPSE_BUTTON => 'phosphor-caret-up',
            TablesIconAlias::COLUMNS_ICON_COLUMN_TRUE => 'phosphor-check-circle',
            TablesIconAlias::COLUMNS_ICON_COLUMN_FALSE => 'phosphor-x-circle',
            TablesIconAlias::EMPTY_STATE => 'phosphor-magnifying-glass',

            // Query builder ("Add rule" menu)
            QueryBuilderIconAlias::ADD_RULE_ACTION => 'phosphor-plus',
            QueryBuilderIconAlias::OR_GROUP_ADD_GROUP_ACTION => 'phosphor-plus',
            QueryBuilderIconAlias::OR_GROUP_BLOCK => 'phosphor-git-merge',
            QueryBuilderIconAlias::CONSTRAINTS_TEXT => 'phosphor-text-aa',
            QueryBuilderIconAlias::CONSTRAINTS_NUMBER => 'phosphor-hash',
            QueryBuilderIconAlias::CONSTRAINTS_DATE => 'phosphor-calendar-blank',
            QueryBuilderIconAlias::CONSTRAINTS_BOOLEAN => 'phosphor-check-square',
            QueryBuilderIconAlias::CONSTRAINTS_SELECT => 'phosphor-list-bullets',
            QueryBuilderIconAlias::CONSTRAINTS_RELATIONSHIP => 'phosphor-flow-arrow',

            // Shared: chips, pagination, modals
            SupportIconAlias::BADGE_DELETE_BUTTON => 'phosphor-x',
            SupportIconAlias::MODAL_CLOSE_BUTTON => 'phosphor-x',
            SupportIconAlias::PAGINATION_PREVIOUS_BUTTON => 'phosphor-caret-left',
            SupportIconAlias::PAGINATION_PREVIOUS_BUTTON_RTL => 'phosphor-caret-right',
            SupportIconAlias::PAGINATION_NEXT_BUTTON => 'phosphor-caret-right',
            SupportIconAlias::PAGINATION_NEXT_BUTTON_RTL => 'phosphor-caret-left',
            SupportIconAlias::PAGINATION_FIRST_BUTTON => 'phosphor-caret-double-left',
            SupportIconAlias::PAGINATION_FIRST_BUTTON_RTL => 'phosphor-caret-double-right',
            SupportIconAlias::PAGINATION_LAST_BUTTON => 'phosphor-caret-double-right',
            SupportIconAlias::PAGINATION_LAST_BUTTON_RTL => 'phosphor-caret-double-left',
            SupportIconAlias::SECTION_COLLAPSE_BUTTON => 'phosphor-caret-up',
            SupportIconAlias::BREADCRUMBS_SEPARATOR => 'phosphor-caret-right',
            SupportIconAlias::BREADCRUMBS_SEPARATOR_RTL => 'phosphor-caret-left',

            // Actions: confirmations and the default group trigger
            ActionsIconAlias::MODAL_CONFIRMATION => 'phosphor-warning',
            ActionsIconAlias::ACTION_GROUP => 'phosphor-dots-three',
            ActionsIconAlias::VIEW_ACTION => 'phosphor-eye',
            ActionsIconAlias::VIEW_ACTION_GROUPED => 'phosphor-eye',
            ActionsIconAlias::EDIT_ACTION => 'phosphor-pencil-simple',
            ActionsIconAlias::EDIT_ACTION_GROUPED => 'phosphor-pencil-simple',
            ActionsIconAlias::DELETE_ACTION => 'phosphor-trash',
            ActionsIconAlias::DELETE_ACTION_GROUPED => 'phosphor-trash',
            ActionsIconAlias::DELETE_ACTION_MODAL => 'phosphor-trash',

            // Toasts
            NotificationsIconAlias::NOTIFICATION_CLOSE_BUTTON => 'phosphor-x',
            NotificationsIconAlias::NOTIFICATION_SUCCESS => 'phosphor-check-circle',
            NotificationsIconAlias::NOTIFICATION_DANGER => 'phosphor-warning-circle',
            NotificationsIconAlias::NOTIFICATION_WARNING => 'phosphor-warning',
            NotificationsIconAlias::NOTIFICATION_INFO => 'phosphor-info',
        ];
    }

    public static function register(): void
    {
        FilamentIcon::register(static::map());
    }
}
