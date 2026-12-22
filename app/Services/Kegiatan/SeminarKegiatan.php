<?php
namespace App\Services\Kegiatan;

class SeminarKegiatan extends KegiatanDasar
{
    public function getJenisKegiatan(): string
    {
        return 'Seminar';
    }

    public function getInformasi(): array
    {
        $informasi = parent::getInformasi();

        $informasi['jenis'] = 'Seminar';

        return $informasi;
    }
}
