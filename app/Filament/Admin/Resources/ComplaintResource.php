<?php

namespace App\Filament\Admin\Resources;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\Action;
use Filament\Schemas\Components\Utilities\Get;
use Exception;
use App\Filament\Admin\Resources\ComplaintResource\Pages\ListComplaints;
use App\Filament\Admin\Resources\ComplaintResource\Pages\CreateComplaint;
use App\Filament\Admin\Resources\ComplaintResource\Pages\ViewComplaint;
use App\Filament\Admin\Resources\ComplaintResource\Pages\EditComplaint;
use Filament\Forms;
use Filament\Tables;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Complaint;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\DB;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Infolists\Components\ViewEntry;
use App\Notifications\UpdateComplaintNotification;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Admin\Resources\ComplaintResource\Pages;

class ComplaintResource extends Resource
{
    protected static ?string $model = Complaint::class;

    protected static string | \BackedEnum | null $navigationIcon = 'icon-complaint';
    public  static function getNavigationGroup():string
    {
            return trans('dash.clients_area');
    }
    public static function getNavigationBadge(): ?string
    {
        return Complaint::count();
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
    public static function canCreate():bool
    {
        return false;
    }
public static function form(Schema $schema): Schema
    {

        return $schema
            ->columns(1)
            ->components([
                Section::make()
                    ->schema([
  
                        
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label(trans('dash.id'))
                ->formatStateUsing(fn(Complaint $complaint)=>"TRSC".date('Y',strtotime($complaint?->created_at)).$complaint?->id),
                TextColumn::make('order.name')->label(trans_choice('dash.order_name',1))
                ->state(fn(Complaint $complaint)=>$complaint?->order_id ==null ? "/" : $complaint?->order?->name),
                TextColumn::make('payment.full_title')->label(trans_choice('dash.payment',1))
                 ->state(fn(Complaint $complaint)=>$complaint?->payment_id == null ? "/" : $complaint?->payment?->name),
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
                DeleteAction::make(),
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
                            Action::make('updateStatus')
                            ->visible(auth()->user()->can('update_status_complaint'))
                            ->label(trans('dash.updateStatus'))
                            ->schema([
                                Select::make('status')
                                        ->label(trans('dash.status'))
                                        ->options(function(Complaint $order){
                                            $statuses = [
                                                'under_review' => trans('dash.under_review'),
                                                'resolved' => trans('dash.resolved'),
                                                'closed' => trans('dash.closed'),
                                            ];
                                            
                                            return $statuses;
                                        })
                                        ->live(),
                                Textarea::make('resolution_summary')
                                ->label(trans('dash.resolution_summary'))
                                ->visible(fn(Get $get) => $get('status') == "resolved")
                            ])
                            ->action(function (array $data,Complaint $record): void {
                                try{
                                    DB::beginTransaction();
                                    $message =  trans('dash.you_complaint_is_closed_now');
                                    if($data['status'] == "resolved") {
                                        $message = trans('dash.you_complaint_is_marked_as_resolved');
                                        $data['resolved_at'] = now();
                                        $data['resolution_summary'] = $data['resolution_summary'] ?? "";
                                    }elseif ($data['status'] == "under_review") {
                                        $message  = trans('dash.you_complaint_is_uner_review');
                                        $data['resolved_at'] = null;
                                        $data['resolution_summary'] = null;
                                    }
                                    
                                    $record->update($data);
                                    DB::commit();

                                    $record->user->notify( new   UpdateComplaintNotification($record,$message));
                                    
                                    Notification::make()
                                    ->title($message)
                                    ->icon('heroicon-o-document-text')
                                    ->iconColor('success')
                                    ->send();
                                }catch(Exception $ex)
                                {
                                    DB::rollBack();
                                    Notification::make()
                                    ->title($ex->getMessage())
                                    ->icon('heroicon-o-document-text')
                                    ->iconColor('danger')
                                    ->send();
                                }
                            }),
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
