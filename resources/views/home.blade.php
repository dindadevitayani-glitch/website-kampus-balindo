@extends('layouts.app')

@section('content')

{{-- ================= HERO SECTION ================= --}}
<section class="wrapper bg-dark">
    <div class="swiper-container swiper-hero dots-over" data-margin="0" data-autoplay="true" data-autoplaytime="7000" data-nav="true" data-dots="true" data-items="1">
        <div class="swiper">
            <div class="swiper-wrapper">

                {{-- Slide 1 --}}
                <div class="swiper-slide bg-image position-relative" data-image-src="{{ asset('img/photos/gedungbaru.jpg') }}">
                    {{-- Overlay Gradasi Biru Laut Dalam --}}
                    <div class="position-absolute top-0 start-0 w-100 h-100 hero-overlay-blue z-1 pe-none"></div>

                    <div class="container h-100 position-relative z-2">
                        <div class="row h-100">
                            <div class="col-md-11 offset-md-1 col-lg-10 offset-lg-0 col-xl-8 text-center text-lg-start justify-content-center align-self-center">
                               
                                <p class="lead fs-28 fs-md-34 lh-sm mb-1 text-white-50 animate__animated animate__slideInDown">Selamat Datang di</p>
                                <h1 class="display-1 fs-44 fs-md-64 fw-bold mb-3 text-white animate__animated animate__slideInRight">
                                    LPKS Balindo Paradiso
                                </h1>
                                <p class="lead fs-19 fs-md-23 lh-base mb-6 text-white opacity-90 animate__animated animate__slideInLeft">
                                    Salah satu akademi pelatihan terkemuka di Asia sejak 1998 untuk industri kapal pesiar dan perhotelan bintang lima internasional.
                                </p>

                                {{-- Wrapper Tombol Tetap 1 Baris di Semua Layar --}}
                                <div class="d-flex flex-nowrap align-items-center gap-2 gap-sm-3 justify-content-center justify-content-lg-start hero-btn-group animate__animated animate__slideInUp">
                                    <a href="https://balindoparadiso.com" target="_blank" rel="noopener noreferrer" class="btn       btn-modern-blue btn-lg rounded-pill px-5 px-md-6 text-nowrap">
                                            Daftar Sekarang
                                    </a>
                                    <a href="{{ route('program') }}" class="btn btn-outline-white rounded-pill px-3 px-sm-5 px-md-6 py-2 py-sm-3 fs-14 fs-sm-16 fw-semibold text-nowrap shrink-0">
                                        Jelajahi Program    
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Slide 2 --}}
                <div class="swiper-slide bg-image position-relative" data-image-src="{{ asset('img/photos/kapalpesiar.avif') }}">
                    {{-- Overlay Gradasi Biru Laut Dalam --}}
                    <div class="position-absolute top-0 start-0 w-100 h-100 hero-overlay-blue z-1 pe-none"></div>

                    <div class="container h-100 position-relative z-2">
                        <div class="row h-100">
                            <div class="col-md-11 col-lg-10 col-xl-9 mx-auto text-center justify-content-center align-self-center">

                                <h2 class="display-1 fs-38 fs-md-54 fw-bold mb-4 text-white animate__animated animate__slideInDown">
                                    If You Can Dream It, You Can Do It!
                                </h2>
                                <p class="lead fs-18 fs-md-22 lh-base mb-7 text-white opacity-90 animate__animated animate__slideInRight">
                                    Langkah awal menuju karier global impianmu dimulai di sini melalui pelatihan praktik intensif dan magang langsung di hotel bintang lima Bali.
                                </p>
                                <div class="d-flex flex-nowrap justify-content-center hero-btn-group animate__animated animate__slideInUp">
                                    <a href="{{ url('/kontak') }}" class="btn btn-lg btn-outline-white rounded-pill px-5 px-md-6 text-nowrap">
                                        Mulai Langkah Pertama
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

