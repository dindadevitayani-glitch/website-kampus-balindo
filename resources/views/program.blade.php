@extends('layouts.app')

@section('content')

{{-- ================= HERO SECTION PROGRAM ================= --}}
<section class="wrapper image-wrapper bg-image bg-fixed position-relative text-white program-hero-section"
         data-image-src="{{ asset('img/photos/kapal1.jpg') }}">
    {{-- Overlay Gradasi Biru Laut Dalam --}}
    <div class="position-absolute top-0 start-0 w-100 h-100 hero-overlay-blue z-1 pe-none"></div>

    <div class="container position-relative py-14 py-md-18 text-center z-2">
        <div class="row">
            <div class="col-md-11 col-lg-10 mx-auto">
                {{-- <span class="badge hero-glass-badge rounded-pill px-4 py-2 mb-3 text-uppercase fs-12 fw-semibold animate__animated animate__fadeInDown">
                    Izin Resmi No. 321/18/4023/DB/DPMPTSP/2019
                </span> --}}
                <h1 class="fs-32 fs-md-48 fw-bold text-white mb-3 text-lg-nowrap animate__animated animate__slideInDown">
                    Wujudkan Karier Impianmu di Kapal Pesiar &amp; Hotel Bintang 5
                </h1>
                <p class="lead fs-16 fs-md-20 text-white opacity-90 mb-5 mx-auto program-hero-desc animate__animated animate__slideInUp">
                    {{ __('Program Pelatihan Real-Life Training Berstandar SKKNI & Industri Kapal Pesiar Internasional.') }}
                </p>

                {{-- Navigasi Cepat Kategori Program --}}
                <div class="d-flex flex-wrap justify-content-center gap-2 gap-sm-3 animate__animated animate__fadeInUp">
                    <a href="#program-1-tahun" class="btn btn-outline-white rounded-pill btn-sm px-4 py-2 fw-semibold">
                        {{ __('Program 1 Tahun') }}
                    </a>
                    <a href="#program-2-tahun" class="btn btn-outline-white rounded-pill btn-sm px-4 py-2 fw-semibold">
                        {{ __('Program 2 Tahun') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= SECTION 1: PROGRAM 1 TAHUN ================= --}}
<section id="program-1-tahun" class="wrapper section-blue-mist py-14 py-md-16">
    <div class="container">
        <div class="row text-center mb-11">
            <div class="col-md-10 col-lg-8 mx-auto" data-aos="fade-up">
                <h2 class="display-4 fw-bold text-dark mb-3">
                    Program <span class="text-gradient-blue">1 Tahun</span>
                </h2>
                <span class="section-pill-blue fs-11 fs-md-12 px-3 py-1 mb-4 d-inline-block">
                    {{ __('6 Bulan Teori & Praktek + 6 Bulan Training di Industri') }}
                </span>
                <p class="lead fs-15 text-muted mb-0">
                    {{ __('Mencakup jurusan Dining Room & Cabin Steward, Bar Service, Culinary Class, dan SPA Reguler dengan pola 6 bulan teori dan praktek di kampus serta 6 bulan training di industri. Tersedia juga jurusan SPA Executive dan Executive (setara D1) khusus bagi kandidat berpengalaman di bidang hospitality dengan masa pelatihan intensif 3 bulan tanpa training.') }}
                </p>
            </div>
        </div>

        <div class="row gy-6 gy-lg-8 justify-content-center">
            @forelse($program1Tahun as $index => $item)
                <div class="col-md-6 col-lg-4 d-flex" data-aos="fade-up" data-aos-delay="{{ $index * 100 }}">
                    <div class="card program-card shadow-lg border-0 w-100 h-100 overflow-hidden rounded-4 d-flex flex-column">
                        <div class="program-img-wrapper ratio ratio-16x9 bg-light flex-shrink-0">
                            <img src="{{ $item->image ? asset('storage/' . $item->image) : asset('img/photos/bg2.jpg') }}"
                                 alt="{{ $item->title }}"
                                 class="w-100 h-100 object-fit-cover">
                        </div>

                        <div class="card-body p-6 d-flex flex-column flex-grow-1">
                            <div>
                                <h3 class="card-title h4 fw-bold mb-2 text-gradient-blue">{{ $item->title }}</h3>
                                <p class="text-muted fs-15 mb-5 lh-base">{{ $item->description }}</p>
                            </div>

                            <div class="mt-auto pt-3 border-top">
                                <div class="program-fee-subtle">
                                    <span class="d-block text-uppercase fw-semibold">Biaya Pendidikan</span>
                                    <span>Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-6">
                    <p class="text-muted fst-italic mb-0">Belum ada data Program 1 Tahun.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ================= SECTION 2: PROGRAM 2 TAHUN ================= --}}
