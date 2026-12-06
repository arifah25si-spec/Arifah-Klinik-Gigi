<?php

namespace App\Http\Controllers;

use App\Models\LayananImage;
use Illuminate\Support\Facades\Storage;

class LayananGambarController extends Controller
{
    // Hapus satu gambar layanan (file fisik + baris di database)
    public function destroy(LayananImage $gambar)
    {
        Storage::disk('public')->delete($gambar->filename);
        $gambar->delete();

        return back()->with('success', 'Gambar berhasil dihapus!');
    }
}
