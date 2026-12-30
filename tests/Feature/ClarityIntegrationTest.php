<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClarityIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_clarity_only_loads_on_production_pages_with_a_valid_project(): void
    {
        $this->withoutVite();
        config(['analytics.clarity_project_id' => 'demo123', 'analytics.exclude_ips' => []]);
        $url = route('gallery.index');

        $this->get($url)->assertOk()->assertDontSee('www.clarity.ms/tag/');
        $this->app['env'] = 'production';
        $this->get($url)->assertOk()->assertSee('www.clarity.ms/tag/')->assertSee('demo123');
        config(['analytics.clarity_project_id' => 'invalid/id']);
        $this->get($url)->assertOk()->assertDontSee('www.clarity.ms/tag/');
    }

    public function test_browser_opt_out_cookie_suppresses_all_analytics_tags(): void
    {
        $this->withoutVite();
        $this->app['env'] = 'production';
        config([
            'analytics.clarity_project_id' => 'demo123',
            'analytics.yandex_metrika' => '12345',
            'analytics.google_ads' => 'AW-12345',
            'analytics.exclude_ips' => [],
        ]);

        $this->withUnencryptedCookie(config('analytics.opt_out_cookie'), '1')->get(route('gallery.index'))
            ->assertOk()->assertDontSee('www.clarity.ms/tag/')->assertDontSee('mc.yandex.ru/metrika/')
            ->assertDontSee('www.googletagmanager.com/gtag/');
    }

    public function test_clarity_respects_excluded_ips_and_the_analytics_opt_out_cookie(): void
    {
        $this->withoutVite();
        $this->app['env'] = 'production';
        config(['analytics.clarity_project_id' => 'demo123', 'analytics.exclude_ips' => ['127.0.0.1']]);
        $url = route('gallery.index');

        $this->get($url)->assertOk()->assertDontSee('www.clarity.ms/tag/');
        config(['analytics.exclude_ips' => []]);
        $this->withCookie(config('analytics.opt_out_cookie'), '1')->get($url)
            ->assertOk()->assertDontSee('www.clarity.ms/tag/');
    }
}