<section id="program-2-tahun" class="wrapper bg-white py-14 py-md-16 border-top border-bottom">
    <div class="container">
        <div class="row text-center mb-11">
            <div class="col-md-10 col-lg-8 mx-auto" data-aos="fade-up">
                <h2 class="display-4 fw-bold text-dark mb-3">
                    Program <span class="text-gradient-blue">2 Tahun</span>
                </h2>
                <span class="section-pill-blue fs-11 fs-md-12 px-3 py-1 mb-4 d-inline-block">
                    {{ __('1 Tahun Teori & Praktek + 1 Tahun Training atau DW di Industri') }}
                </span>
                <p class="lead fs-15 text-muted mb-0">
                    {{ __('Program keahlian tingkat lanjut dengan pola 1 tahun pembelajaran teori dan praktek di kampus serta 1 tahun training atau Daily Worker (DW) di industri, dirancang khusus bagi kandidat yang menargetkan karier profesional sebagai Butler di kapal pesiar dan perhotelan mewah.') }}
                </p>
            </div>
        </div>

        <div class="row justify-content-center gy-6">
            @forelse($program2Tahun as $item)
                <div class="col-lg-10" data-aos="fade-up">
                    <div class="card program-card shadow-lg border-0 overflow-hidden rounded-4">
                        <div class="row g-0 align-items-stretch">
                            <div class="col-md-5 program-img-wrapper program-horizontal-media">
                                <img src="{{ $item->image ? asset('storage/' . $item->image) : asset('img/photos/bg2.jpg') }}"
                                     alt="{{ $item->title }}"
                                     class="w-100 h-100 object-fit-cover d-block">
                            </div>
                            <div class="col-md-7">
                                <div class="card-body p-6 p-md-8 d-flex flex-column h-100">
                                    <div>
                                        <h3 class="card-title h3 fw-bold mb-3 text-gradient-blue">{{ $item->title }}</h3>
                                        <p class="text-muted fs-15 mb-5 lh-lg">{{ $item->description }}</p>
                                    </div>

                                    <div class="mt-auto pt-3 border-top">
                                        <div class="program-fee-subtle">
                                            <span class="d-block text-uppercase fw-semibold">Biaya Pendidikan</span>
                                            <span>Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-6">
                    <p class="text-muted fst-italic mb-0">Belum ada data Program 2 Tahun.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ================= SECTION 3: RINCIAN BIAYA PENDIDIKAN ================= --}}
