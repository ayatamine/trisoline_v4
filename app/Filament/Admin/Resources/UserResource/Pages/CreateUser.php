<?php

namespace App\Filament\Admin\Resources\UserResource\Pages;

use Illuminate\Database\Eloquent\Model;
use Exception;
use App\Models\User;
use Filament\Actions;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Filament\Resources\Pages\CreateRecord;
use App\Filament\Admin\Resources\UserResource;
use BezhanSalleh\FilamentShield\Support\Utils;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;
    protected static bool $canCreateAnother = false;
    public Collection $permissions;
    public string $guard_name="web";
    public  function handleRecordCreation(array $data): Model
    {
        try
        {
           
            DB::beginTransaction();
            $data['is_admin'] = true;
            $data['email_verified_at'] = now();
            if(isset($data['password'])) $data['password'] = bcrypt($data['password']);
            $user = User::create($data);
       
            DB::commit();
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
            

            return $user;
        }
        catch(Exception $ex)
        {
            DB::rollBack();
            throw $ex;
        }
        
    }


    protected function afterCreate(): void
    {
        $permissionModels = collect();
        $this->permissions->each(function ($permission) use ($permissionModels) {
            $permissionModels->push(Utils::getPermissionModel()::firstOrCreate([
                /** @phpstan-ignore-next-line */
                'name' => $permission,
                'guard_name' => $this->guard_name,
            ]));
        });

        $this->record->syncPermissions($permissionModels);
    }
}