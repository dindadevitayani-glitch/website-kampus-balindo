<?php

namespace App\Filament\Resources\News\Pages;

use App\Filament\Resources\News\NewsResource;
use Filament\Resources\Pages\CreateRecord;

class CreateNews extends CreateRecord
{
    protected static string $resource = NewsResource::class;
    protected function getRedirectUrl(): string
    {
        // Pilihan 1: Kembali ke daftar/tabel Testimonial
        return $this->getResource()::getUrl('index');

        // Pilihan 2: Jika ingin benar-benar ke Dashboard utama admin
        // return filament()->getPanel()->getUrl();
    }
}
