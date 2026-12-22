<?php
namespace App\Services\Kegiatan;

use App\Models\Kegiatan;
use InvalidArgumentException;

class KegiatanFactory
{
    public static function buat(Kegiatan $kegiatan): KegiatanDasar
    {
        $jenis = $kegiatan->kategori->nama_kategori;

        switch (strtolower($jenis)) {
            case 'seminar':
                return new SeminarKegiatan($kegiatan);

            case 'lomba':
                return new LombaKegiatan($kegiatan);

            default:
                throw new InvalidArgumentException(
                    'Kategori kegiatan tidak dikenali.'
                );
        }
    }
}
