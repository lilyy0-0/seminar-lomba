<?php
namespace App\Services\Kegiatan;

class LombaKegiatan extends KegiatanDasar
{
    public function getJenisKegiatan(): string
    {
        return 'Lomba';
    }

    public function getInformasi(): array
    {
        $informasi = parent::getInformasi();

        $informasi['jenis'] = 'Lomba';
        $informasi['batas_pendaftaran'] =
            $this->getDataKegiatan()->batas_pendaftaran;

        return $informasi;
    }
}
