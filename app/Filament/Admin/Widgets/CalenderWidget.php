<?php

namespace App\Filament\Admin\Widgets;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms;
use App\Models\Event;
use Filament\Widgets\Widget;
use Illuminate\Database\Eloquent\Model;
use Saade\FilamentFullCalendar\Actions\EditAction;
use Saade\FilamentFullCalendar\Actions\CreateAction;
use Saade\FilamentFullCalendar\Actions\DeleteAction;
use Saade\FilamentFullCalendar\Widgets\FullCalendarWidget;

class CalenderWidget extends FullCalendarWidget
{
    protected ?string $pollingInterval = '15s';
    protected static ?string $chartId = 'Events';
    protected int | string | array $columnSpan = 'full';
    protected static ?string $maxHeight = '300px';
    protected static ?int $sort = 8;
    public Model | string | null $model = Event::class;
    public function fetchEvents(array $fetchInfo): array
    {
        
        return Event::query()
            ->where('start', '>=', $fetchInfo['start'])
            ->where('end', '<=', $fetchInfo['end'])
            ->get()
            ->map(
                fn (Event $event) => [
                    'id' => $event->id,
                    'title' => $event->name,
                    'start' => $event->start,
                    'end' => $event->end,
                    'allDay' => $event->allDay
                ]
            )
            ->all();
    }

    protected function headerActions(): array
    {
        return [
            CreateAction::make()
                ->label('Create event') // change the label of the button
                ->mountUsing(
                    function (Schema $schema, array $arguments) {
                        
                        $schema->fill([
                            'name' => $arguments['name'] ?? null, // if a date is selected it will autofill
                            'start' => $arguments['start'] ?? null, // if a date is selected it will autofill
                            'end' => $arguments['end'] ?? null,
                            'allDay' => true, // the default is an all day event
                        ]);
                    }
                )
        ];
    }
    public function getFormSchema(): array
    {
        return [
            TextInput::make('name')->label(trans('dash.name')),
 
            Grid::make()
                ->schema([
                    DateTimePicker::make('start')->label(trans('dash.starts_at')),
 
                    DateTimePicker::make('end')->label(trans('dash.ends_at')),
                ]),
        ];
    }
    protected function modalActions(): array
    {
        return [
            EditAction::make()
                ->mountUsing(
                    function (Event $record, Schema $schema, array $arguments) {
                        $schema->fill([
                            'title' => $record->name,
                            'start' => $record->start,
                            'end'   => $record->end,
                            'allDay' => $record->allDay,
                        ]);
                    }
                ),
            DeleteAction::make(),
        ];
    }
    public function eventDidMount(): string
{
    return <<<JS
        function({ event, timeText, isStart, isEnd, isMirror, isPast, isFuture, isToday, el, view }){
            el.setAttribute("x-tooltip", "tooltip");
            el.setAttribute("x-data", "{ tooltip: '"+event.name+"' }");
        }
    JS;
}
}
