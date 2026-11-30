<?php

namespace Tests\Unit;

use App\Services\EtaService;
use App\Services\ExternalApiService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class EtaServiceTest extends TestCase
{
    public function test_delay_evaluation_severity_rules_and_threshold(): void
    {
        config(['cargotrace.delay_threshold_hours' => 12]);
        $etaService = new EtaService();

        $expected = Carbon::now()->subHours(10);

        // 4 hours late -> LOW severity, not exceeding 12h threshold
        $s1 = (object) [
            'estimated_arrival' => $expected->copy()->addHours(4),
            'actual_arrival'    => null,
            'status'            => 'in_transit',
            'eta_delay_days'    => 0,
        ];
        $eval1 = $etaService->evaluateDelay($s1, $expected);
        $this->assertFalse($eval1['is_delayed']);
        $this->assertEquals('LOW', $eval1['severity']);
        $this->assertEquals(4, $eval1['delay_hours']);

        // 18 hours late -> MEDIUM severity, exceeds 12h threshold
        $s2 = (object) [
            'estimated_arrival' => $expected->copy()->addHours(18),
            'actual_arrival'    => null,
            'status'            => 'in_transit',
            'eta_delay_days'    => 0,
        ];
        $eval2 = $etaService->evaluateDelay($s2, $expected);
        $this->assertTrue($eval2['is_delayed']);
        $this->assertEquals('MEDIUM', $eval2['severity']);

        // 30 hours late -> HIGH severity, exceeds 12h threshold
        $s3 = (object) [
            'estimated_arrival' => $expected->copy()->addHours(30),
            'actual_arrival'    => null,
            'status'            => 'in_transit',
            'eta_delay_days'    => 0,
        ];
        $eval3 = $etaService->evaluateDelay($s3, $expected);
        $this->assertTrue($eval3['is_delayed']);
        $this->assertEquals('HIGH', $eval3['severity']);
    }

    public function test_external_api_service_handles_http_errors_gracefully(): void
    {
        Http::fake([
            'nominatim.openstreetmap.org/*' => Http::response([], 500),
            'restcountries.com/*' => Http::response([
                [
                    'name'       => ['common' => 'Indonesia', 'official' => 'Republic of Indonesia'],
                    'capital'    => ['Jakarta'],
                    'region'     => 'Asia',
                    'subregion'  => 'South-Eastern Asia',
                    'population' => 270000000,
                    'timezones'  => ['UTC+07:00'],
                    'currencies' => ['IDR' => []],
                    'languages'  => ['ind' => 'Indonesian'],
                    'flag'       => '🇮🇩',
                ],
            ], 200),
        ]);

        $service = new ExternalApiService();

        // 500 error returns null gracefully instead of throwing
        $this->assertNull($service->geocodeLocation('Jakarta, Indonesia'));

        // 200 response returns parsed country info
        $country = $service->getCountryInfo('IDN');
        $this->assertNotNull($country);
        $this->assertEquals('Indonesia', $country['name']);
    }
}
