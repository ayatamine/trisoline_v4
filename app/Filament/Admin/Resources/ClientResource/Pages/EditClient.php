<?php

namespace App\Filament\Admin\Resources\ClientResource\Pages;

use Filament\Actions\ViewAction;
use Filament\Actions\DeleteAction;
use Exception;
use App\Models\User;
use Filament\Actions;
use Illuminate\Support\Facades\DB;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Admin\Resources\ClientResource;

class EditClient extends EditRecord
{
    protected static string $resource = ClientResource::class;

    public static function getNavigationLabel(): string
    {
        return trans('extra_dash.edit_client');
    }
    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
    public static function getRelations(): array
    {
        return [
            
        ];
    }

    public  function mutateFormDataBeforeFill(array $data): array
    {
        $data['name'] = $this->record->user->name;
        $data['email'] = $this->record->user->email;
       
        return $data;
        
    }
    public  function mutateFormDataBeforeSave(array $data): array
    {
        try
        {
            DB::beginTransaction();
            
            $client = $this->record;
            $client->update(['phone_number'=>$data['phone_number'],
            'country'=>$data['country'],
            'city'=>$data['city'],
            'zip_code'=>$data['zip_code'],
            'commercial_register_number'=>$data['commercial_register_number'],
            'tax_number'=>$data['tax_number'],
            'moderated_by'=>$data['moderated_by']]);

            $user = $client->user;
            
            $user->update(['name'=>$data['name'],
            'email'=>$data['email']]);
            if($data['password']) $user->update(['password'=>bcrypt($data['password'])]);

            DB::commit();
            
            return $data;
        }
        catch(Exception $ex)
        {
            DB::rollBack();
            throw $ex;
        }
        
    }
}
