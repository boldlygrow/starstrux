<?php

namespace BoldlyGrow\Starstrux\Filament;

use BackedEnum;
use Closure;
use DateTimeInterface;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Support\Contracts\HasLabel;
use Filament\Tables\Columns\Column;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Contracts\Support\Arrayable;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use InvalidArgumentException;
use BoldlyGrow\Starstrux\Filament\Events\TableExported;
use Symfony\Component\HttpFoundation\StreamedResponse;
use UnitEnum;

/**
 * Header actions that download what the table shows: the rows that match the
 * current search, column searches and filters, in the current sort order,
 * with the columns that are currently visible (toggled-off columns are left
 * out). Every table page gets them, as one Export menu:
 *
 *     ->headerActions([...ExportActions::menu()])
 *
 * make() gives the same three as separate buttons, for a band with room.
 *
 * CSV: a header row of column labels, UTF-8 with a BOM (so Excel reads names
 * with accents), and cells that would start a spreadsheet formula
 * (= + - @ tab CR) prefixed with an apostrophe — exported identity data must
 * not execute when someone opens the file.
 *
 * JSON: an array of objects keyed by column name (the stable machine name,
 * not the label). Dates are ISO 8601; enums export their label.
 *
 * YAML: the same records as JSON, as a list of mappings. Every value is
 * written as JSON, which YAML 1.2 reads as a double-quoted string or a flow
 * collection, so no value (a name with ': ', a leading '-', "yes", a
 * newline) can break the document or change type. Keys stay plain unless
 * YAML would read them as something else.
 *
 * All three stream from a lazy query in chunks, inside the request. Livewire
 * buffers a download before sending it, so this suits tables up to tens of
 * thousands of rows; beyond that, move to Filament's queued exports.
 *
 * Each download fires Events\TableExported (who, which table, format, row
 * count) once the file is written, for the app's audit log.
 */
class ExportActions
{
    /** Cells starting with these characters are formulas in Excel / Sheets. */
    private const FORMULA_PREFIXES = ['=', '+', '-', '@', "\t", "\r"];

    /** Plain keys YAML 1.1 parsers read as booleans or null, so they're quoted. */
    private const YAML_RESERVED_KEYS = ['y', 'n', 'yes', 'no', 'true', 'false', 'on', 'off', 'null', '~'];

    private const JSON_FLAGS = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR;

    /**
     * The table's export buttons, in order. Each is a small button labelled
     * with its format (CSV, JSON, YAML); "Export CSV" is its tooltip and
     * accessible name.
     *
     * @param  string|null  $filename  Base filename (no extension, no date). Defaults to the table heading.
     * @param  key-of<HeaderActions::STYLES>  $style  Button style for both.
     * @return list<Action>
     */
    public static function make(?string $filename = null, string $style = 'secondary'): array
    {
        return [
            static::csv($filename, $style),
            static::json($filename, $style),
            static::yaml($filename, $style),
            // Export to Google Sheets — placeholder, not built yet. The plan:
            // the same rows and columns as csv() / json(), written to a new
            // sheet in the signed-in user's Google Drive through the
            // workspace's Google integration (OAuth with the Sheets scope),
            // then a toast linking to the sheet.
            //
            // Action::make('exportGoogleSheets')
            //     ->label('Export to Google Sheets')
            //     ->icon('phosphor-google-drive-logo')
            //     ->action(fn (HasTable $livewire) => …),
            // styled with HeaderActions::style(…, $style) like the others.
        ];
    }

    /**
     * The table's exports as one Export menu: a cloud-arrow-down dropdown
     * button with CSV, JSON and YAML in it, so the band has one button for
     * downloads rather than three. Each item is named Export {format}, and
     * the menu hides when every item is hidden, such as when `$authorize`
     * says no.
     *
     * @param  string|null  $filename  Base filename (no extension, no date). Defaults to the table heading.
     * @param  key-of<HeaderActions::STYLES>  $style  The menu button's style.
     * @param  (Closure(): bool)|null  $authorize  Whether the user may export.
     * @return list<ActionGroup>
     */
    public static function menu(?string $filename = null, string $style = 'secondary', ?Closure $authorize = null): array
    {
        [$color, $outlined] = HeaderActions::STYLES[$style]
            ?? throw new InvalidArgumentException("Unknown button style [{$style}]. Use one of: " . implode(', ', array_keys(HeaderActions::STYLES)) . '.');

        $items = array_map(
            fn (Action $action): Action => $authorize === null ? $action : $action->authorize($authorize),
            [
                static::format('csv', 'CSV', 'phosphor-file-csv', $filename),
                static::format('json', 'JSON', 'phosphor-brackets-curly', $filename),
                static::format('yaml', 'YAML', 'phosphor-file-code', $filename),
            ],
        );

        return [
            ActionGroup::make($items)
                ->label('Export')
                ->icon('phosphor-cloud-arrow-down')
                ->tooltip('Export the Rows Shown')
                ->button()
                ->color($color)
                ->outlined($outlined)
                ->size('sm'),
        ];
    }

    /** @param  key-of<HeaderActions::STYLES>  $style */
    public static function csv(?string $filename = null, string $style = 'secondary'): Action
    {
        return HeaderActions::style(static::format('csv', 'CSV', 'phosphor-file-csv', $filename)->size('sm'), $style);
    }

    /** @param  key-of<HeaderActions::STYLES>  $style */
    public static function json(?string $filename = null, string $style = 'secondary'): Action
    {
        return HeaderActions::style(static::format('json', 'JSON', 'phosphor-brackets-curly', $filename)->size('sm'), $style);
    }

