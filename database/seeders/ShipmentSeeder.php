<?php

namespace Database\Seeders;

use App\Models\Shipment;
use App\Models\ShipmentItem;
use App\Models\TrackingEvent;
use App\Models\ShipmentException;
use App\Models\Notification;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ShipmentSeeder extends Seeder
{
    public function run(): void
    {
        $operator = \App\Models\User::where('role', 'operator')->first();
        $customer = \App\Models\User::where('role', 'customer')->first();
        $customer2 = \App\Models\User::where('email', 'globaltrading@example.com')->first();

        $carriers = \App\Models\Carrier::all()->keyBy('code');
        $locations = \App\Models\Location::all()->keyBy('code');

        // === Shipment 1: Indonesia -> Rotterdam (IN_TRANSIT, delayed) ===
        $s1 = Shipment::create([
            'tracking_number'         => 'MAER240115ABC123',
            'reference_number'        => 'REF-2024-001',
            'carrier_id'              => $carriers['MAER']->id,
            'customer_id'             => $customer->id,
            'created_by'              => $operator->id,
            'origin_location_id'      => $locations['IDTPP']->id,
            'destination_location_id' => $locations['NLRTM']->id,
            'current_location_id'     => $locations['AEJEA']->id,
            'status'                  => 'in_transit',
            'service_type'            => 'standard',
            'transport_mode'          => 'sea',
            'weight_kg'               => 15200.5,
            'volume_cbm'              => 42.5,
            'packages_count'          => 24,
            'shipped_at'              => Carbon::now()->subDays(18),
            'estimated_arrival'       => Carbon::now()->addDays(14),
            'eta_delay_days'          => 3,
            'declared_value'          => 85000.00,
            'declared_currency'       => 'USD',
            'insurance_required'      => true,
            'incoterm'                => 'CIF',
            'notes'                   => 'Electronics export - handle with care',
        ]);

        $s1->items()->createMany([
            ['description' => 'Smartphone Components', 'hs_code' => '8542.31', 'quantity' => 500, 'unit' => 'pcs', 'weight_kg' => 8000, 'unit_value' => 120, 'currency' => 'USD', 'is_fragile' => true],
            ['description' => 'LCD Display Panels', 'hs_code' => '9013.80', 'quantity' => 200, 'unit' => 'pcs', 'weight_kg' => 4200, 'unit_value' => 85, 'currency' => 'USD', 'is_fragile' => true],
            ['description' => 'Packaging Materials', 'hs_code' => '4819.10', 'quantity' => 1000, 'unit' => 'pcs', 'weight_kg' => 3000, 'unit_value' => 5, 'currency' => 'USD'],
        ]);

        // Tracking events for Shipment 1
        $events1 = [
            ['status' => 'pending',    'description' => 'Shipment booked and confirmed', 'location_id' => $locations['IDTPP']->id, 'occurred_at' => Carbon::now()->subDays(20), 'latitude' => -6.1051, 'longitude' => 106.8831],
            ['status' => 'picked_up', 'description' => 'Cargo picked up from shipper warehouse', 'location_id' => $locations['IDCLC']->id, 'occurred_at' => Carbon::now()->subDays(18), 'latitude' => -6.3474, 'longitude' => 107.1424],
            ['status' => 'in_transit', 'description' => 'Vessel departed from Tanjung Priok Port', 'location_id' => $locations['IDTPP']->id, 'occurred_at' => Carbon::now()->subDays(17), 'vessel_name' => 'MSC MAYA', 'latitude' => -6.1051, 'longitude' => 106.8831],
            ['status' => 'at_customs', 'description' => 'Customs inspection at Port of Singapore', 'location_id' => $locations['SGSIN']->id, 'occurred_at' => Carbon::now()->subDays(14), 'latitude' => 1.2638, 'longitude' => 103.8197],
            ['status' => 'in_transit', 'description' => 'Departed Singapore, heading to Jebel Ali', 'location_id' => $locations['SGSIN']->id, 'occurred_at' => Carbon::now()->subDays(13), 'vessel_name' => 'MSC MAYA', 'latitude' => 1.2638, 'longitude' => 103.8197],
            ['status' => 'in_transit', 'description' => 'Transiting through Indian Ocean', 'occurred_at' => Carbon::now()->subDays(8), 'latitude' => 5.0, 'longitude' => 73.0],
            ['status' => 'in_transit', 'description' => 'Arrived at Jebel Ali Port, UAE - transshipment', 'location_id' => $locations['AEJEA']->id, 'occurred_at' => Carbon::now()->subDays(3), 'vessel_name' => 'MSC MAYA', 'latitude' => 24.9962, 'longitude' => 55.0481],
        ];

        foreach ($events1 as $evt) {
            $s1->trackingEvents()->create(array_merge($evt, ['created_by' => $operator->id, 'source' => 'system']));
        }

        // Exception for Shipment 1 (3-day delay at customs)
        $ex1 = $s1->exceptions()->create([
            'reported_by'    => $operator->id,
            'location_id'    => $locations['AEJEA']->id,
            'type'           => 'customs_hold',
            'severity'       => 'medium',
            'status'         => 'investigating',
            'title'          => 'Customs Hold at Jebel Ali',
            'description'    => 'Cargo held by UAE customs for additional document verification. Missing certificate of origin form A.',
            'delay_days'     => 3,
            'occurred_at'    => Carbon::now()->subDays(3),
            'expected_resolution_at' => Carbon::now()->addDays(1),
        ]);

        // Notification for Shipment 1
        Notification::create(['user_id' => $customer->id, 'shipment_id' => $s1->id, 'type' => 'exception', 'title' => 'Shipment Exception', 'message' => "Exception reported for {$s1->tracking_number}: Customs Hold at Jebel Ali", 'channel' => 'in_app']);
        Notification::create(['user_id' => $customer->id, 'shipment_id' => $s1->id, 'type' => 'status_update', 'title' => 'Shipment In Transit', 'message' => "Your shipment {$s1->tracking_number} is in transit.", 'channel' => 'in_app', 'read_at' => Carbon::now()->subDays(13)]);

        // === Shipment 2: Indonesia -> Los Angeles (DELIVERED) ===
        $s2 = Shipment::create([
            'tracking_number'         => 'DHLE240110XYZ456',
            'reference_number'        => 'REF-2024-002',
            'carrier_id'              => $carriers['DHLE']->id,
            'customer_id'             => $customer->id,
            'created_by'              => $operator->id,
            'origin_location_id'      => $locations['CGKAP']->id,
            'destination_location_id' => $locations['USJFK']->id,
            'current_location_id'     => $locations['USJFK']->id,
            'status'                  => 'delivered',
            'service_type'            => 'express',
            'transport_mode'          => 'air',
            'weight_kg'               => 450.0,
            'packages_count'          => 5,
            'shipped_at'              => Carbon::now()->subDays(7),
            'estimated_arrival'       => Carbon::now()->subDays(3),
            'actual_arrival'          => Carbon::now()->subDays(3),
            'eta_delay_days'          => 0,
            'declared_value'          => 12500.00,
            'declared_currency'       => 'USD',
            'insurance_required'      => true,
            'incoterm'                => 'DAP',
        ]);

        $s2->items()->create(['description' => 'Batik Fabric Collection', 'hs_code' => '5208.12', 'quantity' => 150, 'unit' => 'pcs', 'weight_kg' => 450, 'unit_value' => 83, 'currency' => 'USD']);

        $events2 = [
            ['status' => 'pending',           'description' => 'DHL Express shipment confirmed', 'location_id' => $locations['CGKAP']->id, 'occurred_at' => Carbon::now()->subDays(8)],
            ['status' => 'picked_up',         'description' => 'Package picked up by DHL', 'location_id' => $locations['CGKAP']->id, 'occurred_at' => Carbon::now()->subDays(7)],
            ['status' => 'in_transit',        'description' => 'Departed CGK - Flight GA718', 'location_id' => $locations['CGKAP']->id, 'occurred_at' => Carbon::now()->subDays(7), 'flight_number' => 'GA718'],
            ['status' => 'in_transit',        'description' => 'DHL hub transit at Tokyo Narita', 'occurred_at' => Carbon::now()->subDays(6), 'latitude' => 35.7647, 'longitude' => 140.3864],
            ['status' => 'in_transit',        'description' => 'Departed Tokyo, en route to New York', 'occurred_at' => Carbon::now()->subDays(5), 'flight_number' => 'NH9'],
            ['status' => 'at_customs',        'description' => 'Customs clearance at JFK', 'location_id' => $locations['USJFK']->id, 'occurred_at' => Carbon::now()->subDays(4)],
            ['status' => 'out_for_delivery',  'description' => 'Out for delivery in New York area', 'location_id' => $locations['USJFK']->id, 'occurred_at' => Carbon::now()->subDays(3)],
            ['status' => 'delivered',         'description' => 'Package delivered successfully. Signed by: M. Johnson', 'location_id' => $locations['USJFK']->id, 'occurred_at' => Carbon::now()->subDays(3)],
        ];

        foreach ($events2 as $evt) {
            $s2->trackingEvents()->create(array_merge($evt, ['created_by' => $operator->id, 'source' => 'system']));
        }

        // === Shipment 3: Indonesia -> Rotterdam (PENDING/DRAFT) ===
        $s3 = Shipment::create([
            'tracking_number'         => 'MSCC240120DEF789',
            'reference_number'        => 'REF-2024-003',
            'carrier_id'              => $carriers['MSCC']->id,
            'customer_id'             => $customer2->id,
            'created_by'              => $operator->id,
            'origin_location_id'      => $locations['IDTPP']->id,
            'destination_location_id' => $locations['DEHAM']->id,
            'status'                  => 'pending',
            'service_type'            => 'standard',
            'transport_mode'          => 'sea',
            'weight_kg'               => 8500.0,
            'volume_cbm'              => 28.0,
            'packages_count'          => 12,
            'shipped_at'              => Carbon::now()->addDays(3),
            'estimated_arrival'       => Carbon::now()->addDays(38),
            'declared_value'          => 45000.00,
            'declared_currency'       => 'USD',
            'incoterm'                => 'FOB',
        ]);

        $s3->items()->createMany([
            ['description' => 'Rubber Products - Natural Rubber Sheets', 'hs_code' => '4001.21', 'quantity' => 80, 'unit' => 'bales', 'weight_kg' => 6000, 'unit_value' => 400, 'currency' => 'USD'],
            ['description' => 'Palm Oil (Refined)', 'hs_code' => '1511.90', 'quantity' => 10, 'unit' => 'drums', 'weight_kg' => 2500, 'unit_value' => 1200, 'currency' => 'USD'],
        ]);

        $s3->trackingEvents()->create(['status' => 'pending', 'description' => 'Shipment booked. Awaiting pickup.', 'location_id' => $locations['IDTPP']->id, 'occurred_at' => Carbon::now()->subDays(1), 'created_by' => $operator->id, 'source' => 'system']);

        // === Shipment 4: Indonesia -> Melbourne (OUT_FOR_DELIVERY) ===
        $s4 = Shipment::create([
            'tracking_number'         => 'FEDX240105GHI012',
            'carrier_id'              => $carriers['FEDX']->id,
            'customer_id'             => $customer->id,
            'created_by'              => $operator->id,
            'origin_location_id'      => $locations['CGKAP']->id,
            'destination_location_id' => $locations['AUMEL']->id,
            'current_location_id'     => $locations['AUMEL']->id,
            'status'                  => 'out_for_delivery',
            'service_type'            => 'express',
            'transport_mode'          => 'air',
            'weight_kg'               => 125.0,
            'packages_count'          => 3,
            'shipped_at'              => Carbon::now()->subDays(4),
            'estimated_arrival'       => Carbon::now(),
            'eta_delay_days'          => 0,
            'declared_value'          => 3500.00,
            'declared_currency'       => 'USD',
        ]);

        $events4 = [
            ['status' => 'pending',           'description' => 'FedEx shipment created', 'location_id' => $locations['CGKAP']->id, 'occurred_at' => Carbon::now()->subDays(5)],
            ['status' => 'picked_up',         'description' => 'Collected from sender', 'location_id' => $locations['CGKAP']->id, 'occurred_at' => Carbon::now()->subDays(4)],
            ['status' => 'in_transit',        'description' => 'Arrived at Singapore FedEx hub', 'location_id' => $locations['SGSIN']->id, 'occurred_at' => Carbon::now()->subDays(3)],
            ['status' => 'in_transit',        'description' => 'Departed Singapore. Next stop: Melbourne', 'location_id' => $locations['SGSIN']->id, 'occurred_at' => Carbon::now()->subDays(2), 'flight_number' => 'FX5431'],
            ['status' => 'at_customs',        'description' => 'Australian Border Force inspection', 'location_id' => $locations['AUMEL']->id, 'occurred_at' => Carbon::now()->subDays(1)],
            ['status' => 'out_for_delivery',  'description' => 'Package with FedEx courier for delivery', 'location_id' => $locations['AUMEL']->id, 'occurred_at' => Carbon::now()->subHours(4)],
        ];

        foreach ($events4 as $evt) {
            $s4->trackingEvents()->create(array_merge($evt, ['created_by' => $operator->id, 'source' => 'system']));
        }

        // === Shipment 5: Singapore -> Rotterdam (ON_HOLD with exception) ===
        $s5 = Shipment::create([
            'tracking_number'         => 'CMAG240101JKL345',
            'reference_number'        => 'REF-2024-005',
            'carrier_id'              => $carriers['CMAG']->id,
            'customer_id'             => $customer2->id,
            'created_by'              => $operator->id,
            'origin_location_id'      => $locations['SGSIN']->id,
            'destination_location_id' => $locations['NLRTM']->id,
            'current_location_id'     => $locations['SGSIN']->id,
            'status'                  => 'on_hold',
            'service_type'            => 'standard',
            'transport_mode'          => 'sea',
            'weight_kg'               => 22000.0,
            'volume_cbm'              => 65.0,
            'packages_count'          => 48,
            'shipped_at'              => Carbon::now()->subDays(10),
            'estimated_arrival'       => Carbon::now()->addDays(22),
            'eta_delay_days'          => 5,
            'declared_value'          => 180000.00,
            'declared_currency'       => 'USD',
            'insurance_required'      => true,
            'incoterm'                => 'CFR',
        ]);

        $events5 = [
            ['status' => 'pending',    'description' => 'CMA CGM booking confirmed', 'location_id' => $locations['SGSIN']->id, 'occurred_at' => Carbon::now()->subDays(12)],
            ['status' => 'picked_up', 'description' => 'Container stuffed and sealed', 'location_id' => $locations['SGSIN']->id, 'occurred_at' => Carbon::now()->subDays(10)],
            ['status' => 'in_transit', 'description' => 'Vessel loaded at Singapore terminal', 'location_id' => $locations['SGSIN']->id, 'occurred_at' => Carbon::now()->subDays(9), 'vessel_name' => 'CMA CGM MARCO POLO'],
            ['status' => 'on_hold',    'description' => 'Port congestion at Port Klang - delay', 'location_id' => $locations['MYPKG']->id, 'occurred_at' => Carbon::now()->subDays(5)],
        ];

        foreach ($events5 as $evt) {
            $s5->trackingEvents()->create(array_merge($evt, ['created_by' => $operator->id, 'source' => 'system']));
        }

        $s5->exceptions()->create([
            'reported_by'    => $operator->id,
            'location_id'    => $locations['MYPKG']->id,
            'type'           => 'other',
            'severity'       => 'high',
            'status'         => 'investigating',
            'title'          => 'Port Congestion Delay at Port Klang',
            'description'    => 'Severe port congestion at Port Klang causing 5-7 day delay. Vessel unable to berth.',
            'delay_days'     => 5,
            'occurred_at'    => Carbon::now()->subDays(5),
            'expected_resolution_at' => Carbon::now()->addDays(2),
        ]);

        // Additional notifications
        Notification::create(['user_id' => $customer->id, 'shipment_id' => $s4->id, 'type' => 'status_update', 'title' => 'Out For Delivery!', 'message' => "Great news! Your shipment {$s4->tracking_number} is out for delivery today.", 'channel' => 'in_app']);
        Notification::create(['user_id' => $customer2->id, 'shipment_id' => $s5->id, 'type' => 'exception', 'title' => 'Shipment On Hold', 'message' => "Your shipment {$s5->tracking_number} is on hold due to port congestion.", 'channel' => 'in_app']);
    }
}
