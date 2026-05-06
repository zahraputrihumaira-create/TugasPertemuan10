<?php

namespace Database\Seeders;

// PERBAIKAN 1: Ubah 'Facedes' menjadi 'Facades'
use App\Models\Masyarakat;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use Faker\Factory as Faker;


class MasyarakatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $data = [];

        // Catatan: $i <= 100 akan membuat 101 data.
        // Jika ingin pas 100, gunakan $i < 100
        for($i = 0; $i < 500; $i++) {
            $data[] = [
                'nomor_kk' => $faker->numerify('3###############'),
                'nomor_ktp' => $faker->nik(),
                'nama' => $faker->name(),
                'alamat' => $faker->text(),
                'jenis_kelamin' => $faker->randomElement(['laki-Laki', 'Perempuan']),
                // PERBAIKAN 2: Ubah 'create_at' menjadi 'created_at' (jika menggunakan default timestamps)
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('masyarakats')->insert($data);
    }
}  