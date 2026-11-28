<?php

namespace Tests\Feature;

use App\Models\Application;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class InterviewSchemaTest extends TestCase
{
    use RefreshDatabase;

    // Data disisipkan langsung ke tabel (melewati validasi) untuk memastikan
    // database sendiri yang menolak data tidak sah.

    private function insertInterview(array $override = []): void
    {
        DB::table('interviews')->insert(array_merge([
            'application_id' => Application::factory()->create(['status' => 'interview'])->id,
            'scheduled_at' => '2026-12-01 09:00:00',
            'note' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ], $override));
    }

    public function test_jadwal_tanpa_lamaran_yang_ada_ditolak(): void
    {
        $this->expectException(QueryException::class);

        $this->insertInterview(['application_id' => 999]);
    }

    public function test_jadwal_tanpa_waktu_ditolak(): void
    {
        $this->expectException(QueryException::class);

        $this->insertInterview(['scheduled_at' => null]);
    }

    public function test_waktu_ganda_pada_lamaran_yang_sama_ditolak(): void
    {
        $application = Application::factory()->create(['status' => 'interview']);
        $this->insertInterview(['application_id' => $application->id]);

        $this->expectException(QueryException::class);

        $this->insertInterview(['application_id' => $application->id]);
    }

    public function test_waktu_sama_pada_lamaran_berbeda_diterima(): void
    {
        $this->insertInterview();
        $this->insertInterview();

        $this->assertDatabaseCount('interviews', 2);
    }

    public function test_menghapus_lamaran_ikut_menghapus_jadwalnya(): void
    {
        $application = Application::factory()->create(['status' => 'interview']);
        $this->insertInterview(['application_id' => $application->id]);

        $application->delete();

        $this->assertDatabaseCount('interviews', 0);
    }
}