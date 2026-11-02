<?php

namespace App\Http\Controllers;

use App\Models\KategoriLayanan;
use Illuminate\Http\Request;

class KategoriLayananController extends Controller
{
    /** READ - daftar data */
    public function index()
    {
        $items = KategoriLayanan::withCount('layanan')->latest()->paginate(10);

        return view('admin.kategori.index', compact('items'));
    }

    /** CREATE - tampilkan form */
    public function create()
    {
        return view('admin.kategori.create', ['kategori' => new KategoriLayanan()]);
    }

    /** CREATE - simpan data */
    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages(), $this->attributes());

        try {
            KategoriLayanan::create($data);
        } catch (\Throwable $e) {
            report($e);

            return redirect()->back()->withInput()
                ->with('error', 'Data kategori gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->route('kategori-layanan.index')
            ->with('success', "Kategori {$data['nama']} berhasil ditambahkan.");
    }

    /** UPDATE - tampilkan form edit */
    public function edit(KategoriLayanan $kategoriLayanan)
    {
        return view('admin.kategori.edit', ['kategori' => $kategoriLayanan]);
    }

    /** UPDATE - simpan perubahan */
    public function update(Request $request, KategoriLayanan $kategoriLayanan)
    {
        $data = $request->validate($this->rules($kategoriLayanan->id), $this->messages(), $this->attributes());

        $kategoriLayanan->fill($data);

        if (! $kategoriLayanan->isDirty()) {
            return redirect()->route('kategori-layanan.index')
                ->with('info', 'Tidak ada perubahan pada data kategori.');
        }

        try {
            $kategoriLayanan->save();
        } catch (\Throwable $e) {
            report($e);

            return redirect()->back()->withInput()
                ->with('error', 'Data kategori gagal diperbarui. Silakan coba lagi.');
        }

        return redirect()->route('kategori-layanan.index')
            ->with('success', "Kategori {$kategoriLayanan->nama} berhasil diperbarui.");
    }

    /** DELETE - hapus data */
    public function destroy(KategoriLayanan $kategoriLayanan)
    {
        $nama = $kategoriLayanan->nama;

        try {
            $kategoriLayanan->delete();
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('kategori-layanan.index')
                ->with('error', "Kategori {$nama} gagal dihapus.");
        }

        return redirect()->route('kategori-layanan.index')
            ->with('success', "Kategori {$nama} berhasil dihapus.");
    }

    private function rules(?int $ignoreId = null): array
    {
        return [
            'nama'      => ['required', 'max:100', 'unique:kategori_layanan,nama' . ($ignoreId ? ",{$ignoreId}" : '')],
            'deskripsi' => 'nullable|max:255',
        ];
    }

    private function messages(): array
    {
        return [
            'required'    => ':attribute wajib diisi.',
            'max'         => ':attribute maksimal :max karakter.',
            'nama.unique' => 'Nama kategori sudah ada.',
        ];
    }

    private function attributes(): array
    {
        return [
            'nama' => 'Nama kategori', 'deskripsi' => 'Deskripsi',
        ];
    }
}
