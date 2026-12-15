@extends('layouts.app')

@section('title', ($item->title ?? 'Detail Berita') . ' - Balindo Paradiso')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/news-section.css') }}">
@endpush

@section('content')

{{-- ================= KONTEN ARTIKEL UTAMA (TANPA HERO SECTION) ================= --}}
<section class="wrapper section-blue-mist news-detail-main-section">
    <div class="container py-12 py-md-16">

        {{-- Navigasi Kembali & Header Judul --}}
        <div class="row justify-content-center mb-8" data-aos="fade-up">
            <div class="col-lg-10">

                @if($item->category)
                    <span class="section-pill-blue mb-3 d-inline-block">
                        {{ $item->category }}
                    </span>
                @endif

                <h1 class="display-2 fs-32 fs-md-48 fw-bold mb-3">
                    <span class="text-gradient-blue">{{ $item->title }}</span>
                </h1>

                <p class="text-muted fs-14 fw-medium mb-0">
                    Dipublikasikan pada {{ $item->published_at ? $item->published_at->format('d M Y') : $item->created_at->format('d M Y') }}
                </p>
            </div>
        </div>

        {{-- Kartu Artikel Utama --}}
        <div class="row justify-content-center">
            <div class="col-lg-10" data-aos="fade-up" data-aos-delay="100">

                <article class="card shadow-lg border-0 rounded-4 overflow-hidden bg-white p-2 p-sm-3 frame-blue-glow">
                    @if($item->image)
                        <figure class="mb-0 rounded-3 bg-light news-detail-cover">
                            <img
                                src="{{ asset('storage/' . $item->image) }}"
                                alt="{{ $item->title }}"
                                class="news-detail-img"
                            />
                        </figure>
                    @endif

                    <div class="card-body p-4 p-sm-6 p-md-10">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-4 mb-6 border-bottom">
                            @if($item->category)
                                <span class="badge program-badge-blue rounded-pill fs-12 px-3 py-1 fw-semibold">
                                    {{ $item->category }}
                                </span>
                            @endif

                            <span class="fs-13 text-muted fw-medium">
                                {{ $item->published_at ? $item->published_at->format('d M Y') : $item->created_at->format('d M Y') }}
                            </span>
                        </div>

                        <div class="post-content news-article-body fs-16 text-dark lh-lg">
                            {!! $item->content !!}
                        </div>

                        <div class="mt-8 pt-6 border-top d-flex flex-wrap align-items-center justify-content-between gap-3">
                            <a href="{{ url('/news') }}" class="btn btn-soft-primary rounded-pill px-5 py-2 fw-semibold fs-14">
                                &larr; Kembali ke Daftar Berita
                            </a>
                        </div>
                    </div>
                </article>

            </div>
        </div>

        {{-- ================= BERITA LAINNYA ================= --}}
        @if(!empty($relatedNews) && count($relatedNews))
            <div class="mt-14 mt-md-16 pt-10 border-top">

                {{-- Header Section --}}
                <div class="row justify-content-center text-center mb-10" data-aos="fade-up">
                    <div class="col-md-8">
                        <span class="section-pill-blue mb-3 d-inline-block">
                            Baca Juga
                        </span>
                        <h2 class="display-4 fw-bold text-dark mb-2">
                            Berita <span class="text-gradient-blue">Lainnya</span>
                        </h2>
                        <p class="lead fs-16 text-muted mb-0">
                            Temukan informasi terkini dan artikel menarik lainnya.
                        </p>
                    </div>
                </div>

                {{-- Grid Berita Lainnya --}}
                <div class="row gy-6 gy-lg-8 justify-content-center align-items-stretch">
                    @foreach($relatedNews as $index => $related)
                        <div class="col-md-6 col-lg-4 d-flex" data-aos="fade-up" data-aos-delay="{{ ($index % 3) * 100 }}">
                            <article class="post w-100 h-100 d-flex">
                                <div class="card program-card news-card-modern w-100 h-100 shadow-lg border-0 rounded-4 overflow-hidden bg-white p-2">

                                    {{-- Gambar Berita Responsif --}}
                                    <figure class="news-card-media m-0 rounded-3 bg-light">
                                        <a href="{{ url('/news/' . $related->slug) }}">
                                            @if($related->image)
                                                <img
                                                    src="{{ asset('storage/' . $related->image) }}"
                                                    alt="{{ $related->title }}"
                                                    class="news-thumb-zoom"
                                                />
                                            @else
                                                <img
                                                    src="{{ asset('img/photos/bg2.jpg') }}"
                                                    alt="{{ $related->title }}"
                                                    class="news-thumb-zoom"
                                                />
                                            @endif
                                        </a>
                                    </figure>

                                    {{-- Konten Card --}}
                                    <div class="card-body p-4">

                                        <div class="post-header mb-3">
                                            <span class="badge program-badge-blue rounded-pill fs-12 fw-semibold px-3 py-1 mb-2 d-inline-block">
                                                {{ $related->category ?? 'Umum' }}
                                            </span>

                                            <h3 class="post-title h4 fw-bold mt-1 mb-0">
                                                <a class="text-gradient-blue text-decoration-none"
                                                   href="{{ url('/news/' . $related->slug) }}">
                                                    {{ \Illuminate\Support\Str::limit($related->title, 52, '...') }}
                                                </a>
                                            </h3>
                                        </div>

                                        <div class="post-content mb-4">
                                            <p class="text-muted fs-14 mb-0 lh-base">
                                                {{ \Illuminate\Support\Str::limit(strip_tags($related->excerpt ?: $related->content), 110, '...') }}
                                            </p>
                                        </div>

                                        <div class="post-footer pt-3 border-top d-flex align-items-center justify-content-between gap-2">
                                            <span class="fs-12 fw-medium text-muted text-nowrap flex-shrink-0">
                                                {{ $related->published_at ? $related->published_at->format('d M Y') : $related->created_at->format('d M Y') }}
                                            </span>

                                            <a href="{{ url('/news/' . $related->slug) }}"
                                               class="btn btn-modern-blue btn-sm rounded-pill px-3 py-1 fw-semibold fs-12 text-nowrap flex-shrink-0">
                                                Baca Selengkapnya &rarr;
                                            </a>
                                        </div>

                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                {{-- Lihat Semua Berita --}}
                <div class="text-center mt-10" data-aos="fade-up">
                    <a href="{{ url('/news') }}" class="btn btn-modern-blue rounded-pill px-6 py-3 fw-semibold">
                        Lihat Semua Berita &rarr;
                    </a>
                </div>

            </div>
        @endif

    </div>
