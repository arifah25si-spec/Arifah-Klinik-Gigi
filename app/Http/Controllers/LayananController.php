<?php

namespace App\Http\Controllers;

use App\Models\KategoriLayanan;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

class LayananController extends Controller
{
    /** READ - daftar data */
    public function index()
    {
        $items = Layanan::with(['kategori', 'images'])->latest()->paginate(10);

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
            // 'filename' bukan kolom tabel layanan, jadi dibuang dari data utama
            $layanan = Layanan::create(Arr::except($data, ['filename']));

            // Simpan semua gambar yang diupload (satu baris per gambar di layanan_images)
            $this->simpanGambar($request, $layanan);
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
        $layanan->load('images');

        return view('admin.layanan.edit', [
            'layanan'      => $layanan,
            'kategoriList' => KategoriLayanan::orderBy('nama')->get(),
        ]);
    }

    /** UPDATE - simpan perubahan */
    public function update(Request $request, Layanan $layanan)
    {
        $data = $request->validate($this->rules($layanan->id), $this->messages(), $this->attributes());

        $layanan->fill(Arr::except($data, ['filename']));

        $adaGambarBaru = $request->hasFile('filename');

        // Tidak ada perubahan data dan tidak ada gambar baru
        if (! $layanan->isDirty() && ! $adaGambarBaru) {
            return redirect()->route('layanan.index')
                ->with('info', 'Tidak ada perubahan pada data layanan.');
        }

        try {
            $layanan->save();

            // Tambahkan gambar baru (gambar lama tetap ada)
            $this->simpanGambar($request, $layanan);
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

        // Catat path file dulu, karena baris gambar ikut terhapus otomatis (cascade)
        $pathGambar = $layanan->images()->pluck('filename');

        try {
            $layanan->delete();
        } catch (\Throwable $e) {
            report($e);

            return redirect()->route('layanan.index')
                ->with('error', "Data layanan {$nama} gagal dihapus.");
        }

        // Hapus file fisiknya dari storage supaya tidak menumpuk
        foreach ($pathGambar as $path) {
            Storage::disk('public')->delete($path);
        }

        return redirect()->route('layanan.index')
            ->with('success', "Data layanan {$nama} berhasil dihapus.");
    }

    /**
     * Simpan banyak gambar sekaligus.
     * File fisik -> storage/app/public/layanan_images
     * Path-nya    -> tabel layanan_images (relasi satu layanan banyak gambar)
     */
    private function simpanGambar(Request $request, Layanan $layanan): void
    {
        if (! $request->hasFile('filename')) {
            return;
        }

        foreach ($request->file('filename') as $file) {
            if ($file->isValid()) {
                $path = $file->store('layanan_images', 'public');
                $layanan->images()->create(['filename' => $path]);
            }
        }
    }

    private function rules(?int $ignoreId = null): array
    {
        return [
            'kategori_layanan_id' => 'required|exists:kategori_layanan,id',
            'nama_layanan' => ['required', 'max:100', 'unique:layanan,nama_layanan' . ($ignoreId ? ",{$ignoreId}" : '')],
            'deskripsi'    => 'nullable|max:255',
            'tarif'        => 'required|integer|min:0',
            'durasi_menit' => 'required|integer|min:5|max:480',
            // Upload multiple: filename[] boleh kosong, tiap file harus gambar maks 2 MB
            'filename'     => 'nullable|array',
            'filename.*'   => 'image|mimes:jpg,jpeg,png,webp|max:2048',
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
            'filename.*.image'    => 'Setiap file harus berupa gambar.',
            'filename.*.mimes'    => 'Gambar harus berformat JPG, PNG, atau WEBP.',
            'filename.*.max'      => 'Ukuran setiap gambar maksimal 2 MB.',
        ];
    }

    private function attributes(): array
    {
        return [
            'kategori_layanan_id' => 'Kategori',
            'nama_layanan' => 'Nama layanan', 'deskripsi' => 'Deskripsi', 'tarif' => 'Tarif', 'durasi_menit' => 'Durasi',
            'filename' => 'Gambar',
        ];
    }
}
