<?php

namespace App\Http\Controllers;

use App\Support\FailureReason;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Prometheus\CollectorRegistry;
use Prometheus\RenderTextFormat;
use Throwable;

/**
 * Halaman yang dibaca Prometheus tiap 15 detik (format teks Prometheus).
 */
class MetricsController extends Controller
{
    public function __invoke(CollectorRegistry $registry): Response
    {
        try {
            $body = (new RenderTextFormat())->render($registry->getMetricFamilySamples(), true);
        } catch (Throwable $e) {
            Log::error('Metrics export failed', [
                'action' => 'metrics.export',
                'reason' => FailureReason::describe($e),
                'exception' => class_basename($e),
            ]);

            return response("# metrics unavailable\n", 503, ['Content-Type' => 'text/plain']);
        }

        return response($body, 200, ['Content-Type' => RenderTextFormat::MIME_TYPE]);
    }
}