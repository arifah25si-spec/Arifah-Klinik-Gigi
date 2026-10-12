<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use Illuminate\Http\Request;

class DokterController extends Controller
{
    /** READ - daftar data */
    public function index()
    {
        $items = Dokter::latest()->paginate(10);

        return view('admin.dokter.index', compact('items'));
    }

    /** CREATE - tampilkan form */
    public function create()
    {
        return view('admin.dokter.create', ['dokter' => new Dokter()]);
    }

    /** CREATE - simpan data */
    public function store(Request $request)
    {
        // Validasi: jika gagal Laravel otomatis redirect back + flash error + old input
        $data = $request->validate($this->rules(), $this->messages(), $this->attributes());

        try {
            Dokter::create($data);
        } catch (\Throwable $e) {
            report($e);

            return redirect()->back()->withInput()
                ->with('error', 'Data dokter gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->route('dokter.index')
            ->with('success', "Data dokter {$data['nama']} berhasil ditambahkan.");
    }

    /** UPDATE - tampilkan form edit */
    public function edit(Dokter $dokter)
    {
        return view('admin.dokter.edit', compact('dokter'));
    }

    /** UPDATE - simpan perubahan */
    public function update(Request $request, Dokter $dokter)
    {
        $data = $request->validate($this->rules($dokter->id),
         $this->messages(), $this->attributes());

        $dokter->fill($data);

        if (! $dokter->isDirty()) {
            return redirect()->route('dokter.index')
                ->with('info', 'Tidak ada perubahan pada data dokter.');
        }

        try {
            $dokter->save();
        } catch (\Throwable $e) {
            report($e);

            return redirect()->back()->withInput()
                ->with('error', 'Data dokter gagal diperbarui. Silakan coba lagi.');
        }

        return redirect()->route('dokter.index')
            ->with('success', "Data dokter {$dokter->nama} berhasil diperbarui.");
    }

    /** DELETE - hapus data */
    public function destroy(Dokter $dokter)
    {
        $nama = $dokter->nama;

        try {
            $dokter->delete();
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('dokter.index')
                ->with('error', "Data dokter {$nama} gagal dihapus.");
        }

        return redirect()->route('dokter.index')
            ->with('success', "Data dokter {$nama} berhasil dihapus.");
    }

    private function rules(?int $ignoreId = null): array
    {
        return [
            'nama'         => 'required|max:100',
            'spesialisasi' => 'required|max:100',
            'no_str'       => ['required', 'max:30', 'unique:dokter,no_str'
            . ($ignoreId ? ",{$ignoreId}" : '')],
            'no_hp'        => ['required', 'regex:/^[0-9+]{8,15}$/'],
        ];
    }

    private function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'max'      => ':attribute maksimal :max karakter.',
            'email'    => 'Format :attribute tidak valid.',
            'date'     => 'Format :attribute tidak valid.',
            'integer'  => ':attribute harus berupa angka.',
            'in'       => ':attribute tidak valid.',
            'no_str.unique' => 'No. STR sudah terdaftar.',
            'no_hp.regex'   => 'No. HP hanya boleh angka (8-15 digit).',
        ];
    }

    private function attributes(): array
    {
        return [
            'nama' => 'Nama', 'spesialisasi' => 'Spesialisasi',
             'no_str' => 'No. STR', 'no_hp' => 'No. HP',
        ];
    }
}
