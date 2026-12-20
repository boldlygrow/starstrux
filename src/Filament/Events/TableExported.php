<?php

namespace BoldlyGrow\Starstrux\Filament\Events;

use Illuminate\Foundation\Events\Dispatchable;

/**
 * A user downloaded a table export (ExportActions). Fired after the file is
 * written. Listen for it in the app to write an audit entry — exports carry
 * identity data out of the product.
 */
class TableExported
{
    use Dispatchable;

    /**
     * @param  string  $table  The table heading (or the export's base filename).
     * @param  'csv'|'json'  $format
     * @param  int  $rows  Rows written.
     * @param  list<string>  $columns  Column names written, in order.
     * @param  int|string|null  $userId  The signed-in user, if any.
     */
    public function __construct(
        public readonly string $table,
        public readonly string $format,
        public readonly int $rows,
        public readonly array $columns,
        public readonly int|string|null $userId,
    ) {}
}
