<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Interview;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class InterviewApiTest extends TestCase
{
    use RefreshDatabase;

    private function login(): void
    {
        Sanctum::actingAs(User::factory()->create());
    }

    private function interviewApplication(): Application
    {
        return Application::factory()->create(['status' => 'interview']);
    }

    // AC-J1
    public function test_semua_endpoint_jadwal_ditolak_401_tanpa_token(): void
    {
        $interview = Interview::factory()->create();
        $id = $interview->application_id;

        $this->getJson("/api/applications/{$id}/interviews")->assertStatus(401);
        $this->postJson("/api/applications/{$id}/interviews", [])->assertStatus(401);
        $this->deleteJson("/api/interviews/{$interview->id}")->assertStatus(401);
    }

    // AC-J2
    public function test_menambah_jadwal_pada_lamaran_interview_berhasil_201(): void
    {
        $this->login();
        $application = $this->interviewApplication();

        $this->postJson("/api/applications/{$application->id}/interviews", [
            'scheduled_at' => '2026-12-01 09:30',
            'note' => 'Wawancara HR via Zoom',
        ])
            ->assertCreated()
            ->assertJsonPath('data.application_id', $application->id)
            ->assertJsonPath('data.scheduled_at', '2026-12-01 09:30')
            ->assertJsonPath('data.note', 'Wawancara HR via Zoom');

        $this->assertDatabaseCount('interviews', 1);
    }

    // AC-J3
    public function test_menambah_jadwal_pada_lamaran_applied_ditolak_422(): void
    {
        $this->login();
        $application = Application::factory()->create(['status' => 'applied']);

        $this->postJson("/api/applications/{$application->id}/interviews", [
            'scheduled_at' => '2026-12-01 09:30',
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('application');

        $this->assertDatabaseCount('interviews', 0);
    }

    // AC-J4
    public function test_jadwal_keempat_ditolak_422(): void
    {
        $this->login();
        $application = $this->interviewApplication();
        foreach (['2026-12-01 09:00', '2026-12-02 09:00', '2026-12-03 09:00'] as $time) {
            $this->postJson("/api/applications/{$application->id}/interviews", ['scheduled_at' => $time])
                ->assertCreated();
        }

        $this->postJson("/api/applications/{$application->id}/interviews", [
            'scheduled_at' => '2026-12-04 09:00',
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors('application');

        $this->assertDatabaseCount('interviews', 3);
    }

    // AC-J5
    public function test_waktu_yang_sama_pada_lamaran_yang_sama_ditolak_422(): void
    {
        $this->login();
        $application = $this->interviewApplication();
        $url = "/api/applications/{$application->id}/interviews";

        $this->postJson($url, ['scheduled_at' => '2026-12-01 09:30'])->assertCreated();

        $this->postJson($url, ['scheduled_at' => '2026-12-01 09:30'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('scheduled_at');
    }

    // AC-J6
    public function test_waktu_tidak_diisi_atau_salah_format_ditolak_422(): void
    {
        $this->login();
        $url = '/api/applications/'.$this->interviewApplication()->id.'/interviews';

        $this->postJson($url, [])->assertStatus(422)->assertJsonValidationErrors('scheduled_at');
        $this->postJson($url, ['scheduled_at' => '01-12-2026 09:30'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('scheduled_at');
    }

    // AC-J7
    public function test_catatan_lebih_dari_255_karakter_ditolak_422(): void
    {
        $this->login();
        $url = '/api/applications/'.$this->interviewApplication()->id.'/interviews';

        $this->postJson($url, ['scheduled_at' => '2026-12-01 09:30', 'note' => str_repeat('a', 256)])
            ->assertStatus(422)
            ->assertJsonValidationErrors('note');
    }

    // AC-J8
    public function test_daftar_jadwal_urut_dari_waktu_terdekat(): void
    {
        $this->login();
        $application = $this->interviewApplication();
        $application->interviews()->create(['scheduled_at' => '2026-12-03 10:00']);
        $application->interviews()->create(['scheduled_at' => '2026-12-01 10:00']);
        Interview::factory()->create(); // milik lamaran lain, tidak boleh ikut

        $this->getJson("/api/applications/{$application->id}/interviews")
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.scheduled_at', '2026-12-01 10:00')
            ->assertJsonPath('data.1.scheduled_at', '2026-12-03 10:00');
    }

    // AC-J9
    public function test_jadwal_tetap_ada_saat_status_kembali_ke_applied(): void
    {
        $this->login();
        $application = $this->interviewApplication();
        $application->interviews()->create(['scheduled_at' => '2026-12-01 10:00']);

        $this->putJson("/api/applications/{$application->id}", [
            'company' => $application->company,
            'position' => $application->position,
            'status' => 'applied',
        ])->assertOk();

        $this->getJson("/api/applications/{$application->id}/interviews")
            ->assertOk()
            ->assertJsonCount(1, 'data');
    }

    // AC-J10
    public function test_menghapus_jadwal_berhasil_200(): void
    {
        $this->login();
        $interview = Interview::factory()->create();

        $this->deleteJson("/api/interviews/{$interview->id}")
            ->assertOk()
            ->assertJson(['message' => 'Jadwal dihapus.']);

        $this->assertDatabaseMissing('interviews', ['id' => $interview->id]);
    }

    // AC-J11
    public function test_lamaran_atau_jadwal_yang_tidak_ada_404(): void
    {
        $this->login();

        $this->getJson('/api/applications/999/interviews')->assertNotFound();
        $this->postJson('/api/applications/999/interviews', ['scheduled_at' => '2026-12-01 09:30'])
            ->assertNotFound();
        $this->deleteJson('/api/interviews/999')->assertNotFound();
    }
}