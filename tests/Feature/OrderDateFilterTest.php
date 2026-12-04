<?php

namespace Tests\Feature;

use App\Filament\Admin\Resources\OrderResource\Pages\ListOrders;
use App\Models\Client;
use App\Models\Currency;
use App\Models\Order;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class OrderDateFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_removing_the_created_date_filter_restores_orders_for_the_moderator(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $admin->givePermissionTo(Permission::findOrCreate('view_any_order', 'web'));
        $client = User::factory()->create()->client()->firstOrCreate();
        $client->forceFill(['moderated_by' => $admin->id])->save();

        $older = $this->createOrder($client, '2026-10-01');
        $newer = $this->createOrder($client, '2026-11-01');
        $other = $this->createOrder(User::factory()->create()->client()->firstOrCreate(), '2026-11-02');

        $this->actingAs($admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));

        Livewire::test(ListOrders::class)
            ->assertCanSeeTableRecords([$older, $newer])
            ->assertCanNotSeeTableRecords([$other])
            ->filterTable('created_at', ['created_from' => '2026-10-15'])
            ->assertCanSeeTableRecords([$newer])
            ->assertCanNotSeeTableRecords([$older, $other])
            ->removeTableFilter('created_at', 'created_from')
            ->assertCanSeeTableRecords([$older, $newer])
            ->assertCanNotSeeTableRecords([$other]);
    }

    private function createOrder(Client $client, string $date): Order
    {
        $address = DB::table('shipping_addresses')->insertGetId([
            'client_id' => $client->id,
            'first_name' => 'Test',
            'last_name' => 'Client',
            'phone_number' => '000',
            'country' => 'Test',
            'city' => 'Test',
            'zip_code' => 123,
        ]);

        return Order::create([
            'name' => "Order {$date}",
            'client_id' => $client->id,
            'shipping_address_id' => $address,
            'currency_id' => Currency::create([
                'name' => 'US Dollar',
                'symbol' => 'USD',
                'is_active' => true,
            ])->id,
            'created_at' => $date,
            'expected_delivery_date' => $date,
        ]);
    }
}
