<?php

namespace Database\Seeders;

use App\Models\Layanan;
use Illuminate\Database\Seeder;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Konsultasi & Pemeriksaan', 'Pemeriksaan kondisi gigi dan mulut', 50000, 15],
            ['Scaling (Pembersihan Karang Gigi)', 'Membersihkan karang gigi dan plak', 250000, 45],
            ['Tambal Gigi', 'Penambalan gigi berlubang dengan komposit', 300000, 45],
            ['Cabut Gigi', 'Pencabutan gigi dengan anestesi lokal', 200000, 30],
            ['Pemasangan Behel', 'Perawatan ortodonti kawat gigi', 5000000, 90],
        ];

        foreach ($data as [$nama, $desk, $tarif, $durasi]) {
            Layanan::updateOrCreate(['nama_layanan' => $nama], [
                'deskripsi' => $desk, 'tarif' => $tarif, 'durasi_menit' => $durasi,
            ]);
        }
    }
}
