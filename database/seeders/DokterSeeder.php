<?php

namespace Database\Seeders;

use App\Models\Dokter;
use Illuminate\Database\Seeder;

class DokterSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['drg. Arifah Rahmawati', 'Dokter Gigi Umum', 'STR-GG-0001', '081111111111'],
            ['drg. Fajar Nugroho, Sp.Ort', 'Ortodonti', 'STR-GG-0002', '081222222222'],
            ['drg. Maya Sari, Sp.KGA', 'Kedokteran Gigi Anak', 'STR-GG-0003', '081333333333'],
            ['drg. Hendra Putra, Sp.BM', 'Bedah Mulut', 'STR-GG-0004', '081444444444'],
        ];

        foreach ($data as [$nama, $spes, $str, $hp]) {
            Dokter::updateOrCreate(['no_str' => $str], [
                'nama' => $nama, 'spesialisasi' => $spes, 'no_hp' => $hp,
            ]);
        }
    }
}
