<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Pasien;
use App\Models\Dokter;
use App\Models\Layanan;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlahUser = User::count();
        $jumlahPasien = Pasien::count();
        $jumlahDokter = Dokter::count();
        $jumlahLayanan = Layanan::count();

        return view('admin.index', [
            'jumlahUser' => $jumlahUser,
            'jumlahPasien' => $jumlahPasien,
            'jumlahDokter' => $jumlahDokter,
            'jumlahLayanan' => $jumlahLayanan,
        ]);
    }
}
