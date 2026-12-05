<?php

namespace App\Filament\Client\Resources;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use App\Filament\Client\Resources\ComplaintResource\Pages\ListComplaints;
use App\Filament\Client\Resources\ComplaintResource\Pages\CreateComplaint;
use App\Filament\Client\Resources\ComplaintResource\Pages\ViewComplaint;
use App\Filament\Client\Resources\ComplaintResource\Pages\EditComplaint;
use Filament\Forms;
use Filament\Tables;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Complaint;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Infolists\Components\ViewEntry;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Client\Resources\ComplaintResource\Pages;
use App\Filament\Client\Resources\ComplaintResource\RelationManagers;

class ComplaintResource extends Resource
{
    protected static ?string $model = Complaint::class;

    protected static string | \BackedEnum | null $navigationIcon = 'icon-complaint';
    public static function getNavigationBadge(): ?string
    {
        return Complaint::query()->whereUserId(request()->user()?->id)->count();
    }
    public static function getNavigationBadgeColor(): ?string
    {
        return  "warning";
    }
    public static function getModelLabel():string
    {
        return trans_choice('dash.complaint',number: 1);
    }
    public static function getNavigationLabel():string
    {
        return trans_choice('dash.complaint',number: 2);
    }

    public static function getPluralModelLabel():string
    {
        return trans_choice('dash.complaint',2);
    }
    public static function form(Schema $schema): Schema
    {
        // 'order_id',
        // 'reason',
        // 'content',
        // 'status',
        // 'resolution_summary',
        // 'resolved_by',
        // 'user_id',
        return $schema
            ->columns(1)
            ->components([
                Section::make()
                    ->schema([
                        Select::make('type')->label(trans('dash.complaint_type'))
                                    ->options([
                                        'order'=>trans_choice('dash.order',1),
                                        'payment'=>trans_choice('payment',1),
                                        'other'=>trans('dash.other')
                                    ])
                                    ->default('other')
                                    ->disabledOn('edit')
                                    ->live(),
                        Select::make('order_id')
                                    ->label(trans_choice('dash.order',1))
                                    ->options(  Order::query()->whereClientId(auth()->user()?->client->id)->pluck('name','id'))
                                    ->visible(fn(Get $get)=> $get('type') == 'order')
                                    ->required(fn(Get $get)=> $get('type') == 'order'),
                        Select::make('payment_id')
                                    // ->relationship("payment","name")
                                    ->label(trans_choice('dash.payment',1))
                                    ->options(
                                        Payment::query()
                                            ->whereClientId(auth()->user()?->client->id)
                                            ->get()
                                            ->mapWithKeys(function ($payment) {
                                                return [
                                                    $payment->id => "{$payment->amount}$ - {$payment->transfered_at}"
                                                ];
                                            })
                                    )
                                    ->visible(fn(Get $get)=> $get('type') == 'payment')
                                    ->required(fn(Get $get)=> $get('type') == 'payment'),
                        Select::make('reason')
                                    ->label(trans('dash.complaint_reason'))
                                    ->options(
                                        [
                                            'goods not received after payment'=>'goods not received after payment',
                                            'payment not received after delivery'=>'payment not received after delivery',
                                            'communication problems'=>'communication problems',
                                            'General help'=>'General help',
                                            'other'=>'other'
                                        ]
                                    )
                                    ->live()
                                    ->required()
                                    // ->hiddenOn('edit')
                                    ,
                        TextInput::make('reason2')->label(trans('dash.complaint_reason'))
                                    ->visible(fn(Get $get)=> $get('reason') == 'other'),
                        // Forms\Components\TextInput::make('reason2')->label(trans('dash.enter_another_reason'))
                        //             ->visibleOn('edit'),
                        Textarea::make('content')->label(trans('dash.content')),
                        Textarea::make('resolution_summary')->label(trans('dash.resolution_summary'))
                                    ->visible(fn(Complaint $complaint)=> $complaint->resolution_summary != null),
                        FileUpload::make('documents')->label(trans('dash.documents'))
                                    ->directory('complaints')
                                    ->disk( 's3')
                                    ->visibility('public')
                                    ->preserveFilenames()
                                    // ->optimize('webp')
                                    ->multiple(),
                        
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->query(
                Complaint::query()->where('user_id',auth()->user()->id)
            )
            ->columns([

                TextColumn::make('id')->label(trans_choice('dash.id',1))
                ->formatStateUsing(fn(string $state,Complaint $complaint)=>"TRP".date('Y',strtotime($complaint->created_at)).$state)
                ->searchable()->sortable(),
                TextColumn::make('order.name')->label(trans_choice('dash.order_name',1))
                ->state(fn(Complaint $complaint)=>$complaint?->order_id ==null ? "/" : $complaint?->order?->name)
                ->color('info')
                ->url(fn(Complaint $complaint)=>$complaint?->order_id ==null ? null : route('filament.client.resources.orders.view', $complaint?->order?->id))
                ,
                TextColumn::make('payment.id')->label(trans_choice('dash.payment',1))
                 ->state(fn(Complaint $complaint)=>$complaint?->payment_id == null ? "/" : $complaint?->payment?->id)
                 ->color('info')
                 ->url(fn(Complaint $complaint)=>$complaint?->payment_id == null ? null : route('filament.client.resources.payments.view', $complaint?->payment?->id)),
                TextColumn::make('reason')->label(trans('dash.complaint_reason'))->searchable(),
                TextColumn::make('content')->label(trans('dash.content'))->searchable()->limit(50),
                TextColumn::make('status')->label(trans('dash.status'))
                            ->badge()
                            ->formatStateUsing(fn(string $state)=>trans('dash.'.$state))
                            ->color(fn (string $state): string => match ($state) {
                                'open' => 'primary',
                                'under_review' => 'warning',
                                'resolved' => 'success',
                                'closed' => 'danger',
                            }),
            ])
            ->filters([
                Filter::make('type')->label(trans('dash.complaint_type'))
                ->form([
                    Select::make('type')->label(trans('dash.complaint_type'))
                    ->options([
                    'order'=>trans_choice('dash.order',1),
                    'payment'=>trans_choice('payment',1),
                    'other'=>trans('dash.other')
                ])])
                ->query(function (Builder $query, array $data): Builder {
                   
                    return $query
                        ->when(
                            isset($data['type']) && $data['type'] == 'other',
                            fn (Builder $query, $date): Builder => $query->whereNull('order_id')->whereNull('payment_id'),
                        )
                        ->when(
                            isset($data['type']) && $data['type'] != 'order',
                            fn (Builder $query, $date): Builder => $query->whereNotNull('order_id'),
                        )
                        ->when(
                            isset($data['type']) && $data['type'] != 'payment',
                            fn (Builder $query, $date): Builder => $query->whereNotNull('payment_id'),
                        );
                }),
                SelectFilter::make('status')
                  ->options([
                        'open'=>trans('dash.open'),
                        'under_review'=>trans('dash.under_review'),
                        'resolved'=>trans('dash.resolved'),
                        'closed'=>trans('dash.closed')
                    ])
            ])
            ->recordActions([

                ViewAction::make(),
                EditAction::make()->visible(fn(Complaint $complaint)=>in_array($complaint->status,["open","under_review"])),
                DeleteAction::make()->visible(fn(Complaint $complaint)=>in_array($complaint->status,["open","under_review"])),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }
    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                    Section::make(trans('dash.complaint_info'))
                        ->columns(3)
                        ->headerActions([
                           
                        ])
                        ->id('main-section')
                        ->schema([ 
                            ViewEntry::make('record_details')->hiddenLabel()->view('infolists.components.view-complaint-details')->columnSpanFull(),
                        ]),
        ]);
    }
    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListComplaints::route('/'),
            'create' => CreateComplaint::route('/create'),
            'view' => ViewComplaint::route('/{record}'),
            'edit' => EditComplaint::route('/{record}/edit'),
        ];
    }
}
