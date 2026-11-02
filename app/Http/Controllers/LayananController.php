<?php

namespace App\Http\Controllers;

use App\Models\KategoriLayanan;
use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    /** READ - daftar data */
    public function index()
    {
        $items = Layanan::with('kategori')->latest()->paginate(10);

        return view('admin.layanan.index', compact('items'));
    }

    /** CREATE - tampilkan form */
    public function create()
    {
        return view('admin.layanan.create', [
            'layanan'      => new Layanan(),
            'kategoriList' => KategoriLayanan::orderBy('nama')->get(),
        ]);
    }

    /** CREATE - simpan data */
    public function store(Request $request)
    {
        // Validasi: jika gagal Laravel otomatis redirect back + flash error + old input
        $data = $request->validate($this->rules(), $this->messages(), $this->attributes());

        try {
            Layanan::create($data);
        } catch (\Throwable $e) {
            report($e);

            return redirect()->back()->withInput()
                ->with('error', 'Data layanan gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->route('layanan.index')
            ->with('success', "Data layanan {$data['nama_layanan']} berhasil ditambahkan.");
    }

    /** UPDATE - tampilkan form edit */
    public function edit(Layanan $layanan)
    {
        return view('admin.layanan.edit', [
            'layanan'      => $layanan,
            'kategoriList' => KategoriLayanan::orderBy('nama')->get(),
        ]);
    }

    /** UPDATE - simpan perubahan */
    public function update(Request $request, Layanan $layanan)
    {
        $data = $request->validate($this->rules($layanan->id), $this->messages(), $this->attributes());

        $layanan->fill($data);

        if (! $layanan->isDirty()) {
            return redirect()->route('layanan.index')
                ->with('info', 'Tidak ada perubahan pada data layanan.');
        }

        try {
            $layanan->save();
        } catch (\Throwable $e) {
            report($e);

            return redirect()->back()->withInput()
                ->with('error', 'Data layanan gagal diperbarui. Silakan coba lagi.');
        }

        return redirect()->route('layanan.index')
            ->with('success', "Data layanan {$layanan->nama_layanan} berhasil diperbarui.");
    }

    /** DELETE - hapus data */
    public function destroy(Layanan $layanan)
    {
        $nama = $layanan->nama_layanan;

        try {
            $layanan->delete();
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('layanan.index')
                ->with('error', "Data layanan {$nama} gagal dihapus.");
        }

        return redirect()->route('layanan.index')
            ->with('success', "Data layanan {$nama} berhasil dihapus.");
    }

    private function rules(?int $ignoreId = null): array
    {
        return [
            'kategori_layanan_id' => 'required|exists:kategori_layanan,id',
            'nama_layanan' => ['required', 'max:100', 'unique:layanan,nama_layanan' . ($ignoreId ? ",{$ignoreId}" : '')],
            'deskripsi'    => 'nullable|max:255',
            'tarif'        => 'required|integer|min:0',
            'durasi_menit' => 'required|integer|min:5|max:480',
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
            'exists'   => ':attribute yang dipilih tidak valid.',
            'nama_layanan.unique' => 'Nama layanan sudah ada.',
            'durasi_menit.min'    => 'Durasi minimal 5 menit.',
            'durasi_menit.max'    => 'Durasi maksimal 480 menit.',
        ];
    }

    private function attributes(): array
    {
        return [
            'kategori_layanan_id' => 'Kategori',
            'nama_layanan' => 'Nama layanan', 'deskripsi' => 'Deskripsi', 'tarif' => 'Tarif', 'durasi_menit' => 'Durasi',
        ];
    }
}
