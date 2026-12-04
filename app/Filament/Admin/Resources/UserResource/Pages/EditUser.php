<?php

namespace App\Filament\Admin\Resources\UserResource\Pages;

use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Illuminate\Database\Eloquent\Model;
use Exception;
use Filament\Actions;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Admin\Resources\UserResource;
use BezhanSalleh\FilamentShield\Support\Utils;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;
    public Collection $permissions;
    public string $guard_name="web";
    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ViewAction::make(),
        ];
    }
    public  function handleRecordUpdate(Model $record, array $data): Model
    {
        try
        {
           
            DB::beginTransaction();
            $data['is_admin'] = true;
            $data['password'] = isset($data['password']) ? bcrypt($data['password']) : $record->password;
            $record->update($data);
            unset($data['name'],$data['password'],$data['email']);
            
            $this->permissions = collect($data)
            ->filter(function ($permission, $key) {
                return isset($permission) && ! in_array($key, ['name', 'password', 'email', Utils::getTenantModelForeignKey()]);
            })
            ->values()
            ->flatten()
            ->unique();
            
            if (Arr::has($data, Utils::getTenantModelForeignKey())) {
                return Arr::only($data, ['name', 'guard_name', Utils::getTenantModelForeignKey()]);
            }
    
            DB::commit();
            
            return $record;
        }
        catch(Exception $ex)
        {
            DB::rollBack();
            throw $ex;
        }
        
    }
    protected function afterSave(): void
    {
        $permissionModels = collect();
        
        $this->permissions->each(function ($permission) use ($permissionModels) {
            $permissionModels->push(Utils::getPermissionModel()::firstOrCreate([
                'name' => $permission,
                'guard_name' => $this->guard_name,
            ]));
        });

        $this->record->syncPermissions($permissionModels);
    }
}