{{-- ================= WHY CHOOSE US (BENTO GRID TANPA BANJIR IKON) ================= --}}
<section class="wrapper section-blue-mist">
    <div class="container pt-14 pt-md-16 pb-12 pb-md-14">

        {{-- Baris 1: Header Section di Atas --}}
        <div class="row mb-8">
            <div class="col-lg-8">
                <span class="section-pill-blue mb-3 d-inline-block" data-aos="fade-up">Mengapa Memilih Kami?</span>
                <h2 class="display-4 fw-bold mb-0" data-aos="fade-up" data-aos-delay="100">
                    Membangun <span class="text-gradient-blue">Karir Global dengan Standar Terbaik.</span>
                </h2>
            </div>
        </div>

        @php
            $keunggulanList = [
                [
                    'no' => '01',
                    'title' => 'Agen Kapal Pesiar Sendiri',
                    'desc' => 'Didukung agen penyalur resmi kapal pesiar sendiri, PT Bali Paradise Citra Dewata, untuk jalur penempatan karier global yang lebih terarah.'
                ],
                [
                    'no' => '02',
                    'title' => 'Fasilitas Lengkap & MSC Training Center',
                    'desc' => 'Gedung bertingkat berstandar kapal pesiar dan hotel berbintang yang menjadi pusat MSC Training Center, lengkap dengan ruang praktik dan simulasi industri.'
                ],
                [
                    'no' => '03',
                    'title' => 'Instruktur Eks-Kapal Pesiar',
                    'desc' => 'Dibimbing oleh instruktur berpengalaman yang pernah bekerja langsung di kapal pesiar dan industri perhotelan Berbintang.'
                ],
                [
                    'no' => '04',
                    'title' => '2 Sertifikat Resmi Kelulusan',
                    'desc' => 'Lulusan mendapatkan 2 sertifikat, yaitu sertifikat kelulusan pelatihan dan sertifikat uji kompetensi sebagai bekal resmi memasuki dunia kerja.'
                ],
                [
                    'no' => '05',
                    'title' => 'Penyaluran Kerja Nasional & Global',
                    'desc' => 'Terhubung dengan jaringan hotel berbintang di Bali serta agen penyalur resmi kapal pesiar internasional untuk mendukung jalur penempatan kerja lulusan.'
                ],
                [
                    'no' => '06',
                    'title' => 'Kurikulum Berbasis SKKNI & Industri',
                    'desc' => 'Materi pelatihan dirancang selaras dengan standar kompetensi kerja nasional dan kebutuhan operasional industri perhotelan maupun kapal pesiar.'
                ],
            ];
        @endphp

        {{-- Baris 2: Gambar Sejajar Tepat dengan Tinggi Grid Card --}}
        <div class="row gx-lg-8 gx-xl-10 gy-6 align-items-stretch">

            {{-- Kolom Kiri: Foto Kampus --}}
            <div class="col-lg-5 d-flex" data-aos="fade-right">
                <figure class="rounded-4 shadow-lg mb-0 overflow-hidden w-100 position-relative frame-blue-glow why-us-media-card">
                    <img
                        src="{{ asset('img/photos/bar.jpg') }}"
                        alt="Mengapa Memilih LPKS Balindo Paradiso"
                        class="w-100 h-100 object-fit-cover object-top d-block why-us-media-img"
                    >
                    <div class="position-absolute bottom-0 start-0 w-100 p-4 p-md-5 image-caption-gradient">
                        <span class="badge bg-white text-primary rounded-pill px-3 py-1 mb-2 fw-semibold fs-12">Berdiri Sejak 1998 • Izin Resmi</span>
                        <p class="text-white fw-medium fs-14 fs-md-15 mb-0">
                            Gedung bertingkat berstandar kapal pesiar dan hotel berbintang yang menjadi pusat MSC Training Center serta fasilitas praktik industri.
                        </p>
                    </div>
                </figure>
            </div>

            {{-- Kolom Kanan: 6 Poin Keunggulan --}}
            <div class="col-lg-7">
                <div class="row g-4 h-100">
                    @foreach($keunggulanList as $idx => $item)
                        <div class="col-md-6" data-aos="fade-up" data-aos-delay="{{ 150 + ($idx * 70) }}">
                            <div class="bento-feature-card h-100 p-4 rounded-4">
                                <span class="feature-number-badge text-gradient-blue fw-bold fs-22 d-inline-block mb-2">
                                    {{ $item['no'] }}
                                </span>
                                <h3 class="h5 fw-bold mb-1 text-dark">{{ $item['title'] }}</h3>
                                <p class="mb-0 fs-14 text-muted lh-base">{{ $item['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

    </div>
</section>

{{-- ================= SECTION RINGKASAN PROGRAM (HOME - VISUAL SHOWCASE) ================= --}}
<section class="wrapper bg-white pt-12 pt-md-15 pb-14 pb-md-16">
    <div class="container">

        <!-- Heading Section -->
        <div class="row text-center mb-12">
            <div class="col-md-10 col-lg-8 mx-auto" data-aos="fade-up">
                <h2 class="display-4 fw-bold mb-3">
                    Pilihan Program <span class="text-gradient-blue">Pelatihan</span>
                </h2>
                <span class="section-pill-blue fs-11 fs-md-12 px-3 py-1 mb-4 d-inline-block">
                    {{ __('Program Unggulan') }}
                </span>
                <p class="lead fs-15 text-muted mb-0">
                    {{ __('Tersedia Program 1 Tahun dan Program 2 Tahun dengan kurikulum berbasis SKKNI serta standar industri perhotelan dan kapal pesiar.') }}
                </p>
            </div>
        </div>

        @php
            $kategoriList = [
                [
                    'key'         => '1_tahun',
                    'badge'       => 'Reguler & Akselerasi',
                    'title'       => 'Program 1 Tahun',
                    'scheme'      => '6 Bulan Teori & Praktek + 6 Bulan Training di Industri',
                    'fallback_img'=> 'img/photos/kapal1.jpg',
                    'anchor'      => '#program-1-tahun',
                ],
                [
                    'key'         => '2_tahun',
                    'badge'       => 'Karier Butler Profesional',
                    'title'       => 'Program 2 Tahun',
                    'scheme'      => '1 Tahun Teori & Praktek + 1 Tahun Training atau DW di Industri',
                    'fallback_img'=> 'img/photos/bg2.jpg',
                    'anchor'      => '#program-2-tahun',
                ],
            ];
        @endphp

        <!-- Daftar Program dengan Visual Gambar Slider & Tata Letak Zig-Zag -->
        <div class="d-flex flex-column gap-12 mb-12">
            @foreach($kategoriList as $index => $kat)
                @php
                    $items = $programsByCategory->get($kat['key'], collect());
                    $isReversed = $index % 2 === 1;
                    $hasSlider = $items->count() > 1;
                    $sliderId = 'home-program-swiper-' . $kat['key'];
                @endphp

                <div class="row gy-6 gx-lg-10 align-items-center" data-aos="fade-up">
                    <!-- Kolom Gambar Showcase / Slider -->
                    <div class="col-lg-6 {{ $isReversed ? 'order-lg-2' : '' }}">
                        <div class="position-relative program-home-visual rounded-4 overflow-hidden shadow-lg">
                            @if($hasSlider)
                                <div class="swiper home-program-swiper" id="{{ $sliderId }}">
                                    <div class="swiper-wrapper">
                                        @foreach($items as $prog)
                                            <div class="swiper-slide">
                                                <div class="ratio ratio-16x9 bg-light position-relative">
                                                    <img src="{{ $prog->image ? asset('storage/' . $prog->image) : asset($kat['fallback_img']) }}"
                                                         alt="{{ $prog->title }}"
                                                         class="w-100 h-100 object-fit-cover">
                                                    <div class="program-slide-caption position-absolute bottom-0 start-0 w-100 p-4 text-white">
                                                        <span class="fs-13 fw-semibold d-block">{{ $prog->title }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <!-- Navigasi & Pagination Slider -->
                                    <div class="swiper-pagination home-program-pagination"></div>
                                    <button type="button" class="swiper-button-prev home-program-prev" aria-label="Sebelumnya"></button>
                                    <button type="button" class="swiper-button-next home-program-next" aria-label="Berikutnya"></button>
                                </div>
                            @else
                                @php
                                    $singleItem = $items->first();
                                    $coverImage = ($singleItem && !empty($singleItem->image))
                                        ? asset('storage/' . $singleItem->image)
                                        : asset($kat['fallback_img']);
                                @endphp
                                <div class="ratio ratio-16x9 bg-light">
                                    <img src="{{ $coverImage }}"
                                         alt="{{ $kat['title'] }}"
                                         class="w-100 h-100 object-fit-cover">
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Kolom Konten & Daftar Jurusan -->
                    <div class="col-lg-6 {{ $isReversed ? 'order-lg-1' : '' }}">
                        <div class="{{ $isReversed ? 'pe-lg-4' : 'ps-lg-4' }}">
                            <span class="d-block fs-12 fw-bold text-uppercase text-primary tracking-wide mb-2">
                                {{ $kat['scheme'] }}
                            </span>
                            <h3 class="display-5 fw-bold text-gradient-blue mb-4">
                                {{ $kat['title'] }}
                            </h3>

                            <!-- Daftar Jurusan dengan Garis Pemisah Elegan -->
                            <div class="border-top mb-6">
                                @forelse($items as $jIndex => $prog)
                                    <div class="d-flex align-items-center justify-content-between py-3 border-bottom {{ $hasSlider ? 'program-slide-trigger' : '' }}"
                                         @if($hasSlider) data-target-swiper="{{ $sliderId }}" data-slide-index="{{ $jIndex }}" @endif>
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="fw-bold fs-14 text-gradient-blue">
                                                {{ str_pad($jIndex + 1, 2, '0', STR_PAD_LEFT) }}
                                            </span>
                                            <span class="fw-semibold text-dark fs-15">
                                                {{ $prog->title }}
                                            </span>
                                        </div>
                                        <span class="text-primary fs-14">&#8594;</span>
                                    </div>
                                @empty
                                    <p class="fs-14 text-muted py-3 mb-0 fst-italic">
                                        Belum ada program aktif di kategori ini.
                                    </p>
                                @endforelse
                            </div>

                            <!-- Tombol Aksi -->
                            <div class="d-flex flex-wrap align-items-center gap-3">
                                <a href="{{ route('program') . $kat['anchor'] }}" class="btn btn-modern-blue rounded-pill px-6 py-3 fw-semibold fs-14">
                                    {{ __('Lihat Detail & Biaya') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Tombol CTA Utama -->
        <div class="text-center pt-4 border-top" data-aos="fade-up">
            <a href="{{ route('program') }}" class="btn btn-modern-blue rounded-pill px-7 py-3 fw-semibold">
                {{ __('Lihat Semua Program Pelatihan') }}
            </a>
        </div>

    </div>
</section>



{{-- ================= SECTION BALINDO CAREER (OCEAN GRADIENT FIXED) ================= --}}
<section class="wrapper section-ocean-gradient career-fixed-bg text-white position-relative overflow-hidden">
    <div class="container py-14 py-md-16 position-relative z-2">
        <div class="row align-items-center gy-8 gx-lg-10">

            {{-- Kolom Kiri: Logo, Judul & CTA Instagram --}}
            <div class="col-lg-6" data-aos="fade-right">
                {{-- Identitas Logo + Glass Badge --}}
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="bg-white rounded-3 shadow-lg p-2 d-flex align-items-center justify-content-center shrink-0 career-logo-box">
                        <img
                            src="{{ asset('img/photos/balindocareer.jpg') }}"
                            alt="Logo Balindo Career"
                            class="img-fluid object-fit-contain w-100 h-100"
                        >
                    </div>
                    <div>
                        <span class="badge hero-glass-badge rounded-pill px-4 py-2 mb-1 fs-12 text-uppercase fw-semibold d-inline-block">
                            Balindo Career
                        </span>
                        <p class="fs-13 text-white-50 fw-medium mb-0">Official Career &amp; Recruitment Portal</p>
                    </div>
                </div>

                <h2 class="display-4 fw-bold text-white mb-4">
                    Informasi Lowongan Kerja &amp; <span class="text-gradient-ocean">Penempatan Lulusan</span>
                </h2>
                <p class="fs-16 text-white opacity-90 lh-lg mb-6">
                    Dapatkan pembaruan terkini seputar rekrutmen kapal pesiar, peluang kerja hotel bintang lima, jadwal <em>walk-in interview</em>, serta informasi penyaluran kerja alumni LPKS Balindo Paradiso secara langsung melalui akun Instagram resmi <strong>Balindo Career</strong>.
                </p>

                <div class="d-flex flex-wrap align-items-center gap-4">
                    <a href="https://www.instagram.com/balindocareer?dmpr=bDY3YXVkcWtjYzUy"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn btn-outline-white rounded-pill px-4 px-sm-5 py-3 fw-semibold d-inline-flex align-items-center gap-2 mw-100 text-start">
                        <i class="uil uil-instagram fs-20 shrink-0"></i>
                        <span class="text-break">Kunjungi Instagram Balindo Career</span>
                    </a>
                    <span class="fs-14 text-white-50 fw-medium d-inline-flex align-items-center">
                        <i class="uil uil-check-circle text-gradient-ocean fs-20 me-2"></i> Update Rekrutmen Resmi
                    </span>
                </div>
            </div>

            {{-- Kolom Kanan: Glass Cards Senada dengan Testimoni Alumni --}}
            <div class="col-lg-6">
                <div class="row g-5">
                    <div class="col-12" data-aos="fade-up" data-aos-delay="100">
                        <div class="testimonial-glass-card p-5 rounded-4 d-flex align-items-start gap-4">
                            <span class="text-gradient-ocean fw-bold fs-24 lh-1 pt-1">01</span>
                            <div>
                                <h3 class="h5 fw-bold mb-1 text-white">Rekrutmen Kapal Pesiar</h3>
                                <p class="mb-0 fs-14 text-white opacity-80 lh-base">
                                    Jadwal seleksi dan wawancara langsung bersama agen penyalur resmi kapal pesiar internasional.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6" data-aos="fade-up" data-aos-delay="180">
                        <div class="testimonial-glass-card h-100 p-5 rounded-4">
                            <span class="text-gradient-ocean fw-bold fs-24 d-inline-block mb-2">02</span>
                            <h3 class="h5 fw-bold mb-1 text-white">Hotel Bintang Lima</h3>
                            <p class="mb-0 fs-14 text-white opacity-80 lh-base">
                                Info lowongan OJT dan penempatan kerja di jaringan hotel berbintang.
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6" data-aos="fade-up" data-aos-delay="250">
                        <div class="testimonial-glass-card h-100 p-5 rounded-4">
                            <span class="text-gradient-ocean fw-bold fs-24 d-inline-block mb-2">03</span>
                            <h3 class="h5 fw-bold mb-1 text-white">Info &amp; Tips Seleksi</h3>
                            <p class="mb-0 fs-14 text-white opacity-80 lh-base">
                                Pengumuman kebutuhan posisi terbaru dan panduan persiapan interview.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
{{-- ================= OFFICIAL PARTNERS ================= --}}
<section class="wrapper section-blue-mist">
    <div class="container-fluid px-3 px-md-6 px-lg-8 py-12 py-md-14">
        <div class="partner-banner-box rounded-4 p-5 p-md-8 p-xl-10 w-100">
            <div class="row align-items-center gy-6 gx-lg-8">

                <div class="col-lg-4" data-aos="fade-right">
                    <span class="section-pill-blue fs-10 fs-md-11 px-3 py-1 mb-3 d-inline-block">
                        Mitra Resmi
                    </span>
                    <h2 class="display-5 fw-bold mb-3">
                        Agensi &amp; <span class="text-gradient-blue">Jaringan Global.</span>
                    </h2>
                    <p class="fs-15 text-muted mb-0">
                        Berkolaborasi dengan pusat pelatihan pemerintah maupun swasta, hotel bintang lima di Bali untuk program magang 24 minggu, serta agen penyalur kapal pesiar internasional.
                    </p>
                </div>

                <div class="col-lg-8" data-aos="fade-left">
                    <div class="swiper-container swiper-auto" data-margin="30" data-autoplay="true" data-autoplaytime="2000" data-items-xl="5" data-items-md="3" data-items-xs="2">
                        <div class="swiper">
                            <div class="swiper-wrapper align-items-center">

                                @if($partners->isEmpty())
                                    <div class="text-center w-100 py-4">
                                        <p class="text-muted fs-15 fst-italic mb-0">Belum ada mitra resmi yang ditambahkan.</p>
                                    </div>
                                @else
                                    @foreach($partners as $partner)
                                        <div class="swiper-slide swiper-slide-partner">
                                            <figure class="m-0 text-center">
                                                <img
                                                    src="{{ asset('storage/' . urldecode($partner->logo)) }}"
                                                    alt="{{ $partner->name }}"
                                                    class="partner-logo img-fluid"
                                                >
                                            </figure>
                                        </div>
                                    @endforeach
                                @endif

                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

{{-- ================= SECTION BERITA & ARTIKEL ================= --}}
<section class="wrapper bg-white">
    <div class="container py-14 py-md-16">

        {{-- Header Section --}}
        <div class="row align-items-end mb-10">
            <div class="col-md-8" data-aos="fade-up">
                <span class="section-pill-blue fs-10 fs-md-11 px-3 py-1 mb-3 d-inline-block">
                    Berita &amp; Artikel
                </span>
                <h2 class="display-4 fw-bold mb-0">
                    Informasi Terkini &amp; <span class="text-gradient-blue">Tips Karir Kapal Pesiar</span>
                </h2>
            </div>

            <div class="col-md-4 text-md-end mt-4 mt-md-0" data-aos="fade-up" data-aos-delay="100">
                <a href="{{ url('/news') }}" class="btn btn-soft-primary rounded-pill px-5 fw-semibold">
                    Lihat Semua Berita
                </a>
            </div>
        </div>

        {{-- News Cards --}}
        <div class="row g-6 g-lg-8 align-items-stretch">
            @forelse($latestNews as $idx => $item)

                <div class="col-md-6 col-lg-4 d-flex" data-aos="fade-up" data-aos-delay="{{ $idx * 100 }}">
                    <article class="post w-100 h-100 d-flex">
                        <div class="card news-card-modern w-100 h-100 shadow-lg border-0 overflow-hidden">

                            {{-- Gambar Berita Responsif --}}
                            <figure class="news-card-media m-0">
                                <a href="{{ url('/news/' . $item->slug) }}">
                                    @if($item->image)
                                        <img
                                            src="{{ asset('storage/' . $item->image) }}"
                                            alt="{{ $item->title }}"
                                            class="news-thumb-zoom"
                                        />
                                    @else
                                        <img
                                            src="https://placehold.co/600x400?text=Berita"
                                            alt="Default Image"
                                            class="news-thumb-zoom"
                                        />
                                    @endif
                                </a>
                            </figure>

                            {{-- Konten Card --}}
                            <div class="card-body p-5 p-md-6">

                                <div class="post-header mb-3">
                                    <span class="section-pill-blue fs-10 px-2 py-1 mb-2 d-inline-block">
                                        {{ $item->category ?? 'Umum' }}
                                    </span>

                                    <h3 class="post-title h4 fw-bold mt-1 mb-0">
                                        <a class="link-dark text-decoration-none" href="{{ url('/news/' . $item->slug) }}">
                                            {{ \Illuminate\Support\Str::limit($item->title, 48, '...') }}
                                        </a>
                                    </h3>
                                </div>

                                {{-- Ringkasan Berita --}}
                                <div class="post-content mb-4">
                                    <p class="text-muted fs-15 mb-0">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($item->excerpt ?: $item->content), 105, '...') }}
                                    </p>
                                </div>

                                {{-- Footer Card --}}
                                <div class="post-footer pt-3 border-top d-flex align-items-center justify-content-between flex-wrap gap-2">
                                    <span class="post-meta fs-13 text-muted">
                                        {{ $item->published_at ? $item->published_at->format('d M Y') : $item->created_at->format('d M Y') }}
                                    </span>

                                    <a href="{{ url('/news/' . $item->slug) }}" class="text-gradient-blue fw-bold fs-14 text-decoration-none">
                                        Baca Selengkapnya &rarr;
                                    </a>
                                </div>

                            </div>
                        </div>
                    </article>
                </div>

            @empty

                <div class="col-12 text-center py-8">
                    <p class="text-muted fst-italic mb-0">
                        Belum ada berita atau artikel yang ditambahkan.
                    </p>
                </div>

            @endforelse
        </div>

    </div>
</section>

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/news-section.css') }}">
@endpush

{{-- ================= KISAH ALUMNI (GRADASI BIRU MODERN) ================= --}}
<section class="wrapper section-ocean-gradient text-white">
    <div class="container py-14 py-md-16 position-relative z-2">
        <div class="row text-center">
            <div class="col-md-10 col-lg-8 col-xl-7 mx-auto" data-aos="fade-up">
                <span class="badge hero-glass-badge rounded-pill px-4 py-2 mb-3 fs-12 text-uppercase fw-semibold">
                    Testimoni Alumni
                </span>
                <h2 class="display-4 fw-bold text-white mb-10">
                    Kisah Sukses Alumni dari <span class="text-gradient-ocean">Kapal Pesiar &amp; Hotel Berbintang</span>
                </h2>
            </div>
        </div>

        <div class="mt-1" data-aos="fade-up">
            @if($testimonials->isEmpty())
                <div class="text-center w-100 py-5">
                    <p class="text-white-50 fs-15 fst-italic mb-0">Belum ada testimoni alumni yang ditambahkan.</p>
                </div>
            @else
                <div class="swiper-container dots-closer mb-6 testimonial-swiper"
                     data-margin="24"
                     data-dots="true"
                     data-items-xxl="3"
                     data-items-xl="3"
                     data-items-lg="3"
                     data-items-md="2"
                     data-items-xs="1">
                    <div class="swiper">
                        <div class="swiper-wrapper align-items-stretch">
                            @foreach($testimonials as $testimonial)
                                <div class="swiper-slide h-auto d-flex">
                                    <div class="item-inner w-100 d-flex">
                                        <div class="testimonial-glass-card w-100 h-100 p-6 rounded-4 d-flex flex-column justify-content-between">
                                            <div>
                                                <span class="ratings five mb-3 d-block"></span>
                                                <p class="fs-15 text-white opacity-90 lh-lg mb-5 testimonial-quote">
                                                    "{{ trim($testimonial->content, "\" \t\n\r\0\x0B") }}"
                                                </p>
                                            </div>

                                            <div class="d-flex align-items-center text-start pt-4 mt-auto border-top border-white border-opacity-10">
                                                <figure class="avatar w-11 h-11 me-3 mb-0 shrink-0">
                                                    @if($testimonial->avatar)
                                                        <img src="{{ asset('storage/' . $testimonial->avatar) }}" class="rounded-circle object-fit-cover w-100 h-100" alt="{{ $testimonial->name }}">
                                                    @else
                                                        <img src="https://placehold.co/100x100?text=Alumni" class="rounded-circle w-100 h-100" alt="Default Alumni">
                                                    @endif
                                                </figure>
                                                <div class="min-w-0">
                                                    <h3 class="mb-0 fs-16 fw-bold text-white text-truncate">{{ $testimonial->name }}</h3>
                                                    <p class="mb-0 fs-13 text-gradient-ocean fw-medium text-truncate">{{ $testimonial->role }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <!--/.swiper-wrapper -->
                    </div>
                    <!-- /.swiper -->
                </div>
                <!-- /.swiper-container -->
            @endif
        </div>
    </div>
</section>

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/testimonial-swiper.css') }}">
@endpush

<script>
document.addEventListener('DOMContentLoaded', function () {
    const swiperInstances = {};

    document.querySelectorAll('.home-program-swiper').forEach(function (el) {
        const instance = new Swiper(el, {
            loop: true,
            speed: 650,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
            pagination: {
                el: el.querySelector('.home-program-pagination'),
                clickable: true,
            },
            navigation: {
                nextEl: el.querySelector('.home-program-next'),
                prevEl: el.querySelector('.home-program-prev'),
            },
        });

        swiperInstances[el.id] = instance;
    });

    // Klik nama jurusan di daftar untuk langsung menampilkan foto jurusan tersebut
    document.querySelectorAll('.program-slide-trigger').forEach(function (row) {
        row.addEventListener('click', function () {
            const targetId = this.getAttribute('data-target-swiper');
            const slideIdx = parseInt(this.getAttribute('data-slide-index'), 10);
            if (swiperInstances[targetId]) {
                swiperInstances[targetId].slideToLoop(slideIdx);
            }
        });
    });
});
</script>


<div class="clearfix"></div>

@endsection