<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JadwalController extends Controller
{
    /** READ - daftar jadwal + nama dokter (JOIN) */
    public function index()
    {
        $items = DB::table('jadwal_praktik')
            ->join('dokter', 'jadwal_praktik.dokter_id', '=', 'dokter.id')
            ->select(
                'jadwal_praktik.*',
                'dokter.nama as nama_dokter',
                'dokter.spesialisasi'
            )
            ->orderBy('dokter.nama')
            ->orderBy('jadwal_praktik.hari')
            ->paginate(10);

        return view('admin.jadwal.index', compact('items'));
    }

    /** CREATE - tampilkan form */
    public function create()
    {
        return view('admin.jadwal.create', [
            'jadwal'     => null,
            'dokterList' => DB::table('dokter')->orderBy('nama')->get(),
            'hariList'   => $this->hariList(),
        ]);
    }

    /** CREATE - simpan data */
    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages(), $this->attributes());

        try {
            // Query Builder tidak mengisi timestamps otomatis, jadi diisi manual
            DB::table('jadwal_praktik')->insert($data + [
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (\Throwable $e) {
            report($e);

            return redirect()->back()->withInput()
                ->with('error', 'Jadwal gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->route('jadwal.index')
            ->with('success', 'Jadwal praktik berhasil ditambahkan.');
    }

    /** UPDATE - tampilkan form edit */
    public function edit($id)
    {
        // Tidak ada route model binding di Query Builder, cari manual
        $jadwal = DB::table('jadwal_praktik')->where('id', $id)->first();
        abort_if(! $jadwal, 404);

        return view('admin.jadwal.edit', [
            'jadwal'     => $jadwal,
            'dokterList' => DB::table('dokter')->orderBy('nama')->get(),
            'hariList'   => $this->hariList(),
        ]);
    }

    /** UPDATE - simpan perubahan */
    public function update(Request $request, $id)
    {
        $data = $request->validate($this->rules(), $this->messages(), $this->attributes());

        abort_if(! DB::table('jadwal_praktik')->where('id', $id)->exists(), 404);

        try {
            DB::table('jadwal_praktik')
                ->where('id', $id)
                ->update($data + ['updated_at' => now()]);
        } catch (\Throwable $e) {
            report($e);

            return redirect()->back()->withInput()
                ->with('error', 'Jadwal gagal diperbarui. Silakan coba lagi.');
        }

        return redirect()->route('jadwal.index')
            ->with('success', 'Jadwal praktik berhasil diperbarui.');
    }

    /** DELETE - hapus data */
    public function destroy($id)
    {
        try {
            DB::table('jadwal_praktik')->where('id', $id)->delete();
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('jadwal.index')
                ->with('error', 'Jadwal gagal dihapus.');
        }

        return redirect()->route('jadwal.index')
            ->with('success', 'Jadwal praktik berhasil dihapus.');
    }

    private function hariList(): array
    {
        return ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
    }

    private function rules(): array
    {
        return [
            'dokter_id'   => 'required|exists:dokter,id',
            'hari'        => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai'   => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
        ];
    }

    private function messages(): array
    {
        return [
            'required'          => ':attribute wajib diisi.',
            'exists'            => ':attribute yang dipilih tidak valid.',
            'in'                => ':attribute tidak valid.',
            'date_format'       => 'Format :attribute tidak valid.',
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
        ];
    }

    private function attributes(): array
    {
        return [
            'dokter_id' => 'Dokter', 'hari' => 'Hari',
            'jam_mulai' => 'Jam mulai', 'jam_selesai' => 'Jam selesai',
        ];
    }
}
