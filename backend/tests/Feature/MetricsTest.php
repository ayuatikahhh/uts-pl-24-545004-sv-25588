<?php

namespace Tests\Feature;

use Tests\TestCase;

class MetricsTest extends TestCase
{
    public function test_metrics_menghitung_permintaan_per_route_dan_status(): void
    {
        $this->get('/up')->assertOk();
        $this->getJson('/api/tidak-ada')->assertNotFound();

        $this->get('/metrics')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; version=0.0.4; charset=UTF-8')
            ->assertSee('app_http_requests_total{method="GET",route="/up",status="200"} 1', false)
            ->assertSee('app_http_requests_total{method="GET",route="unmatched",status="404"} 1', false);
    }

    public function test_permintaan_ke_metrics_tidak_ikut_dihitung(): void
    {
        $this->get('/metrics')->assertOk();
        $this->get('/metrics')->assertOk();

        $this->get('/metrics')->assertDontSee('route="/metrics"', false);
    }
}