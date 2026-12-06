<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LayananImage extends Model
{
    protected $table      = 'layanan_images';
    protected $primaryKey = 'id';
    protected $fillable   = ['layanan_id', 'filename'];

    public function layanan()
    {
        return $this->belongsTo(Layanan::class);
    }
    public function images()
    {
        return $this->hasMany(LayananImage::class);
    }
}
