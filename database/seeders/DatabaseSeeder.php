<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Database\Seeders\Icd10Seeder; // ⬅️ TAMBAHKAN INI

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seeder ICD10
        $this->call(Icd10Seeder::class); // ⬅️ TAMBAHKAN INI

        // Optional: user (boleh dihapus kalau gak perlu)
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
