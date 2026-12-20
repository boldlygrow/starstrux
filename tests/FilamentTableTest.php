<?php

/*
 * Runs a real Filament table through Starstrux's overridden table view, at the Filament version composer.json pins,
 * with the design system's record menu, header actions, exports, column search and filters.
 */

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Filament\Tables\TableComponent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use BoldlyGrow\Starstrux\Filament\Events\TableExported;
use BoldlyGrow\Starstrux\Filament\ExportActions;
use BoldlyGrow\Starstrux\Filament\HeaderActions;
use BoldlyGrow\Starstrux\Filament\RecordActions;
use Symfony\Component\Yaml\Yaml;

class Person extends Model
{
    protected $table = 'people';

    protected $guarded = [];
}

class PeopleTable extends TableComponent
{
    public function table(Table $table): Table
    {
        return $table
            ->query(Person::query())
            ->heading('Directory Users')
            ->description('Everyone your sources know about.')
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('department')->badge()->searchable(isIndividual: true),
            ])
            ->filters([
                SelectFilter::make('department')->options(['Engineering' => 'Engineering', 'Finance' => 'Finance']),
            ])
            ->recordActions(RecordActions::menu([
                Action::make('view')->label('View')->url(fn (Person $record) => '/people/' . $record->id),
            ]))
            ->headerActions([
                HeaderActions::link('Read the Docs', 'https://docs.example.com', icon: 'phosphor-book-open-text'),
                ...ExportActions::menu(),
            ]);
    }

    public function render(): string
    {
        return '<div>{{ $this->table }}</div>';
    }
}

// The same table as a table-only page, whose heading is the page's title
class PeoplePageTable extends PeopleTable
{
    public function table(Table $table): Table
    {
        return parent::table($table)->rootHeadingLevel(1);
    }
}

class PeopleTitleTable extends PeopleTable
{
    public function table(Table $table): Table
    {
        return parent::table($table)->pageTitle();
    }
}

class PeopleLinkTable extends TableComponent
{
    public function table(Table $table): Table
    {
        return $table
            ->query(Person::query())
            ->heading('Directory Users')
            ->recordUrl(fn (Person $record): string => '/people/' . $record->id)
            ->columns([
                TextColumn::make('name'),
                TextColumn::make('nickname')->label('Nickname')->getStateUsing(fn (): ?string => null),
                TextColumn::make('manager')->label('Manager')->getStateUsing(fn (): ?string => null)->placeholder('No manager'),
            ]);
    }

    public function render(): string
    {
        return '<div>{{ $this->table }}</div>';
    }
}

// A table whose rows preview in a drawer, with the record's page and a copy-link button in the drawer's header
class PeoplePreviewTable extends TableComponent
{
    public function table(Table $table): Table
    {
        return $table
            ->query(Person::query())
            ->heading('Directory Users')
            ->recordAction('preview')
            ->columns([TextColumn::make('name')])
            ->recordActions(RecordActions::menu([
                RecordActions::preview(
                    content: fn (Person $record) => new Illuminate\Support\HtmlString('<p>Works in ' . e($record->department) . '</p>'),
                    url: fn (Person $record): string => '/people/' . $record->id,
                    recordLabel: 'Person',
                    heading: fn (Person $record): string => $record->name,
                ),
                RecordActions::view(url: fn (Person $record): string => '/people/' . $record->id, recordLabel: 'Person'),
            ]));
    }

    public function render(): string
    {
        return '<div>{{ $this->table }}<x-filament-actions::modals /></div>';
    }
}

