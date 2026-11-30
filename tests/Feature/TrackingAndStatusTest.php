<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TrackingAndStatusTest extends TestCase
{
    use RefreshDatabase;

    private User $operator;
    private Shipment $shipment;
    private Location $origin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->operator = User::create(['name' => 'Op', 'email' => 'op@test.com', 'password' => Hash::make('password123'), 'role' => 'operator', 'is_active' => true]);
        $customer = User::create(['name' => 'Cust', 'email' => 'cust@test.com', 'password' => Hash::make('password123'), 'role' => 'customer', 'is_active' => true]);
        $carrier = Carrier::create(['name' => 'DHL', 'code' => 'DHLE', 'type' => 'air', 'is_active' => true]);
        $this->origin = Location::create(['name' => 'CGK', 'code' => 'CGKAP', 'type' => 'airport', 'country' => 'Indonesia', 'country_code' => 'IDN', 'latitude' => -6.1256, 'longitude' => 106.6558]);
        $dest = Location::create(['name' => 'SIN', 'code' => 'SGSIN', 'type' => 'port', 'country' => 'Singapore', 'country_code' => 'SGP', 'latitude' => 1.2638, 'longitude' => 103.8197]);

        $this->shipment = Shipment::create([
            'tracking_number'         => 'DHLE240101TRK01',
            'carrier_id'              => $carrier->id,
            'customer_id'             => $customer->id,
            'created_by'              => $this->operator->id,
            'origin_location_id'      => $this->origin->id,
            'destination_location_id' => $dest->id,
            'status'                  => 'draft',
            'service_type'            => 'express',
            'transport_mode'          => 'air',
        ]);
    }

    public function test_valid_status_transitions_preserve_historical_tracking_events(): void
    {
        $this->actingAs($this->operator, 'sanctum');

        $this->patchJson("/api/shipments/{$this->shipment->id}/status", [
            'status'      => 'pending',
            'description' => 'Shipment booked',
            'location_id' => $this->origin->id,
        ])->assertStatus(200);

        $this->patchJson("/api/shipments/{$this->shipment->id}/status", [
            'status'      => 'picked_up',
            'description' => 'Picked up by courier',
        ])->assertStatus(200);

        // Historical events should be 2 (never overwritten)
        $this->assertEquals(2, $this->shipment->trackingEvents()->count());
    }

    public function test_invalid_status_transition_is_rejected_with_422(): void
    {
        $this->actingAs($this->operator, 'sanctum');

        // Cannot jump directly from draft to delivered
        $this->patchJson("/api/shipments/{$this->shipment->id}/status", [
            'status' => 'delivered',
        ])->assertStatus(422);

        // Terminal status cannot transition back
        $this->shipment->update(['status' => 'delivered']);
        $this->patchJson("/api/shipments/{$this->shipment->id}/status", [
            'status' => 'pending',
        ])->assertStatus(422);
    }

    public function test_operator_can_report_and_resolve_exception(): void
    {
        $this->actingAs($this->operator, 'sanctum');

        $res = $this->postJson("/api/shipments/{$this->shipment->id}/exceptions", [
            'type'        => 'customs_hold',
            'severity'    => 'medium',
            'title'       => 'Customs Inspection',
            'description' => 'Held at customs for inspection',
            'delay_days'  => 2,
        ]);

        $res->assertStatus(201);
        $exceptionId = $res->json('exception.id');

        $this->patchJson("/api/exceptions/{$exceptionId}", [
            'status'           => 'resolved',
            'resolution_notes' => 'Documents verified and cleared.',
        ])->assertStatus(200)
          ->assertJsonPath('exception.status', 'resolved');
    }
}
