<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Predis\Client as PredisClient;
use Prometheus\CollectorRegistry;
use Prometheus\Storage\InMemory;
use Prometheus\Storage\Predis;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Satu "buku catatan" metrik untuk seluruh aplikasi. Angkanya disimpan
        // di Redis supaya semua proses PHP menulis ke tempat yang sama.
        $this->app->singleton(CollectorRegistry::class, function () {
            if (config('metrics.storage') === 'memory') {
                return new CollectorRegistry(new InMemory(), false);
            }

            $redis = config('database.redis.default');

            $client = new PredisClient([
                'host' => $redis['host'],
                'port' => (int) $redis['port'],
                'password' => $redis['password'] ?: null,
                'database' => config('metrics.redis_database'),
                'timeout' => 1,
            ]);

            return new CollectorRegistry(Predis::fromExistingConnection($client), false);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}