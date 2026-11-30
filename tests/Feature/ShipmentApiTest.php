<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ShipmentApiTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $operator;
    private User $customer1;
    private User $customer2;
    private Carrier $carrier;
    private Location $origin;
    private Location $destination;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create(['name' => 'Admin', 'email' => 'admin@test.com', 'password' => Hash::make('password123'), 'role' => 'admin', 'is_active' => true]);
        $this->operator = User::create(['name' => 'Operator', 'email' => 'op@test.com', 'password' => Hash::make('password123'), 'role' => 'operator', 'is_active' => true]);
        $this->customer1 = User::create(['name' => 'Cust 1', 'email' => 'c1@test.com', 'password' => Hash::make('password123'), 'role' => 'customer', 'is_active' => true]);
        $this->customer2 = User::create(['name' => 'Cust 2', 'email' => 'c2@test.com', 'password' => Hash::make('password123'), 'role' => 'customer', 'is_active' => true]);

        $this->carrier = Carrier::create(['name' => 'Maersk', 'code' => 'MAER', 'type' => 'sea', 'is_active' => true]);
        $this->origin = Location::create(['name' => 'Tanjung Priok', 'code' => 'IDTPP', 'type' => 'port', 'country' => 'Indonesia', 'country_code' => 'IDN', 'latitude' => -6.1051, 'longitude' => 106.8831]);
        $this->destination = Location::create(['name' => 'Rotterdam', 'code' => 'NLRTM', 'type' => 'port', 'country' => 'Netherlands', 'country_code' => 'NLD', 'latitude' => 51.9225, 'longitude' => 4.4792]);
    }

    public function test_operator_can_create_shipment_and_validation_enforces_different_locations(): void
    {
        $this->actingAs($this->operator, 'sanctum');

        // Invalid: same origin and destination
        $this->postJson('/api/shipments', [
            'carrier_id'              => $this->carrier->id,
            'customer_id'             => $this->customer1->id,
            'origin_location_id'      => $this->origin->id,
            'destination_location_id' => $this->origin->id,
            'service_type'            => 'standard',
            'transport_mode'          => 'sea',
        ])->assertStatus(422);

        // Valid creation
        $res = $this->postJson('/api/shipments', [
            'carrier_id'              => $this->carrier->id,
            'customer_id'             => $this->customer1->id,
            'origin_location_id'      => $this->origin->id,
            'destination_location_id' => $this->destination->id,
            'service_type'            => 'standard',
            'transport_mode'          => 'sea',
            'weight_kg'               => 500,
        ]);

        $res->assertStatus(201)
            ->assertJsonPath('shipment.status', 'draft');
    }

    public function test_customer_cannot_create_shipment_and_cannot_view_other_customer_shipment(): void
    {
        $shipmentOfCustomer2 = Shipment::create([
            'tracking_number'         => 'MAER240101TEST01',
            'carrier_id'              => $this->carrier->id,
            'customer_id'             => $this->customer2->id,
            'created_by'              => $this->operator->id,
            'origin_location_id'      => $this->origin->id,
            'destination_location_id' => $this->destination->id,
            'status'                  => 'in_transit',
            'service_type'            => 'standard',
            'transport_mode'          => 'sea',
        ]);

        $this->actingAs($this->customer1, 'sanctum');

        // Customer cannot create shipment -> 403
        $this->postJson('/api/shipments', [
            'carrier_id'              => $this->carrier->id,
            'customer_id'             => $this->customer1->id,
            'origin_location_id'      => $this->origin->id,
            'destination_location_id' => $this->destination->id,
            'service_type'            => 'standard',
            'transport_mode'          => 'sea',
        ])->assertStatus(403);

        // Customer1 cannot view Customer2's shipment -> 403
        $this->getJson("/api/shipments/{$shipmentOfCustomer2->id}")->assertStatus(403);
    }

    public function test_admin_can_delete_draft_shipment(): void
    {
        $shipment = Shipment::create([
            'tracking_number'         => 'MAER240101DEL01',
            'carrier_id'              => $this->carrier->id,
            'customer_id'             => $this->customer1->id,
            'created_by'              => $this->operator->id,
            'origin_location_id'      => $this->origin->id,
            'destination_location_id' => $this->destination->id,
            'status'                  => 'draft',
            'service_type'            => 'standard',
            'transport_mode'          => 'sea',
        ]);

        $this->actingAs($this->admin, 'sanctum');
        $this->deleteJson("/api/shipments/{$shipment->id}")->assertStatus(200);
        $this->assertSoftDeleted('shipments', ['id' => $shipment->id]);
    }
}
