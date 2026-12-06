<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $table = 'layanan';

    protected $fillable = ['kategori_layanan_id', 'nama_layanan', 'deskripsi', 'tarif', 'durasi_menit'];

    public function kategori()
    {
        return $this->belongsTo(KategoriLayanan::class, 'kategori_layanan_id');
    }
    public function images()
    {
        return $this->hasMany(LayananImage::class);
    }
}
