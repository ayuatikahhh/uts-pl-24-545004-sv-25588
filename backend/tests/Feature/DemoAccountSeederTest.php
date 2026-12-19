<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class DemoAccountSeederTest extends TestCase
{
    use RefreshDatabase;

    private function demoUser(): User
    {
        return User::where('email', 'demo@example.com')->firstOrFail();
    }

    public function test_sandi_akun_demo_diambil_dari_env(): void
    {
        config(['demo.password' => 'sandi-dari-env-123']);

        $this->seed(DatabaseSeeder::class);

        $this->assertTrue(Hash::check('sandi-dari-env-123', $this->demoUser()->password));
        $this->assertFalse(Hash::check('password', $this->demoUser()->password));
    }

    public function test_mengganti_sandi_mencabut_token_lama(): void
    {
        config(['demo.password' => 'sandi-lama-123456']);
        $this->seed(DatabaseSeeder::class);
        $this->demoUser()->createToken('api');

        config(['demo.password' => 'sandi-baru-123456']);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(0, $this->demoUser()->tokens()->count());
        $this->postJson('/api/login', [
            'email' => 'demo@example.com',
            'password' => 'sandi-lama-123456',
        ])->assertStatus(401);
    }

    public function test_seeder_ulang_dengan_sandi_sama_tidak_mencabut_token(): void
    {
        config(['demo.password' => 'sandi-tetap-123456']);
        $this->seed(DatabaseSeeder::class);
        $this->demoUser()->createToken('api');

        $this->seed(DatabaseSeeder::class);

        $this->assertSame(1, $this->demoUser()->tokens()->count());
    }

    public function test_seeder_berhenti_jika_sandi_kosong(): void
    {
        config(['demo.password' => null]);

        $this->expectException(RuntimeException::class);

        $this->seed(DatabaseSeeder::class);
    }
}
