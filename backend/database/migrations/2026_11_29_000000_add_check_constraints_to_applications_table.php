<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Menegakkan aturan PRD di database, bukan hanya di validasi API:
 * - BR5: company dan position tidak boleh kosong (NOT NULL saja masih menerima '').
 * - BR6: status hanya 'applied' atau 'interview'.
 *
 * Nilai status ditulis langsung (bukan Application::STATUSES) supaya migrasi
 * tetap sama walaupun konstanta di model berubah nanti; perubahan status
 * harus lewat migrasi baru.
 *
 * Butuh MySQL 8.0.16+ (CHECK constraint baru benar-benar ditegakkan sejak versi itu).
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE applications
            ADD CONSTRAINT applications_status_check CHECK (status IN ('applied', 'interview')),
            ADD CONSTRAINT applications_company_not_blank CHECK (CHAR_LENGTH(TRIM(company)) > 0),
            ADD CONSTRAINT applications_position_not_blank CHECK (CHAR_LENGTH(TRIM(position)) > 0)");
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE applications
            DROP CHECK applications_status_check,
            DROP CHECK applications_company_not_blank,
            DROP CHECK applications_position_not_blank');
    }
};
