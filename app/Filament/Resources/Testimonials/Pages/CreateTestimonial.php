<?php

namespace App\Filament\Resources\Testimonials\Pages;

use App\Filament\Resources\Testimonials\TestimonialResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTestimonial extends CreateRecord
{
    protected static string $resource = TestimonialResource::class;

    protected function getRedirectUrl(): string
    {
        // Pilihan 1: Kembali ke daftar/tabel Testimonial
        return $this->getResource()::getUrl('index');

        // Pilihan 2: Jika ingin benar-benar ke Dashboard utama admin
        // return filament()->getPanel()->getUrl();
    }
}
