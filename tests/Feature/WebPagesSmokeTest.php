<?php

namespace Tests\Feature;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class WebPagesSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_12_redesigned_pages_render_without_errors(): void
    {
        $admin = User::create(['name' => 'Admin', 'email' => 'admin@test.com', 'password' => Hash::make('password123'), 'role' => 'admin', 'is_active' => true]);
        $customer = User::create(['name' => 'Cust', 'email' => 'cust@test.com', 'password' => Hash::make('password123'), 'role' => 'customer', 'is_active' => true]);
        $carrier = Carrier::create(['name' => 'Maersk', 'code' => 'MAER', 'type' => 'sea', 'is_active' => true]);
        $origin = Location::create(['name' => 'Jakarta', 'code' => 'IDTPP', 'type' => 'port', 'country' => 'Indonesia', 'country_code' => 'IDN', 'latitude' => -6.1051, 'longitude' => 106.8831]);
        $dest = Location::create(['name' => 'Rotterdam', 'code' => 'NLRTM', 'type' => 'port', 'country' => 'Netherlands', 'country_code' => 'NLD', 'latitude' => 51.9225, 'longitude' => 4.4792]);

        $shipment = Shipment::create([
            'tracking_number'         => 'MAER240115SMOKE1',
            'carrier_id'              => $carrier->id,
            'customer_id'             => $customer->id,
            'created_by'              => $admin->id,
            'origin_location_id'      => $origin->id,
            'destination_location_id' => $dest->id,
            'status'                  => 'in_transit',
            'service_type'            => 'standard',
            'transport_mode'          => 'sea',
        ]);

        // Public pages
        $this->get('/')->assertStatus(200);
        $this->get('/login')->assertStatus(200);
        $this->get('/register')->assertStatus(200);
        $this->get('/track')->assertStatus(200);
        $this->get("/track/{$shipment->tracking_number}")->assertStatus(200);

        // Authenticated pages (Admin)
        $this->actingAs($admin);
        $this->get('/dashboard')->assertStatus(200);
        $this->get('/shipments')->assertStatus(200);
        $this->get('/shipments/create')->assertStatus(200);
        $this->get("/shipments/{$shipment->id}")->assertStatus(200);
        $this->get("/shipments/{$shipment->id}/map")->assertStatus(200);
        $this->get('/exceptions')->assertStatus(200);
        $this->get('/admin/carriers')->assertStatus(200);
        $this->get('/admin/locations')->assertStatus(200);
        $this->get('/admin/users')->assertStatus(200);
        $this->get('/admin/audit-logs')->assertStatus(200);
        $this->get('/notifications')->assertStatus(200);
        $this->get('/profile')->assertStatus(200);
    }
}
