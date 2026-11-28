<?php

namespace App\Http\Middleware;

use App\Support\FailureReason;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Prometheus\CollectorRegistry;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Menghitung setiap permintaan HTTP ke dalam counter app_http_requests_total,
 * dengan label method, route (POLA rute, bukan URL lengkap) dan status.
 */
class RecordHttpMetrics
{
    public function __construct(private CollectorRegistry $registry) {}

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Permintaan Prometheus ke /metrics tidak dihitung, supaya grafik
        // "permintaan per detik" hanya berisi lalu lintas aplikasi.
        if ($request->is('metrics')) {
            return $response;
        }

        try {
            // uri() memberi pola rute, mis. "api/applications/{application}",
            // sehingga jumlah nilai label tetap kecil (lihat "jebakan label" P11).
            $uri = $request->route()?->uri();

            $this->registry
                ->getOrRegisterCounter('app', 'http_requests_total', 'Jumlah permintaan HTTP', ['method', 'route', 'status'])
                ->inc([
                    $request->method(),
                    $uri === null ? 'unmatched' : '/'.ltrim($uri, '/'),
                    (string) $response->getStatusCode(),
                ]);
        } catch (Throwable $e) {
            // Gagal mencatat metrik tidak boleh menggagalkan permintaan pengguna.
            Log::warning('Metrics recording failed', [
                'action' => 'metrics.record',
                'reason' => FailureReason::describe($e),
                'exception' => class_basename($e),
            ]);
        }

        return $response;
    }
}