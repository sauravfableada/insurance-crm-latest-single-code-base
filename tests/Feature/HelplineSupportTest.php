<?php

namespace Tests\Feature;

use App\Services\HelplineService;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class HelplineSupportTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.connections.admin_erp.database' => '__missing_admin_erp__',
            'helpline' => require config_path('helpline.php'),
        ]);
        File::deleteDirectory(storage_path('framework/cache/helpline'));
    }

    public function test_helpline_settings_are_loaded_from_the_admin_products_api(): void
    {
        Http::fake([
            '*/helpline' => Http::response([
                'success' => true,
                'data' => [
                    'helpline_number' => '+91 9988776655',
                    'whatsapp_support' => '+91 9988776600',
                    'support_email' => 'support@example.com',
                    'monday_friday_timing' => '9:30 AM – 7:00 PM',
                    'saturday_timing' => '10:00 AM – 2:00 PM',
                    'sunday_timing' => 'Closed',
                    'helpline_active' => '1',
                ],
            ], 200),
        ]);

        $settings = app(HelplineService::class)->getSettings(true);

        $this->assertTrue($settings['is_active']);
        $this->assertSame('+91 9988776655', $settings['phone']);
        $this->assertSame('+919988776655', $settings['phone_href']);
        $this->assertSame('919988776600', $settings['whatsapp']);
        $this->assertSame('support@example.com', $settings['email']);
        $this->assertSame(570, $settings['schedule']['mon_fri']['start_minutes']);
        $this->assertSame(1140, $settings['schedule']['mon_fri']['end_minutes']);
        $this->assertSame('9:30 AM–7 PM', $settings['schedule']['mon_fri']['short_time']);
        $this->assertTrue($settings['schedule']['sunday']['is_closed']);
        $this->assertSame('+91 9988776655', helpline_settings('phone'));

        $rendered = view('partials.helpline')->render();
        $this->assertStringContainsString('Customer Helpline &amp; Support', $rendered);
        $this->assertStringContainsString('+91 9988776655', $rendered);
        $this->assertStringContainsString('https://wa.me/919988776600', $rendered);
        $this->assertStringContainsString('support@example.com', $rendered);
    }

    public function test_inactive_helpline_hides_the_modal_and_support_surfaces(): void
    {
        Http::fake([
            '*/helpline' => Http::response([
                'success' => true,
                'data' => [
                    'helpline_active' => '0',
                ],
            ], 200),
        ]);

        $settings = app(HelplineService::class)->getSettings(true);

        $this->assertFalse($settings['is_active']);
        $this->assertSame('', trim(view('partials.helpline')->render()));
    }

    public function test_api_failure_falls_back_to_local_configuration(): void
    {
        Http::fake([
            '*/helpline' => Http::response([], 503),
        ]);

        $settings = app(HelplineService::class)->getSettings(true);

        $this->assertSame(config('helpline.phone'), $settings['phone']);
        $this->assertSame(config('helpline.email'), $settings['email']);
        $this->assertSame(config('helpline.schedule.mon_fri.time_text'), $settings['schedule']['mon_fri']['time_text']);
    }
}
