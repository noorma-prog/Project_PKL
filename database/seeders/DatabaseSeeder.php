<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Akun Administrator Awal (Produksi & Fresh Install)
        // PERLINDUNGAN: Jangan menimpa akun Admin jika sudah ada di database.
        $existingAdmin = User::where('role', User::ROLE_ADMIN)->first();

        if (! $existingAdmin) {
            $adminInitialPassword = env('ADMIN_INITIAL_PASSWORD');
            if (empty($adminInitialPassword)) {
                $adminInitialPassword = Str::password(16, letters: true, numbers: true, symbols: true, spaces: false);
                $this->command?->info("Akun Admin awal berhasil dibuat: admin@polda.go.id | Kata sandi sementara: {$adminInitialPassword}");
            }

            User::create([
                'name' => 'Administrator TIK POLDA',
                'email' => 'admin@polda.go.id',
                'password' => Hash::make($adminInitialPassword),
                'role' => User::ROLE_ADMIN,
                'nrp_nip' => '198801012010121001',
                'phone_number' => '081234567890',
                'alamat' => 'Gedung Bid TIK POLDA Lt. 2, Jl. Sudirman No. 1',
                'satuan_kerja' => 'Bid TIK POLDA',
                'is_active' => true,
                'approval_status' => User::APPROVAL_ACTIVE,
            ]);
        }

        // 3. Akun dan Data Demo (Hanya berjalan di lingkungan lokal / testing)
        if (app()->environment('local', 'testing')) {
            $this->call(DemoDataSeeder::class);
        }
    }
}

