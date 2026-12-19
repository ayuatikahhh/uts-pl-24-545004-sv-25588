<?php

namespace Database\Seeders;

use App\Models\Application;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedDemoAccount();

        // Lamaran contoh, hanya bila tabel masih kosong. Datanya tetap (tanpa Faker)
        // karena Faker adalah paket dev yang tidak ada di image produksi.
        if (Application::count() === 0) {
            $samples = [
                ['company' => 'PT Teknologi Nusantara', 'position' => 'Backend Developer Intern', 'status' => 'applied', 'deadline' => now()->addDays(14)->toDateString()],
                ['company' => 'Startup Kreasi Digital', 'position' => 'Frontend Developer Intern', 'status' => 'interview', 'deadline' => now()->addDays(21)->toDateString()],
                ['company' => 'CV Solusi Data', 'position' => 'QA Engineer Intern', 'status' => 'applied', 'deadline' => now()->addDays(30)->toDateString()],
            ];

            foreach ($samples as $sample) {
                Application::create($sample);
            }
        }
    }

    /**
     * Akun demo. Sandinya dibaca dari DEMO_PASSWORD di .env.
     *
     * Jika nilai di .env diganti, sandi akun ikut diganti dan semua token lama
     * dicabut, sehingga sandi yang bocor langsung tidak berlaku. Jika nilainya
     * sama, akun dibiarkan agar token yang sedang dipakai tidak ikut dicabut.
     */
    private function seedDemoAccount(): void
    {
        $password = config('demo.password');

        if (blank($password)) {
            throw new RuntimeException('DEMO_PASSWORD belum diisi di .env.');
        }

        $user = User::firstOrNew(['email' => 'demo@example.com']);

        if ($user->exists && Hash::check($password, $user->password)) {
            return;
        }

        $user->fill(['name' => 'Demo User', 'password' => $password])->save();
        $user->tokens()->delete();
    }
}
