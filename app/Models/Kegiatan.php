<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kegiatan extends Model
{
    protected $table = 'kegiatan';
    protected $primaryKey = 'id_kegiatan';
    public $timestamps = false;

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }
    protected $fillable = [
    'id_kategori',
    'judul',
    'deskripsi',
    'penyelenggara',
    'tanggal',
    'batas_pendaftaran',
    'lokasi',
    'biaya',
    'link_pendaftaran',
];
}