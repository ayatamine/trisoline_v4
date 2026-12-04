<?php

namespace App\Filament\Admin\Resources\ClientResource\Pages;

use Exception;
use App\Models\User;
use Filament\Actions;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Filament\Resources\Pages\CreateRecord;
use App\Notifications\WelcomeRegisteredClient;
use App\Filament\Admin\Resources\ClientResource;

class CreateClient extends CreateRecord
{
    protected static string $resource = ClientResource::class;
    protected static bool $canCreateAnother = false;

    public  function mutateFormDataBeforeCreate(array $data): array
    {
        try
        {
            DB::beginTransaction();
            $data['email_verified_at'] = now();
            $password =$data['password'] ?? Str::random(8);
            $data['password'] = bcrypt($password);
            $user = User::create($data);
            
            DB::commit();
            //send notification
            $user->notify(new WelcomeRegisteredClient($user->name,$user->email,$password));
            $data['user_id'] = $user->id;
            return $data;
        }
        catch(Exception $ex)
        {
            DB::rollBack();
            throw $ex;
        }
        
    }
}
