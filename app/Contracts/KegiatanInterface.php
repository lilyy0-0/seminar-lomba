<?php

namespace App\Contracts;

interface KegiatanInterface
{
    public function getInformasi(): array;

    public function getJenisKegiatan(): string;
}