<section id="rincian-biaya" class="wrapper section-blue-mist py-14 py-md-16">
    <div class="container">
        <div class="row gy-8 align-items-center justify-content-between">
            {{-- Kolom Kiri: Judul & Biaya Pendaftaran --}}
            <div class="col-lg-5" data-aos="fade-right">
                <h2 class="display-4 fw-bold text-dark mb-3">
                    {{ __('Biaya Pendidikan') }} <span class="text-gradient-blue">{{ __('Sudah Termasuk') }}</span>
                </h2>
                <span class="section-pill-blue fs-11 fs-md-12 px-3 py-1 mb-4 d-inline-block">
                    {{ __('Fasilitas & Ketentuan Administrasi') }}
                </span>
                <p class="text-muted fs-15 mb-6 lh-base">
                    {{ __('Seluruh perlengkapan praktik dan evaluasi akademik utama sudah tercakup dalam biaya pendidikan setiap program.') }}
                </p>

                <div class="pt-4 border-top d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div>
                        <span class="d-block text-uppercase fs-12 fw-semibold text-muted mb-1">
                            {{ __('Administrasi Awal') }}
                        </span>
                        <span class="fs-22 fw-bold text-gradient-blue">
                            {{ __('Biaya Pendaftaran Rp. 200.000') }}
                        </span>
                    </div>
                    <a href="https://balindoparadiso.com" target="_blank" rel="noopener noreferrer" class="btn btn-modern-blue btn-sm rounded-pill px-5 py-2 fw-semibold">
                        {{ __('Daftar Sekarang') }}
                    </a>
                </div>
            </div>

            {{-- Kolom Kanan: Daftar 4 Fasilitas Tanpa Card --}}
            <div class="col-lg-6" data-aos="fade-left">
                <div class="border-top">
                    <div class="d-flex align-items-center gap-4 py-4 border-bottom">
                        <span class="fw-bold fs-20 text-gradient-blue flex-shrink-0" style="min-width: 2rem;">01</span>
                        <span class="fw-semibold text-dark fs-16">{{ __('Seragam Kuliah, Sepatu & Ikat Pinggang') }}</span>
                    </div>
                    <div class="d-flex align-items-center gap-4 py-4 border-bottom">
                        <span class="fw-bold fs-20 text-gradient-blue flex-shrink-0" style="min-width: 2rem;">02</span>
                        <span class="fw-semibold text-dark fs-16">{{ __('Online Book') }}</span>
                    </div>
                    <div class="d-flex align-items-center gap-4 py-4 border-bottom">
                        <span class="fw-bold fs-20 text-gradient-blue flex-shrink-0" style="min-width: 2rem;">03</span>
                        <span class="fw-semibold text-dark fs-16">{{ __('Biaya Middle Test dan Final Test') }}</span>
                    </div>
                    <div class="d-flex align-items-center gap-4 py-4 border-bottom">
                        <span class="fw-bold fs-20 text-gradient-blue flex-shrink-0" style="min-width: 2rem;">04</span>
                        <span class="fw-semibold text-dark fs-16">{{ __('Uji Kompetensi dan Sertifikasi') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= CTA SECTION PENUTUP ================= --}}
<section class="wrapper section-ocean-gradient text-white">
    <div class="container py-5 py-md-6 text-center position-relative z-2" data-aos="zoom-in">
        <span class="badge hero-glass-badge rounded-pill d-inline-block mw-100 text-wrap px-3 py-2 mb-3 text-uppercase fw-semibold">
            Terbuka Mulai Usia 17 Tahun • Kesetaraan Gender
        </span>
        <h2 class="fw-bold text-white mb-3 cta-title">
            Masih Bingung Memilih <span class="text-gradient-ocean">Program yang Tepat?</span>
        </h2>
        <p class="text-white opacity-90 mx-auto mb-4 mb-md-5 program-hero-desc">
            Tim akademik dan eks-praktisi kapal pesiar kami siap membimbingmu memilih jurusan yang paling sesuai untuk berkarier di hotel bintang 5 maupun kapal pesiar dunia.
        </p>
        <div class="d-flex flex-nowrap justify-content-center align-items-center gap-2 gap-sm-3 hero-btn-group">
            <a href="https://balindoparadiso.com" target="_blank" rel="noopener noreferrer" class="btn       btn-modern-blue btn-lg rounded-pill px-5 px-md-6 text-nowrap">
                    Daftar Sekarang
            </a>
            <a href="{{ route('kontak') }}" class="btn btn-outline-white rounded-pill px-3 px-sm-5 px-md-6 py-2 py-sm-3 fs-14 fs-sm-16 fw-semibold text-nowrap flex-shrink-0">
                Hubungi Kami
            </a>
        </div>
    </div>
</section>

@endsection