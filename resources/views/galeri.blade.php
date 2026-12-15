@extends('layouts.app')

@section('title', 'Galeri Kegiatan - Balindo Paradiso')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/gallery-filter.css') }}">
@endpush

@section('content')
<section class="wrapper section-blue-mist py-12 py-md-16">
    <div class="container">
        <div class="row text-center mb-6 mb-md-8">
            <div class="col-lg-8 mx-auto" data-aos="fade-up">
                <span class="section-pill-blue fs-10 fs-md-11 px-3 py-1 mb-3 d-inline-block">
                    Galeri Kegiatan
                </span>
                <h1 class="display-3 fs-28 fs-md-44 fw-bold mb-3">
                    Dokumentasi &amp; Suasana <span class="text-gradient-blue">Pelatihan</span>
                </h1>
                <p class="lead fs-15 fs-md-16 text-muted mb-0">
                    Intip aktivitas praktek perhotelan, simulasi kapal pesiar, serta fasilitas modern di <strong class="text-dark">LPKS Balindo Paradiso</strong>.
                </p>
            </div>
        </div>

        <div class="row mb-8 mb-md-10" data-aos="fade-up" data-aos-delay="100">
            <div class="col-12">
                <div class="filter-scroll-container position-relative">
                    <div class="filter-scroll-wrapper">
                        <div class="d-flex flex-nowrap justify-content-start justify-content-md-center align-items-center gap-2 filter-nav py-1 pe-6 pe-md-0" id="gallery-filters">
                            <button type="button"
                                    class="btn btn-sm rounded-pill px-3 px-md-4 py-2 fs-12 fs-md-13 fw-semibold text-nowrap flex-shrink-0 gallery-filter-btn btn-modern-blue active"
                                    data-filter="all">
                                Semua Foto
                            </button>
                            @foreach($categories as $key => $label)
                                <button type="button"
                                        class="btn btn-sm rounded-pill px-3 px-md-4 py-2 fs-12 fs-md-13 fw-semibold text-nowrap flex-shrink-0 gallery-filter-btn btn-soft-primary text-primary"
                                        data-filter="{{ $key }}">
                                    {{ $label }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row gy-4 gy-md-6 gx-3 gx-sm-4 gx-md-5" id="gallery-grid">
            @forelse($galleries as $item)
                @php
                    $rawMedia = $item->images ?? $item->image ?? [];
                    if (is_string($rawMedia)) {
                        $decoded = json_decode($rawMedia, true);
                        $mediaList = json_last_error() === JSON_ERROR_NONE && is_array($decoded)
                            ? $decoded
                            : array_filter(array_map('trim', explode(',', $rawMedia)));
                    } elseif (is_array($rawMedia)) {
                        $mediaList = $rawMedia;
                    } elseif ($rawMedia instanceof \Illuminate\Support\Collection) {
                        $mediaList = $rawMedia->all();
                    } else {
                        $mediaList = $rawMedia ? [$rawMedia] : [];
                    }
                    $mediaList = array_values(array_filter($mediaList));
                @endphp

                <div class="col-6 col-md-6 col-lg-3 gallery-item"
                     data-category="{{ $item->category }}"
                     data-aos="fade-up">
                    @if(count($mediaList) > 0)
                        @foreach($mediaList as $imgPath)
                            @php
                                $imgSrc = \Illuminate\Support\Str::startsWith($imgPath, ['http://', 'https://'])
                                    ? $imgPath
                                    : asset('storage/' . ltrim($imgPath, '/'));
                            @endphp
                            <img src="{{ $imgSrc }}"
                                 alt="Galeri {{ $loop->iteration }}"
                                 class="img-fluid rounded-3 w-100">
                        @endforeach
                    @else
                        <img src="{{ asset('img/photos/ruangkelas.png') }}"
                             alt="Galeri"
                             class="img-fluid rounded-3 w-100">
                    @endif
                </div>
            @empty
                <div class="col-12 text-center py-8">
                    <div class="partner-banner-box rounded-4 p-6 d-inline-block">
                        <p class="text-muted mb-0">Belum ada dokumentasi foto galeri yang ditampilkan.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterButtons = document.querySelectorAll('#gallery-filters .gallery-filter-btn');
    const items = document.querySelectorAll('#gallery-grid .gallery-item');
    if (!filterButtons.length || !items.length) return;

    filterButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            const filter = this.getAttribute('data-filter');

            filterButtons.forEach(item => {
                const isActive = item === this;
                item.classList.toggle('active', isActive);
                item.classList.toggle('btn-modern-blue', isActive);
                item.classList.toggle('btn-soft-primary', !isActive);
                item.classList.toggle('text-primary', !isActive);
            });

            items.forEach(card => {
                const category = card.getAttribute('data-category');
                const show = filter === 'all' || category === filter;
                card.classList.toggle('d-none', !show);
            });

            if (window.AOS) {
                window.AOS.refresh();
            }
        });
    });
});
</script>
@endsection