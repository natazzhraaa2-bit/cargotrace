<?php

namespace Database\Seeders;

use App\Models\Carrier;
use Illuminate\Database\Seeder;

class CarrierSeeder extends Seeder
{
    public function run(): void
    {
        $carriers = [
            [
                'name'                  => 'Maersk Line',
                'code'                  => 'MAER',
                'type'                  => 'sea',
                'website'               => 'https://www.maersk.com',
                'tracking_url_template' => 'https://www.maersk.com/tracking/{tracking_number}',
                'is_active'             => true,
                'notes'                 => 'World\'s largest container shipping company.',
            ],
            [
                'name'                  => 'DHL Express',
                'code'                  => 'DHLE',
                'type'                  => 'air',
                'website'               => 'https://www.dhl.com',
                'tracking_url_template' => 'https://www.dhl.com/en/express/tracking.html?AWB={tracking_number}',
                'is_active'             => true,
                'notes'                 => 'International air express courier.',
            ],
            [
                'name'                  => 'MSC Mediterranean Shipping',
                'code'                  => 'MSCC',
                'type'                  => 'sea',
                'website'               => 'https://www.msc.com',
                'tracking_url_template' => 'https://www.msc.com/track-a-shipment?agencyPath=mwi&trackingNumber={tracking_number}',
                'is_active'             => true,
                'notes'                 => 'Second largest container shipping company.',
            ],
            [
                'name'                  => 'FedEx International',
                'code'                  => 'FEDX',
                'type'                  => 'air',
                'website'               => 'https://www.fedex.com',
                'tracking_url_template' => 'https://www.fedex.com/apps/fedextrack/?tracknumbers={tracking_number}',
                'is_active'             => true,
                'notes'                 => 'Global courier delivery services.',
            ],
            [
                'name'                  => 'CMA CGM',
                'code'                  => 'CMAG',
                'type'                  => 'sea',
                'website'               => 'https://www.cma-cgm.com',
                'tracking_url_template' => 'https://www.cma-cgm.com/ebusiness/tracking/search?SearchBy=Container&Reference={tracking_number}',
                'is_active'             => true,
                'notes'                 => 'French container transportation and shipping company.',
            ],
            [
                'name'                  => 'Garuda Cargo Indonesia',
                'code'                  => 'GICA',
                'type'                  => 'air',
                'website'               => 'https://www.garudaindonesia.com',
                'tracking_url_template' => 'https://www.garudaindonesia.com/en_ID/cargo/tracking/{tracking_number}',
                'is_active'             => true,
                'notes'                 => 'Indonesian flag carrier air cargo.',
            ],
        ];

        foreach ($carriers as $carrier) {
            Carrier::create($carrier);
        }
    }
}
