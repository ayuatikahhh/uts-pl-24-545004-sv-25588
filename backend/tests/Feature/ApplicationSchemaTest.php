<?php

namespace Tests\Feature;

use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Aturan yang ditegakkan database (lihat docs/erd.md). Insert langsung ke tabel,
 * melewati validasi API, untuk memastikan database sendiri yang menolak.
 */
class ApplicationSchemaTest extends TestCase
{
    use RefreshDatabase;

    private function insert(array $overrides = []): void
    {
        DB::table('applications')->insert(array_merge([
            'company' => 'PT Contoh',
            'position' => 'Backend Intern',
        ], $overrides));
    }

    public function test_status_bawaan_applied_dan_deadline_boleh_null(): void
    {
        $this->insert();

        $row = DB::table('applications')->first();
        $this->assertSame('applied', $row->status);
        $this->assertNull($row->deadline);
    }

    public function test_status_di_luar_daftar_ditolak_database(): void
    {
        $this->expectException(QueryException::class);
        $this->insert(['status' => 'rejected']);
    }

    public function test_company_kosong_ditolak_database(): void
    {
        $this->expectException(QueryException::class);
        $this->insert(['company' => '   ']);
    }

    public function test_position_kosong_ditolak_database(): void
    {
        $this->expectException(QueryException::class);
        $this->insert(['position' => '']);
    }

    public function test_company_null_ditolak_database(): void
    {
        $this->expectException(QueryException::class);
        $this->insert(['company' => null]);
    }

    public function test_lamaran_ganda_diterima(): void
    {
        $this->insert();
        $this->insert();

        $this->assertSame(2, DB::table('applications')->count());
    }
}
