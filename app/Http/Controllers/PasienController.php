<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    /** READ - daftar data */
    public function index()
    {
        $items = Pasien::latest()->paginate(10);

        return view('admin.pasien.index', compact('items'));
    }

    /** CREATE - tampilkan form */
    public function create()
    {
        return view('admin.pasien.create', ['pasien' => new Pasien()]);
    }

    /** CREATE - simpan data */
    public function store(Request $request)
    {
        // Validasi: jika gagal Laravel otomatis redirect back + flash error + old input
        $data = $request->validate($this->rules(), $this->messages(), $this->attributes());

        try {
            Pasien::create($data);
        } catch (\Throwable $e) {
            report($e);

            return redirect()->back()->withInput()
                ->with('error', 'Data pasien gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->route('pasien.index')
            ->with('success', "Data pasien {$data['nama']} berhasil ditambahkan.");
    }

    /** UPDATE - tampilkan form edit */
    public function edit(Pasien $pasien)
    {
        return view('admin.pasien.edit', compact('pasien'));
    }

    /** UPDATE - simpan perubahan */
    public function update(Request $request, Pasien $pasien)
    {
        $data = $request->validate($this->rules($pasien->id),
         $this->messages(), $this->attributes());

        $pasien->fill($data);

        if (! $pasien->isDirty()) {
            return redirect()->route('pasien.index')
                ->with('info', 'Tidak ada perubahan pada
                data pasien.');
        }

        try {
            $pasien->save();
        } catch (\Throwable $e) {
            report($e);

            return redirect()->back()->withInput()
                ->with('error', 'Data pasien gagal diperbarui. Silakan coba lagi.');
        }

        return redirect()->route('pasien.index')
            ->with('success', "Data pasien {$pasien->nama} berhasil diperbarui.");
    }

    /** DELETE - hapus data */
    public function destroy(Pasien $pasien)
    {
        $nama = $pasien->nama;

        try {
            $pasien->delete();
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('pasien.index')
                ->with('error', "Data pasien {$nama}
                 gagal dihapus.");
        }

        return redirect()->route('pasien.index')
            ->with('success', "Data pasien {$nama}
            berhasil dihapus.");
    }

    private function rules(?int $ignoreId = null): array
    {
        return [
            'no_rm'         => ['required', 'max:20',
            'unique:pasien,no_rm' . ($ignoreId ? ",{$ignoreId}" : '')],
            'nama'          => 'required|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date|before:today',
            'no_hp'         => ['required', 'regex:/^[0-9+]{8,15}$/'],
            'alamat'        => 'nullable|max:255',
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
            'no_rm.unique'         => 'No. RM sudah dipakai pasien lain.',
            'no_hp.regex'          => 'No. HP hanya boleh angka (8-15 digit).',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
        ];
    }

    private function attributes(): array
    {
        return [
            'no_rm' => 'No. RM', 'nama' => 'Nama', 'jenis_kelamin' => 'Jenis kelamin',
            'tanggal_lahir' => 'Tanggal lahir', 'no_hp' => 'No. HP', 'alamat' => 'Alamat',
        ];
    }
}