</section>

{{-- ================= CTA SECTION PENUTUP ================= --}}
<section class="wrapper section-ocean-gradient text-white">
    <div class="container py-14 py-md-16 text-center position-relative z-2" data-aos="zoom-in">
        <span class="badge hero-glass-badge rounded-pill px-4 py-2 mb-3 fs-12 text-uppercase fw-semibold">
            Karier Global Dimulai Di Sini
        </span>
        <h2 class="display-4 fw-bold text-white mb-3">
            Siap Bergabung Bersama <span class="text-gradient-ocean">LPKS Balindo Paradiso?</span>
        </h2>
        <p class="lead fs-18 text-white opacity-90 mx-auto mb-6 news-detail-cta-desc">
            Dapatkan pelatihan profesional standar kapal pesiar dan hotel bintang 5 bersama instruktur berpengalaman.
        </p>
        <div class="d-flex flex-nowrap justify-content-center gap-3 hero-btn-group">
            <a href="https://balindoparadiso.com" class="btn btn-modern-blue btn-lg rounded-pill px-5 px-md-6 text-nowrap">
                Daftar Sekarang
            </a>
            <a href="{{ route('kontak') }}" class="btn btn-outline-white btn-lg rounded-pill px-5 px-md-6 text-nowrap">
                Hubungi Kami
            </a>
        </div>
    </div>
</section>

@endsection