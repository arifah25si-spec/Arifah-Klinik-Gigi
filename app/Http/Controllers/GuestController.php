<?php

namespace App\Http\Controllers;

use App\Models\KategoriLayanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GuestController extends Controller
{
    public function index(Request $request)
    {
        $hariList = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

        // ELOQUENT: kategori beserta layanannya (eager loading), hanya kategori yang punya layanan
        $kategori = KategoriLayanan::with(['layanan' => fn ($q) => $q->orderBy('nama_layanan')])
            ->has('layanan')
            ->orderBy('nama')
            ->get();

        // QUERY BUILDER: jadwal + dokter (JOIN), filter hari bersifat opsional (WHERE)
        $hari = in_array($request->query('hari'), $hariList) ? $request->query('hari') : null;

        $jadwal = DB::table('jadwal_praktik')
            ->join('dokter', 'jadwal_praktik.dokter_id', '=', 'dokter.id')
            ->select(
                'dokter.nama as nama_dokter',
                'dokter.spesialisasi',
                'jadwal_praktik.hari',
                'jadwal_praktik.jam_mulai',
                'jadwal_praktik.jam_selesai'
            )
            ->when($hari, fn ($q) => $q->where('jadwal_praktik.hari', $hari))
            ->orderByRaw("FIELD(jadwal_praktik.hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu')")
            ->orderBy('jadwal_praktik.jam_mulai')
            ->get();

        return view('guest.index', compact('kategori', 'jadwal', 'hari', 'hariList'));
    }
}