    /** @param  key-of<HeaderActions::STYLES>  $style */
    public static function yaml(?string $filename = null, string $style = 'secondary'): Action
    {
        return HeaderActions::style(static::format('yaml', 'YAML', 'phosphor-file-code', $filename)->size('sm'), $style);
    }

    /**
     * One format's export action, unstyled: `exportCsv`, `exportJson` or
     * `exportYaml`, labelled with the format, named Export {format}.
     */
    private static function format(string $format, string $label, string $icon, ?string $filename): Action
    {
        return Action::make('export' . Str::studly($format))
            ->label($label)
            ->tooltip('Export ' . $label)
            ->extraAttributes(['aria-label' => 'Export ' . $label])
            ->icon($icon)
            ->action(fn (HasTable $livewire): StreamedResponse => static::download($livewire, $format, $filename));
    }

    public static function download(HasTable $livewire, string $format, ?string $filename = null): StreamedResponse
    {
        $table = $livewire->getTable();
        $heading = $table->getHeading();
        $heading = $heading instanceof Htmlable ? strip_tags($heading->toHtml()) : (string) $heading;
        $base = Str::slug($filename ?? ($heading !== '' ? $heading : 'export'));
        $name = $base . '-' . now()->format('Y-m-d') . '.' . $format;

        /** @var array<string, Column> $columns */
        $columns = $table->getVisibleColumns();
        $query = $livewire->getFilteredSortedTableQuery();

        // lazy() pages by offset and needs a stable order.
        if ($query && empty($query->getQuery()->orders)) {
            $query->orderBy($query->getModel()->getQualifiedKeyName());
        }

        return response()->streamDownload(function () use ($columns, $query, $format, $heading, $base): void {
            $out = fopen('php://output', 'w');
            $count = 0;

            if ($format === 'csv') {
                fwrite($out, "\xEF\xBB\xBF");
                fputcsv($out, array_map(fn (Column $column): string => static::text($column->getLabel()), array_values($columns)), escape: '');
            } elseif ($format === 'json') {
                fwrite($out, '[');
            }

            foreach ($query?->lazy(500) ?? [] as $record) {
                $row = static::row($columns, $record);

                if ($format === 'csv') {
                    fputcsv($out, array_map(static::csvCell(...), array_values($row)), escape: '');
                } elseif ($format === 'yaml') {
                    fwrite($out, static::yamlItem($row));
                } else {
                    fwrite($out, ($count ? ',' : '') . "\n" . json_encode($row, self::JSON_FLAGS));
                }

                $count++;
            }

            if ($format === 'json') {
                fwrite($out, ($count ? "\n" : '') . ']');
            } elseif ($format === 'yaml' && $count === 0) {
                fwrite($out, "[]\n");
            }

            fclose($out);

            event(new TableExported(
                table: $heading !== '' ? $heading : $base,
                format: $format,
                rows: $count,
                columns: array_keys($columns),
                userId: auth()->id(),
            ));
        }, $name, [
            'Content-Type' => match ($format) {
                'csv' => 'text/csv; charset=UTF-8',
                'yaml' => 'application/yaml; charset=UTF-8',
                default => 'application/json',
            },
        ]);
    }

    /**
     * One record as [column name => plain value], using each column's own
     * state (relationships, accessors, getStateUsing()) so the file matches
     * the table.
     *
     * @param  array<string, Column>  $columns
     * @return array<string, mixed>
     */
    private static function row(array $columns, Model $record): array
    {
        $row = [];

        foreach ($columns as $name => $column) {
            $row[$name] = static::plain($column->record($record)->getState());
            $column->clearCachedState(); // columns cache state per record key
        }

        return $row;
    }

    private static function plain(mixed $value): mixed
    {
        return match (true) {
            $value instanceof HasLabel => static::text($value->getLabel()),
            $value instanceof BackedEnum => $value->value,
            $value instanceof UnitEnum => $value->name,
            $value instanceof DateTimeInterface => $value->format(DATE_ATOM),
            $value instanceof Arrayable => array_map(static::plain(...), $value->toArray()),
            is_array($value) => array_map(static::plain(...), $value),
            $value instanceof Htmlable => strip_tags($value->toHtml()),
            is_object($value) && method_exists($value, '__toString') => (string) $value,
            default => $value,
        };
    }

    /**
     * One record as a YAML list item: a block mapping of column name to value, each value written as JSON
     *
     * @param  array<string, mixed>  $row
     */
    private static function yamlItem(array $row): string
    {
        if ($row === []) {
            return "- {}\n";
        }

        $lines = [];

        foreach ($row as $name => $value) {
            $lines[] = ($lines === [] ? '- ' : '  ') . static::yamlKey((string) $name) . ': ' . json_encode($value, self::JSON_FLAGS);
        }

        return implode("\n", $lines) . "\n";
    }

    private static function yamlKey(string $name): string
    {
        return preg_match('/^[A-Za-z_][A-Za-z0-9_.\-]*$/', $name) === 1 && ! in_array(strtolower($name), self::YAML_RESERVED_KEYS, true)
            ? $name
            : json_encode($name, self::JSON_FLAGS);
    }

    private static function csvCell(mixed $value): string
    {
        if (is_array($value)) {
            $value = implode(', ', array_map(fn ($item): string => is_scalar($item) || $item === null ? (string) $item : json_encode($item), $value));
        }

        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }

        $value = (string) $value;

        if ($value !== '' && in_array($value[0], self::FORMULA_PREFIXES, true)) {
            return "'" . $value;
        }

        return $value;
    }

    private static function text(mixed $value): string
    {
        return $value instanceof Htmlable ? strip_tags($value->toHtml()) : (string) $value;
    }
}
