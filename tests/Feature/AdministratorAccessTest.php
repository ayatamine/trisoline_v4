<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdministratorAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_verified_employee_can_be_promoted_repeatedly(): void
    {
        $employee = User::factory()->create(['is_admin' => true]);

        $this->artisan('app:grant-admin', ['email' => $employee->email])->assertSuccessful();
        $this->artisan('app:grant-admin', ['email' => $employee->email])->assertSuccessful();
        $employee->refresh();

        $this->assertTrue($employee->hasRole('super-admin'));
        $this->assertTrue($employee->can('view_any_user'));
        $this->assertTrue($employee->can('manage_discussion_order'));
        $this->assertFalse(User::factory()->create(['is_admin' => true])->can('view_any_user'));
        \Filament\Facades\Filament::setCurrentPanel(\Filament\Facades\Filament::getPanel('admin'));
        $this->actingAs($employee);
        foreach ([
            \App\Filament\Admin\Widgets\AdminStateOverview::class,
            \App\Filament\Admin\Widgets\LatestOrders::class,
            \App\Filament\Admin\Widgets\LatestPayments::class,
            \App\Filament\Admin\Widgets\AdminOrdersChart::class,
            \App\Filament\Admin\Widgets\ContainerChart::class,
        ] as $widget) {
            \Livewire\Livewire::withoutLazyLoading()->test($widget)->assertOk();
        }
        $this->actingAs($employee)->get('/admin')->assertOk()->assertSeeLivewire(\App\Filament\Admin\Widgets\AdminStateOverview::class);
    }

    public function test_client_cannot_be_promoted_by_the_command(): void
    {
        $client = User::factory()->create(['is_admin' => false]);

        $this->artisan('app:grant-admin', ['email' => $client->email])->assertFailed();
        $this->assertFalse($client->fresh()->hasRole('super-admin'));
    }
}
