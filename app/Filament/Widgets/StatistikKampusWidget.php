<?php

namespace App\Filament\Widgets;

use App\Models\Fasilitas;
use App\Models\Gallery;
use App\Models\Instructor;
use App\Models\News;
use App\Models\Partner;
use App\Models\Program;
use App\Models\Testimonial;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatistikKampusWidget extends BaseWidget
{
    protected function getColumns(): int | array
    {
        return 3;
    }

    protected function getStats(): array
    {
        return [
            Stat::make('Program Pendidikan', Program::count())
                ->description('Program pelatihan & kursus')
                ->color('primary'),

            Stat::make('Fasilitas Kampus', Fasilitas::count())
                ->description('Sarana & ruang praktik')
                ->color('success'),

            Stat::make('Instruktur', Instructor::count())
                ->description('Tenaga pengajar aktif')
                ->color('info'),

            Stat::make('Berita & Artikel', News::count())
                ->description('Informasi & publikasi')
                ->color('warning'),

            Stat::make('Galeri', Gallery::count())
                ->description('Dokumentasi kegiatan')
                ->color('primary'),

            Stat::make('Partners & Testimonials', Partner::count() + Testimonial::count())
                ->description('Mitra industri & testimoni')
                ->color('success'),
        ];
    }
}