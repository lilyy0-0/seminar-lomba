<?php
namespace App\Services\Kegiatan;

use App\Contracts\KegiatanInterface;
use App\Models\Kegiatan;

abstract class KegiatanDasar implements KegiatanInterface
{
    private Kegiatan $kegiatan;

    public function __construct(Kegiatan $kegiatan)
    {
        $this->kegiatan = $kegiatan;
    }

    protected function getDataKegiatan(): Kegiatan
    {
        return $this->kegiatan;
    }

    public function getInformasi(): array
    {
        return [
            'judul' => $this->kegiatan->judul,
            'penyelenggara' => $this->kegiatan->penyelenggara,
            'tanggal' => $this->kegiatan->tanggal,
            'lokasi' => $this->kegiatan->lokasi,
            'biaya' => $this->kegiatan->biaya,
        ];
    }

    abstract public function getJenisKegiatan(): string;
}
