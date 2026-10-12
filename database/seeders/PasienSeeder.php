<?php

namespace Database\Seeders;

use App\Models\Pasien;
use Illuminate\Database\Seeder;

class PasienSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['RM-0001', 'Budi Santoso', 'L', '1990-03-14', '081234567890', 'Pekanbaru'],
            ['RM-0002', 'Siti Aminah', 'P', '1995-07-21', '082134567891', 'Pekanbaru'],
            ['RM-0003', 'Andi Wijaya', 'L', '2001-11-02', '085212345678', 'Siak'],
            ['RM-0004', 'Dewi Lestari', 'P', '1988-01-30', '081398765432', 'Kampar'],
            ['RM-0005', 'Rizky Pratama', 'L', '2005-09-09', '087712345678', 'Pekanbaru'],
        ];

        foreach ($data as [$rm, $nama, $jk, $lahir, $hp, $alamat]) {
            Pasien::updateOrCreate(['no_rm' => $rm], [
                'nama' => $nama, 'jenis_kelamin' => $jk, 'tanggal_lahir' => $lahir,
                'no_hp' => $hp, 'alamat' => $alamat,
            ]);
        }
    }
}
