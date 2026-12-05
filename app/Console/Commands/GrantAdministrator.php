<?php

namespace App\Console\Commands;

use App\Models\User;
use BezhanSalleh\FilamentShield\Facades\FilamentShield;
use Filament\Facades\Filament;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class GrantAdministrator extends Command
{
    protected $signature = 'app:grant-admin {email : Existing verified employee email}';

    protected $description = 'Grant full administrator access to an existing verified employee';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (! $user || ! $user->is_admin || ! $user->hasVerifiedEmail()) {
            $this->error('The email must belong to an existing verified employee account.');

            return self::FAILURE;
        }

        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $permissions = FilamentShield::getEntitiesPermissions() ?? [];

        DB::transaction(function () use ($user, $permissions): void {
            foreach ($permissions as $name) {
                Permission::findOrCreate($name, 'web');
            }

            $role = Role::findOrCreate('super-admin', 'web');
            $role->givePermissionTo(Permission::where('guard_name', 'web')->get());
            $user->assignRole($role);
        });

        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $this->info('Administrator access granted. Sign out and sign in again.');

        return self::SUCCESS;
    }
}
