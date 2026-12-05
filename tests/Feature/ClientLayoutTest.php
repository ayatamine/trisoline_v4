<?php

namespace Tests\Feature;

use App\Filament\Admin\Resources\ClientResource\Pages\ViewClient;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ClientLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_view_uses_a_full_width_card_and_responsive_fields(): void
    {
        $employee = User::factory()->create(['is_admin' => true]);
        $this->artisan('app:grant-admin', ['email' => $employee->email])->assertSuccessful();
        $client = User::factory()->create(['is_admin' => false])->client()->firstOrCreate();
        $this->actingAs($employee);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        $page = Livewire::test(ViewClient::class, ['record' => $client->id])->assertOk();
        $form = $page->instance()->getSchema('form');
        $section = $form->getComponents()[0];

        $this->assertSame(1, $form->getColumns('lg'));
        $this->assertSame('full', $section->getColumnSpan('default'));
        $this->assertSame(1, $section->getColumns('default'));
        $this->assertSame(2, $section->getColumns('md'));
    }
}
