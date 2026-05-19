<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Icd10;

class Icd10Seeder extends Seeder
{
    public function run()
    {
        $path = storage_path('app/icd10.csv');

        if (!file_exists($path)) {
            echo "File tidak ditemukan!\n";
            return;
        }

        $file = fopen($path, 'r');
        $header = fgetcsv($file);

        $count = 0;

        while (($row = fgetcsv($file)) !== false) {
            Icd10::create([
                'code' => $row[0],
                'description' => $row[1] ?? null,
                'category' => $row[2] ?? null,
                'chapter' => $row[3] ?? null,
            ]);
            $count++;
        }

        fclose($file);

        echo "Import selesai: $count data\n";
    }
}
