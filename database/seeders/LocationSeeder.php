<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            // Southeast Asia
            ['name' => 'Tanjung Priok Port', 'code' => 'IDTPP', 'type' => 'port', 'city' => 'Jakarta', 'state' => 'DKI Jakarta', 'country' => 'Indonesia', 'country_code' => 'IDN', 'latitude' => -6.1051, 'longitude' => 106.8831, 'timezone' => 'Asia/Jakarta'],
            ['name' => 'Soekarno-Hatta Airport', 'code' => 'CGKAP', 'type' => 'airport', 'city' => 'Tangerang', 'state' => 'Banten', 'country' => 'Indonesia', 'country_code' => 'IDN', 'latitude' => -6.1256, 'longitude' => 106.6558, 'timezone' => 'Asia/Jakarta'],
            ['name' => 'Port of Singapore', 'code' => 'SGSIN', 'type' => 'port', 'city' => 'Singapore', 'country' => 'Singapore', 'country_code' => 'SGP', 'latitude' => 1.2638, 'longitude' => 103.8197, 'timezone' => 'Asia/Singapore'],
            ['name' => 'Port Klang', 'code' => 'MYPKG', 'type' => 'port', 'city' => 'Port Klang', 'state' => 'Selangor', 'country' => 'Malaysia', 'country_code' => 'MYS', 'latitude' => 3.0133, 'longitude' => 101.3960, 'timezone' => 'Asia/Kuala_Lumpur'],
            ['name' => 'Laem Chabang Port', 'code' => 'THLCH', 'type' => 'port', 'city' => 'Chonburi', 'country' => 'Thailand', 'country_code' => 'THA', 'latitude' => 13.0869, 'longitude' => 100.8866, 'timezone' => 'Asia/Bangkok'],
            ['name' => 'Tan Son Nhat Airport', 'code' => 'VNTSA', 'type' => 'airport', 'city' => 'Ho Chi Minh City', 'country' => 'Vietnam', 'country_code' => 'VNM', 'latitude' => 10.8188, 'longitude' => 106.6520, 'timezone' => 'Asia/Ho_Chi_Minh'],

            // Europe
            ['name' => 'Port of Rotterdam', 'code' => 'NLRTM', 'type' => 'port', 'city' => 'Rotterdam', 'country' => 'Netherlands', 'country_code' => 'NLD', 'latitude' => 51.9225, 'longitude' => 4.4792, 'timezone' => 'Europe/Amsterdam'],
            ['name' => 'Port of Hamburg', 'code' => 'DEHAM', 'type' => 'port', 'city' => 'Hamburg', 'country' => 'Germany', 'country_code' => 'DEU', 'latitude' => 53.5461, 'longitude' => 9.9661, 'timezone' => 'Europe/Berlin'],
            ['name' => 'London Heathrow Airport', 'code' => 'GBHR', 'type' => 'airport', 'city' => 'London', 'country' => 'United Kingdom', 'country_code' => 'GBR', 'latitude' => 51.4700, 'longitude' => -0.4543, 'timezone' => 'Europe/London'],
            ['name' => 'Port of Antwerp', 'code' => 'BEANR', 'type' => 'port', 'city' => 'Antwerp', 'country' => 'Belgium', 'country_code' => 'BEL', 'latitude' => 51.2893, 'longitude' => 4.3667, 'timezone' => 'Europe/Brussels'],

            // North America
            ['name' => 'Port of Los Angeles', 'code' => 'USLAX', 'type' => 'port', 'city' => 'Los Angeles', 'state' => 'California', 'country' => 'United States', 'country_code' => 'USA', 'latitude' => 33.7366, 'longitude' => -118.2615, 'timezone' => 'America/Los_Angeles'],
            ['name' => 'JFK International Airport', 'code' => 'USJFK', 'type' => 'airport', 'city' => 'New York', 'state' => 'New York', 'country' => 'United States', 'country_code' => 'USA', 'latitude' => 40.6413, 'longitude' => -73.7781, 'timezone' => 'America/New_York'],
            ['name' => 'Port of Long Beach', 'code' => 'USLGB', 'type' => 'port', 'city' => 'Long Beach', 'state' => 'California', 'country' => 'United States', 'country_code' => 'USA', 'latitude' => 33.7540, 'longitude' => -118.2165, 'timezone' => 'America/Los_Angeles'],

            // Australia
            ['name' => 'Port of Melbourne', 'code' => 'AUMEL', 'type' => 'port', 'city' => 'Melbourne', 'state' => 'Victoria', 'country' => 'Australia', 'country_code' => 'AUS', 'latitude' => -37.8403, 'longitude' => 144.9365, 'timezone' => 'Australia/Melbourne'],
            ['name' => 'Port of Sydney', 'code' => 'AUSYD', 'type' => 'port', 'city' => 'Sydney', 'state' => 'New South Wales', 'country' => 'Australia', 'country_code' => 'AUS', 'latitude' => -33.8698, 'longitude' => 151.2082, 'timezone' => 'Australia/Sydney'],
            ['name' => 'Sydney Airport', 'code' => 'AUSSYK', 'type' => 'airport', 'city' => 'Sydney', 'state' => 'New South Wales', 'country' => 'Australia', 'country_code' => 'AUS', 'latitude' => -33.9399, 'longitude' => 151.1753, 'timezone' => 'Australia/Sydney'],

            // Middle East / Asia
            ['name' => 'Jebel Ali Port', 'code' => 'AEJEA', 'type' => 'port', 'city' => 'Dubai', 'country' => 'United Arab Emirates', 'country_code' => 'ARE', 'latitude' => 24.9962, 'longitude' => 55.0481, 'timezone' => 'Asia/Dubai'],
            ['name' => 'Port of Shanghai', 'code' => 'CNSHA', 'type' => 'port', 'city' => 'Shanghai', 'country' => 'China', 'country_code' => 'CHN', 'latitude' => 31.2304, 'longitude' => 121.4737, 'timezone' => 'Asia/Shanghai'],
            ['name' => 'Port of Busan', 'code' => 'KRPUS', 'type' => 'port', 'city' => 'Busan', 'country' => 'South Korea', 'country_code' => 'KOR', 'latitude' => 35.1028, 'longitude' => 129.0407, 'timezone' => 'Asia/Seoul'],

            // Indonesia warehouses
            ['name' => 'Cikarang Logistics Center', 'code' => 'IDCLC', 'type' => 'distribution_center', 'city' => 'Cikarang', 'state' => 'Jawa Barat', 'country' => 'Indonesia', 'country_code' => 'IDN', 'latitude' => -6.3474, 'longitude' => 107.1424, 'timezone' => 'Asia/Jakarta'],
            ['name' => 'Surabaya Cargo Hub', 'code' => 'IDSUB', 'type' => 'warehouse', 'city' => 'Surabaya', 'state' => 'Jawa Timur', 'country' => 'Indonesia', 'country_code' => 'IDN', 'latitude' => -7.2574, 'longitude' => 112.7520, 'timezone' => 'Asia/Jakarta'],
        ];

        foreach ($locations as $location) {
            Location::create($location);
        }
    }
}