beforeEach(function () {
    config(['database.default' => 'testing', 'database.connections.testing' => ['driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '']]);
    Schema::create('people', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('department');
        $table->timestamps();
    });
    Person::create(['name' => 'Ada Lovelace', 'department' => 'Engineering']);
    Person::create(['name' => 'Grace Hopper', 'department' => 'Engineering']);
    Person::create(['name' => 'Mary Jackson', 'department' => 'Finance']);
});

it('renders a table through the overridden view', function () {
    Livewire::test(PeopleTable::class)
        ->assertSuccessful()
        ->assertSee('Directory Users')
        ->assertSee('Ada Lovelace')
        ->assertSee('Mary Jackson')
        ->assertSee('Export CSV')
        ->assertSee('Read the Docs');
});

it('searches, filters and sorts through the overridden view', function () {
    Livewire::test(PeopleTable::class)
        ->set('tableSearch', 'Grace')
        ->assertSee('Grace Hopper')
        ->assertDontSee('Ada Lovelace')
        ->set('tableSearch', '')
        ->set('tableFilters.department.value', 'Finance')
        ->assertSee('Mary Jackson')
        ->assertDontSee('Grace Hopper')
        ->call('sortTable', 'name', 'desc')
        ->assertSuccessful();
});

it('says no matches when a search empties the table, which only the overridden view does', function () {
    Livewire::test(PeopleTable::class)
        ->set('tableSearch', 'Nobody')
        ->assertSuccessful()
        ->assertDontSee('Ada Lovelace')
        ->assertSee('No records found that match your filters or search criteria.');
});

it('makes a table-only page\'s heading its h1, and moves the headings inside the table down a level', function () {
    $page = Livewire::test(PeoplePageTable::class)->set('tableSearch', 'Nobody')->html();
    $tab = Livewire::test(PeopleTable::class)->set('tableSearch', 'Nobody')->html();

    expect($page)->toMatch('/<h1\s+class="fi-ta-header-heading"[^>]*>\s*Directory Users\s*<\/h1>/')
        ->toMatch('/<h2[^>]*fi-ta-empty-state-heading/')
        ->and($tab)->toMatch('/<h2\s+class="fi-ta-header-heading"/')
        ->not->toContain('<h1');
});

it('makes the heading the page title with pageTitle(), the same as rootHeadingLevel(1)', function () {
    $table = Livewire::test(PeopleTable::class)->instance()->getTable();

    expect($table->pageTitle()->getRootHeadingLevel())->toBe(1)
        ->and($table->pageTitle(false)->getRootHeadingLevel())->toBe(2);

    $html = Livewire::test(PeopleTitleTable::class)->set('tableSearch', 'Nobody')->html();

    expect($html)->toMatch('/<h1\s+class="fi-ta-header-heading"[^>]*>\s*Directory Users\s*<\/h1>/')
        ->toMatch('/<h2[^>]*fi-ta-empty-state-heading/');
});

it('names an empty cell that opens the record, so its link has an accessible name', function () {
    $html = Livewire::test(PeopleLinkTable::class)->html();

    expect(substr_count($html, '<span class="sr-only">Nickname: none</span>'))->toBe(3)
        ->and($html)->not->toContain('Manager: none')
        ->and($html)->toContain('No manager')
        ->and($html)->not->toContain('Name: none');
});

it('names the record actions column in its header cell, as text a screen reader can read', function () {
    expect(Livewire::test(PeopleTable::class)->html())
        ->toMatch('/<th\\s+scope="col"\\s+class="fi-ta-actions-header-cell fi-ta-empty-header-cell"\\s*>\\s*<span class="sr-only">Actions?<\\/span>/');
});

/**
 * What an export button downloads for the table as it stands, and the event it fired
 *
 * @return array{0: string, 1: TableExported}
 */
function exportTable(string $format, ?Closure $prepare = null): array
{
    Event::fake([TableExported::class]);
    $table = Livewire::test(PeopleTable::class);
    $prepare && $prepare($table);

    $response = ExportActions::download($table->instance(), $format);
    ob_start();
    $response->sendContent();
    $body = (string) ob_get_clean();

    $events = Event::dispatched(TableExported::class);

    return [$body, $events[0][0]];
}

it('exports the rows and columns on screen as YAML a parser reads back exactly', function () {
    [$body, $event] = exportTable('yaml', fn ($table) => $table->set('tableFilters.department.value', 'Engineering'));

    expect(Yaml::parse($body))->toBe([
        ['name' => 'Ada Lovelace', 'department' => 'Engineering'],
        ['name' => 'Grace Hopper', 'department' => 'Engineering'],
    ])
        ->and($event->format)->toBe('yaml')
        ->and($event->rows)->toBe(2)
        ->and($event->columns)->toBe(['name', 'department']);
});

it('keeps values YAML would otherwise misread as strings, and quotes keys it would misread', function () {
    Person::query()->delete();
    $names = ['yes', "- not a list: or a map #", 'null', "Line one\nLine two", '@handle', '"quoted" \\ back', '0123', 'Zoë 🚀'];
    foreach ($names as $name) {
        Person::create(['name' => $name, 'department' => 'Engineering']);
    }

    [$body] = exportTable('yaml');

    expect(array_column(Yaml::parse($body), 'name'))->toBe(Person::query()->orderBy('id')->pluck('name')->all())
        ->and(array_column(Yaml::parse($body), 'name'))->each->toBeString();

    $reflection = new ReflectionMethod(ExportActions::class, 'yamlItem');
    expect(Yaml::parse($reflection->invoke(null, ['yes' => 1, 'odd key' => true, 'tags' => ['a', 'b'], 'when' => null])))
        ->toBe([['yes' => 1, 'odd key' => true, 'tags' => ['a', 'b'], 'when' => null]]);
});

it('exports an empty YAML list when nothing matches', function () {
    [$body, $event] = exportTable('yaml', fn ($table) => $table->set('tableSearch', 'Nobody'));

    expect(Yaml::parse($body))->toBe([])
        ->and($event->rows)->toBe(0);
});

it('offers YAML next to CSV and JSON', function () {
    Livewire::test(PeopleTable::class)->assertSee('Export YAML');
});

it('sets the table heading in the title size and weight, like card titles', function () {
    expect((string) file_get_contents(__DIR__ . '/../resources/css/components/filament.css'))
        ->toMatch('/\.fi-ta-header-heading \{[^}]*font-size: var\(--text-title\);[^}]*font-weight: var\(--text-title--font-weight\);/');
});

it('labels the export buttons with their format, and names them Export {format}', function () {
    $actions = ExportActions::make();

    expect(array_map(fn (Action $action): string => $action->getLabel(), $actions))->toBe(['CSV', 'JSON', 'YAML'])
        ->and(array_map(fn (Action $action): ?string => $action->getTooltip(), $actions))->toBe(['Export CSV', 'Export JSON', 'Export YAML']);
});

it('puts the exports in one Export menu with a cloud icon, each named Export {format}', function () {
    [$menu] = ExportActions::menu();

    expect($menu)->toBeInstanceOf(ActionGroup::class)
        ->and($menu->getLabel())->toBe('Export')
        ->and($menu->getIcon())->toBe('phosphor-cloud-arrow-down')
        ->and(array_map(fn (Action $action): string => $action->getName(), array_values($menu->getActions())))->toBe(['exportCsv', 'exportJson', 'exportYaml'])
        ->and(array_map(fn (Action $action): ?string => $action->getTooltip(), array_values($menu->getActions())))->toBe(['Export CSV', 'Export JSON', 'Export YAML']);
});

it('hides the Export menu from someone who may not export', function () {
    expect(ExportActions::menu(authorize: fn (): bool => false)[0]->isHidden())->toBeTrue()
        ->and(ExportActions::menu(authorize: fn (): bool => true)[0]->isHidden())->toBeFalse();
});

it('renders the Export menu on a table, with its formats inside it', function () {
    Livewire::test(PeopleTable::class)
        ->assertSee('Export')
        ->assertSee('Export CSV')
        ->assertTableActionExists('exportCsv');
});

it('offers Preview in Sidebar and View on the record menu', function () {
    Livewire::test(PeoplePreviewTable::class)
        ->assertSee('Preview in Sidebar')
        ->assertSee('View Person');
});

it('previews a record in a drawer with View and Copy Link beside the close button, and no footer', function () {
    $ada = Person::query()->where('name', 'Ada Lovelace')->firstOrFail();
    $action = RecordActions::preview(
        content: fn (Person $record) => new Illuminate\Support\HtmlString('<p>Works in ' . e($record->department) . '</p>'),
        url: fn (Person $record): string => '/people/' . $record->id,
        recordLabel: 'Person',
        heading: fn (Person $record): string => $record->name,
    )->record($ada);

    $html = $action->getModalContent()->toHtml();

    expect($action->isModalSlideOver())->toBeTrue()
        ->and($action->getModalHeading())->toBe('Ada Lovelace')
        ->and($html)->toContain('Works in Engineering')
        ->toContain('x-data="copyLink" data-url="/people/' . $ada->getKey() . '"')
        ->toContain('aria-label="View Person"')
        ->toContain('aria-label="Copy Link"')
        ->and($action->getVisibleModalFooterActions())->toBe([]);
});

it('leaves the drawer tools out when the record has no page', function () {
    $action = RecordActions::preview(content: fn (Person $record) => new Illuminate\Support\HtmlString('<p>Body</p>'))
        ->record(Person::query()->firstOrFail());

    expect($action->getModalContent()->toHtml())->toBe('<p>Body</p>');
});

it('links View {Record} to the record\'s page', function () {
    $ada = Person::query()->where('name', 'Ada Lovelace')->firstOrFail();
    $action = RecordActions::view(url: fn (Person $record): string => '/people/' . $record->id, recordLabel: 'Person')->record($ada);

    expect($action->getLabel())->toBe('View Person')
        ->and($action->getUrl())->toBe('/people/' . $ada->getKey())
        ->and($action->getIcon())->toBe('phosphor-frame-corners');
});

it('makes every select filter Filament\'s own select, with ternaries saying All', function () {
    $select = SelectFilter::make('department')->options(['Engineering' => 'Engineering']);
    $ternary = Filament\Tables\Filters\TernaryFilter::make('is_frozen');

    expect($select->isNative())->toBeFalse()
        ->and($ternary->isNative())->toBeFalse()
        ->and($ternary->getPlaceholder())->toBe('All')
        ->and(SelectFilter::make('kept')->native()->isNative())->toBeTrue();
});
