@extends('layouts.app')

@section('content')

{{-- ================= 1. HERO SECTION (MODERN BLUE PARALLAX) ================= --}}
<section class="wrapper image-wrapper bg-image bg-fixed position-relative text-white about-hero-section"
         data-image-src="{{ asset('img/photos/Picture5.jpg') }}">
    {{-- Overlay Gradasi Biru Laut Dalam --}}
    <div class="position-absolute top-0 start-0 w-100 h-100 hero-overlay-blue z-1 pe-none"></div>

    <div class="container-fluid px-3 px-md-5 py-14 py-md-18 text-center position-relative z-2">
        <span class="badge hero-glass-badge rounded-pill px-3 py-1 mb-3 fs-11 text-uppercase fw-semibold" data-aos="fade-down">
            Tentang Kami
        </span>

        {{-- Ukuran disamakan dengan Hero Home (display-1) dan dijaga 1 baris tanpa terpotong --}}
        <h1 class="display-1 fw-bold text-white mb-4 mx-auto fs-44 fs-md-64" data-aos="fade-up">
            Akademi Perhotelan &amp; Kapal Pesiar Sejak 1998
        </h1>

        {{-- Ukuran disamakan dengan Lead Hero Home (fs-19 fs-md-23) --}}
        <p class="lead lh-base text-white opacity-90 mx-auto mb-0 fs-19 fs-md-23" data-aos="fade-up" data-aos-delay="150">
            Pelatihan berbasis Real-Life Training untuk karier di hotel bintang lima dan kapal pesiar dunia.
        </p>
    </div>
</section>

{{-- ================= 2. LATAR BELAKANG & IDENTITAS LEMBAGA ================= --}}
<section class="wrapper section-blue-mist">
    <div class="container py-14 py-md-16">
        <div class="row gx-lg-10 gy-10 align-items-center mb-14">

            {{-- Kolom Kiri: Gambar dengan Frame Biru Modern --}}
            <div class="col-lg-6" data-aos="fade-right">
                <div class="position-relative">
                    <div class="rounded-4 shadow-lg overflow-hidden frame-blue-glow">
                        <img src="{{ asset('img/photos/pakkawan.png') }}"
                             class="img-fluid w-100 object-fit-cover about-intro-img"
                             alt="Bapak Kawan Setiawan - Pendiri LPKS Balindo Paradiso">
                    </div>

                    {{-- Floating Badge Elegan Tanpa Ikon Berlebih --}}
                    <div class="bento-feature-card rounded-4 position-absolute bottom-0 end-0 m-3 px-4 py-3 d-none d-sm-block mw-100 w-auto text-start">
                        <span class="badge text-gradient-blue px-0 mb-1 fs-10 fw-bold text-uppercase d-block text-nowrap">
                            Pendiri • Sejak 1998
                        </span>
                        <h3 class="fs-18 mb-1 fw-bold text-gradient-blue text-nowrap">Bapak Kawan Setiawan</h3>
                        <span class="fs-12 text-muted d-block text-nowrap">Izin No. 321/18/4023/DB/DPMPTSP/2019</span>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Narasi Latar Belakang --}}
            <div class="col-lg-6" data-aos="fade-left">
                <span class="section-pill-blue fs-10 fs-md-11 px-3 py-1 mb-3 d-inline-block">
                    Sejarah &amp; Latar Belakang
                </span>
                <h2 class="display-4 fw-bold text-dark mb-4">
                    Berpengalaman Mencetak Profesional Global <span class="text-gradient-blue">Sejak 1998</span>
                </h2>
                <p class="fs-16 text-muted mb-4 lh-lg">
                    Didirikan pada tahun 1998 di Bali oleh <strong class="text-dark">Bapak Kawan Setiawan</strong>, <strong class="text-dark">LPKS Balindo Paradiso</strong> merupakan salah satu akademi pelatihan terkemuka di Asia untuk industri kapal pesiar dan perhotelan internasional. Berawal dari satu ruang kelas, kini kami berkembang menjadi fasilitas pelatihan bertingkat yang dilengkapi ruang kelas modern, laboratorium bahasa, simulasi bar, restoran, ruang konferensi, serta fasilitas praktik <em>housekeeping</em> yang lengkap.
                </p>
                <p class="fs-16 text-muted mb-6 lh-lg">
                    Dengan izin operasional resmi pemerintah (<strong class="text-dark">No. 321/18/4023/DB/DPMPTSP/2019</strong>) serta kepatuhan penuh terhadap standar <em>Maritime Labor Convention</em> (MLC) 2006 dan ILO, kami melatih sekitar 1.000 siswa per periode mulai usia 17 tahun dengan prinsip kesetaraan gender—dibimbing langsung oleh instruktur dan staf berpengalaman eks-praktisi kapal pesiar serta hotel bintang lima.
                </p>
                <a href="{{ route('kontak') }}" class="btn btn-modern-blue rounded-pill px-6 py-3 fw-semibold">
                    Konsultasi Program
                </a>
            </div>
        </div>

        {{-- Identitas & Filosofi (Banner Gradasi Biru Modern) --}}
        <div class="row">
            <div class="col-12" data-aos="fade-up">
                <div class="partner-banner-box rounded-4 p-6 p-md-10 position-relative overflow-hidden">
                    <div class="row align-items-center gy-5">
                        <div class="col-lg-4">
                            <span class="section-pill-blue fs-10 fs-md-11 px-3 py-1 mb-3 d-inline-block">
                                Identitas &amp; Nilai Luhur
                            </span>
                            <h3 class="display-6 fw-bold mb-0">
                                Keunggulan <span class="text-gradient-blue">The Balinese Factor</span>
                            </h3>
                        </div>
                        <div class="col-lg-8">
                            <p class="fs-16 text-dark mb-3 lh-lg">
                                Tenaga kerja Indonesia, khususnya Bali, dikenal luas sebagai salah satu SDM paling diminati dan sukses di industri hospitalitas global berkat etos kerja profesional, keramahan alami (<em>Smile Factor</em>), tata krama, penghargaan terhadap kesetaraan, serta kemampuan cepat menguasai bahasa dasar para tamu.
                            </p>
                            <p class="fs-15 text-muted mb-0 lh-lg">
                                Selain kurikulum berstandar SKKNI dan tolok ukur industri internasional, setiap peserta didik juga dibekali nilai <strong>Tri Hita Karana</strong> dalam menjaga kelestarian lingkungan serta nilai-nilai <strong>Pancasila</strong> sebagai fondasi karakter lulusan.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= 3. VISI & MISI ================= --}}
<section class="wrapper bg-white border-top border-bottom">
    <div class="container py-14 py-md-16">
        <div class="row gx-lg-10 gy-8 align-items-stretch">

            {{-- Kolom Visi (Kiri - Kartu Gradasi Biru Laut Dalam) --}}
            <div class="col-lg-5 d-flex flex-column" data-aos="fade-right">
                <span class="section-pill-blue fs-10 fs-md-11 px-3 py-1 mb-3 d-inline-block align-self-start">
                    Arah &amp; Tujuan
                </span>
                <h2 class="display-4 fw-bold text-dark mb-4">
                    Visi <span class="text-gradient-blue">Kami</span>
                </h2>
                <div class="section-ocean-gradient text-white border-0 rounded-4 shadow-lg p-6 p-md-8 flex-grow-1 d-flex flex-column justify-content-center">
                    <span class="badge hero-glass-badge rounded-pill px-3 py-1 mb-4 fs-10 text-uppercase fw-semibold align-self-start">
                        Komitmen Utama
                    </span>
                    <p class="fs-19 fs-md-20 fw-medium lh-lg mb-0 text-white">
                        “Menemukan, melatih, dan meningkatkan keterampilan kandidat untuk memenuhi standar spesifik dan ketat di industri kapal pesiar serta perhotelan internasional.”
                    </p>
                </div>
            </div>

            {{-- Kolom Misi Bernomor (Kanan - Bento Cards) --}}
            <div class="col-lg-7" data-aos="fade-left">
                <span class="section-pill-blue fs-10 fs-md-11 px-3 py-1 mb-3 d-inline-block">
                    Langkah Strategis
                </span>
                <h2 class="display-4 fw-bold text-dark mb-5">
                    Misi &amp; <span class="text-gradient-blue">Tujuan Kami</span>
                </h2>

                @php
                    $misiList = [
                        [
                            'no'    => '01',
                            'title' => 'Fasilitas & Pengajar Berstandar Internasional',
                            'desc'  => 'Menyediakan pusat pelatihan yang ramah pengguna dengan fasilitas praktik lengkap serta tenaga pengajar berstandar internasional untuk mencetak personel kapal pesiar dan hotel yang unggul.',
                        ],
                        [
                            'no'    => '02',
                            'title' => 'Kurikulum & Skema Real-Life Training',
                            'desc'  => 'Merancang silabus pelatihan berbasis SKKNI dan standar global melalui skema 24 minggu orientasi kampus dan 24 minggu praktik kerja langsung di hotel bintang lima Bali sebelum evaluasi kelulusan.',
                        ],
                        [
                            'no'    => '03',
                            'title' => 'Penempatan Kerja Global & Dampak Sosial',
                            'desc'  => 'Bekerja sama dengan lembaga pemerintah dan agen penyalur nasional maupun internasional untuk menyalurkan lulusan, sekaligus membuka peluang kerja bagi generasi muda kurang mampu dan menekan pengangguran di Bali serta Indonesia.',
                        ],
                    ];
                @endphp

                <div class="d-flex flex-column gap-4">
                    @foreach($misiList as $misi)
                        <div class="bento-feature-card d-flex align-items-start p-4 p-md-5 rounded-4">
                            <span class="display-6 fw-bold text-gradient-blue me-4 lh-1 flex-shrink-0">{{ $misi['no'] }}</span>
                            <div>
                                <h3 class="h5 fw-bold text-dark mb-1">{{ $misi['title'] }}</h3>
                                <p class="text-muted fs-15 mb-0 lh-base">{{ $misi['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</section>

{{-- ================= 4. SAMBUTAN DIREKTUR ================= --}}
<section class="wrapper section-blue-mist position-relative overflow-hidden">
    <div class="container py-14 py-md-16 position-relative">
        <div class="row align-items-stretch gy-8 gy-lg-0 gx-lg-10">

            {{-- Foto Direktur Menyesuaikan Ukuran Card & Responsif --}}
            <div class="col-12 col-sm-10 col-md-8 col-lg-5 mx-auto d-flex" data-aos="fade-right">
                <div class="card border-0 shadow-lg rounded-4 bg-white p-3 w-100 h-100 d-flex flex-column position-relative frame-blue-glow">
                    <div class="position-relative flex-grow-1 w-100 rounded-3 overflow-hidden bg-light director-photo-box">
                        <img
                            src="{{ asset('img/photos/direktur.png') }}"
                            alt="Kadek Hendra Juli Hartawan - Direktur LPKS Balindo Paradiso"
                            class="w-100 h-100 object-fit-cover director-photo-img"
                        >
                    </div>

                    <div class="card border-0 shadow rounded-3 p-4 mx-2 mx-sm-3 mt-n5 position-relative z-1 bg-white">
                        <h3 class="fw-bold text-gradient-blue fs-17 fs-sm-18 mb-1">Kadek Hendra Juli Hartawan</h3>
                        <p class="text-primary fw-semibold fs-13 fs-sm-14 mb-0">Direktur LPKS Balindo Paradiso</p>
                    </div>
                </div>
            </div>

            {{-- Konten Pesan Direktur --}}
            <div class="col-12 col-lg-7 d-flex flex-column justify-content-center" data-aos="fade-left" data-aos-delay="100">
                <span class="section-pill-blue fs-10 fs-md-11 px-3 py-1 mb-3 d-inline-block align-self-start">
                    Sambutan Pimpinan
                </span>
                <h2 class="display-4 fw-bold text-dark mb-4">
                    Pesan dari <span class="text-gradient-blue">Direktur</span>
                </h2>

                <blockquote class="director-quote-box rounded-4 p-4 p-sm-5 mb-4">
                    <p class="fs-16 fs-md-18 fw-medium text-dark fst-italic mb-0 lh-base">
                        “If you can dream it, you can do it! Keberhasilan di industri perhotelan dan kapal pesiar global tidak hanya ditentukan oleh keahlian teknis, tetapi juga karakter, integritas, dan ketulusan dalam melayani.”
                    </p>
                </blockquote>

                <p class="text-muted fs-15 mb-3 lh-lg">
                    Selamat datang di <strong class="text-dark">LPKS Balindo Paradiso</strong>. Sejak berdiri pada tahun 1998, kami mendedikasikan diri untuk membuka akses karier internasional bagi putra-putri terbaik bangsa di jaringan hotel bintang lima dan kapal pesiar terkemuka dunia.
                </p>
                <p class="text-muted border-bottom pb-4 fs-15 mb-0 lh-lg">
                    Melalui kombinasi pembelajaran berbasis praktik langsung, penguatan bahasa Inggris perhotelan, serta penanaman nilai karakter dan keramahan khas Bali, kami memastikan setiap lulusan siap bersaing secara profesional di kancah global.
                </p>
            </div>

        </div>
    </div>
</section>

{{-- ================= 5. CIVITAS INSTRUKTUR & MENTOR ================= --}}
<section class="wrapper bg-white">
    <div class="container py-14 py-md-16">

        {{-- Header Section --}}
        <div class="row text-center mb-6">
            <div class="col-lg-8 mx-auto" data-aos="fade-up">
                <span class="section-pill-blue fs-10 fs-md-11 px-3 py-1 mb-3 d-inline-block">
                    Tim Instruktur
                </span>
                <h2 class="display-4 text-dark fw-bold mb-3">
                    Instruktur  <span class="text-gradient-blue">Profesional &amp; Berpengalaman</span>
                </h2>
                <p class="lead fs-16 text-muted mb-3">
                    Instruktur kami merupakan mantan praktisi berpengalaman di industri kapal pesiar serta hotel internasional dan <strong class="text-dark">bersertifikat metodologi</strong> pelatihan.
                </p>
            </div>
        </div>

        {{-- Filter Mata Kuliah: Semua Kategori Muncul & Responsif --}}
        @if($subjects->count() > 0)
        <div class="row mb-8" data-aos="fade-up" data-aos-delay="100">
            <div class="col-12">
                <div class="filter-scroll-container position-relative">
                    <div class="filter-scroll-wrapper">
                        <div class="d-flex flex-nowrap justify-content-start justify-content-md-center align-items-center gap-2 filter-nav py-1 pe-6 pe-md-0" id="instructor-filters">
                            <button type="button" class="btn filter-btn text-nowrap flex-shrink-0 active" data-filter="all">
                                <span class="d-inline d-sm-none">Semua</span>
                                <span class="d-none d-sm-inline">Semua Mata Kuliah</span>
                            </button>
                            @foreach($subjects as $subject)
                                <button type="button" class="btn filter-btn text-nowrap flex-shrink-0" data-filter="{{ \Illuminate\Support\Str::slug($subject) }}">
                                    {{ $subject }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        {{-- Ringkasan Grid Foto Instruktur (Default "Semua" Maksimal 6; Kategori Tertentu Tampilkan Semua yang Cocok) --}}
        <div class="row gy-6 gx-md-6 gx-lg-8 justify-content-center" id="instructor-grid">
            @forelse($instructors as $index => $instructor)
                <div class="col-6 col-sm-4 col-md-3 col-lg-2 instructor-item {{ $index >= 6 ? 'd-none' : '' }}"
                     data-subject="{{ \Illuminate\Support\Str::slug($instructor->subject) }}"
                     data-aos="fade-up"
                     data-aos-delay="{{ ($index % 6 + 1) * 70 }}">
                    <div class="instructor-card-modern text-center h-100 p-3 rounded-4">
                        <div class="ratio ratio-1x1 rounded-3 overflow-hidden shadow-sm mb-3 bg-light">
                            <img
                                class="object-fit-cover w-100 h-100 instructor-photo-zoom"
                                src="{{ $instructor->photo ? asset('storage/' . $instructor->photo) : asset('img/avatars/t1.jpg') }}"
                                alt="{{ $instructor->name }}"
                            >
                        </div>
                        <h3 class="fw-bold text-dark fs-15 mb-1">{{ $instructor->name }}</h3>
                        <span class="d-block text-primary fw-medium fs-12">{{ $instructor->subject }}</span>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p class="text-muted mb-0">Belum ada data instruktur yang ditambahkan.</p>
                </div>
            @endforelse
        </div>

        {{-- Link ke Halaman Instruktur --}}
        <div class="row mt-9" data-aos="fade-up">
            <div class="col-12 text-center">
                <a href="{{ url('/instruktur') }}" class="btn btn-soft-primary rounded-pill px-6 fw-semibold">
                    Selengkapnya Tentang Instruktur &rarr;
                </a>
            </div>
        </div>

    </div>
</section>

{{-- ================= 6. FASILITAS KAMPUS ================= --}}
<section class="wrapper section-blue-mist py-14 py-md-16">
    <div class="container">
        <div class="row align-items-end mb-10 text-center text-lg-start">
            <div class="col-lg-7" data-aos="fade-right">
                <span class="section-pill-blue fs-10 fs-md-11 px-3 py-1 mb-3 d-inline-block">
                    Fasilitas Kampus
                </span>
                <h2 class="display-4 text-dark fw-bold mb-3 mb-lg-0">
                    Fasilitas Pelatihan <span class="text-gradient-blue">Berstandar Kapal Pesiar &amp; Hotel Berbintang</span>
                </h2>
            </div>
            <div class="col-lg-5 text-lg-end" data-aos="fade-left">
                <p class="lead fs-16 text-muted mb-4">
                    Dilengkapi ruang kelas modern, laboratorium bahasa, bar, restoran, ruang konferensi, serta fasilitas praktik <em>housekeeping</em> yang menyerupai lingkungan kerja nyata.
                </p>
                <a href="{{ url('/fasilitas') }}" class="btn btn-soft-primary rounded-pill px-5 fw-semibold">
                    Lihat Semua Fasilitas &rarr;
                </a>
            </div>
        </div>

        @php
            $previewFasilitas = collect($fasilitas)->take(3);
        @endphp

        <div class="row gy-6 gx-md-6 gx-lg-8 justify-content-center">
            @forelse ($previewFasilitas as $item)
                <div class="col-12 col-md-6 col-lg-4 d-flex" data-aos="fade-up" data-aos-delay="{{ ($loop->index + 1) * 100 }}">
                    <a href="{{ url('/fasilitas') }}" class="card program-card border-0 shadow-lg rounded-4 w-100 bg-white p-2 text-decoration-none d-flex flex-column">
                        <div class="card-img-top position-relative overflow-hidden rounded-3 ratio ratio-4x3 flex-shrink-0">
                            <img
                                src="{{ asset('storage/' . $item->gambar) }}"
                                class="w-100 h-100 object-fit-cover news-thumb-zoom"
                                alt="{{ $item->judul }}"
                            >
                        </div>
                        <div class="card-body p-4 d-flex flex-column flex-grow-1">
                            <h3 class="mb-2 fw-bold fs-18 text-gradient-blue">{{ $item->judul }}</h3>
                            <p class="text-muted fs-14 mb-0 lh-base">{{ $item->deskripsi }}</p>
                        </div>
                    </a>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted mb-0">Belum ada data fasilitas yang ditambahkan.</p>
                </div>
            @endforelse
        </div>

        @if(count($previewFasilitas))
            <div class="text-center mt-10" data-aos="fade-up">
                <a href="{{ url('/fasilitas') }}" class="btn btn-modern-blue rounded-pill px-6 py-3 fw-semibold">
                    Selengkapnya Tentang Fasilitas &rarr;
                </a>
            </div>
        @endif
    </div>
</section>

{{-- ================= 7. CTA SECTION (GRADASI BIRU LAUT MODERN) ================= --}}
<section class="wrapper section-ocean-gradient text-white">
    <div class="container py-14 py-md-16 text-center position-relative z-2" data-aos="zoom-in">
        <span class="badge hero-glass-badge rounded-pill px-3 py-1 mb-3 fs-11 text-uppercase fw-semibold">
            If You Can Dream It, You Can Do It!
        </span>
        <h2 class="display-4 fw-bold text-white mb-3">
            Siap Memulai <span class="text-gradient-ocean">Karier Internasional Anda?</span>
        </h2>
        <p class="lead fs-18 text-white opacity-90 mx-auto mb-6 about-cta-desc">
            Bergabunglah bersama LPKS Balindo Paradiso dengan program 1 tahun maupun 2 tahun dan wujudkan impian bekerja di kapal pesiar serta hotel bintang lima dunia.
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

{{-- Script Filter Instruktur (Maksimal 6 Ditampilkan) --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const instructorItems = document.querySelectorAll('.instructor-item');
    const maxAllVisible = 6;

    function applyInstructorFilter(filterValue) {
        let shownCount = 0;

        instructorItems.forEach(item => {
            const itemSubject = item.getAttribute('data-subject');

            if (filterValue === 'all') {
                if (shownCount < maxAllVisible) {
                    item.classList.remove('d-none');
                    shownCount++;
                } else {
                    item.classList.add('d-none');
                }
            } else {
                if (itemSubject === filterValue) {
                    item.classList.remove('d-none');
                } else {
                    item.classList.add('d-none');
                }
            }
        });

        if (typeof AOS !== 'undefined') {
            AOS.refresh();
        }
    }

    // Awal buka halaman: tampilkan maksimal 6 instruktur untuk "Semua"
    applyInstructorFilter('all');

    filterButtons.forEach(button => {
        button.addEventListener('click', function () {
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');

            const filterValue = this.getAttribute('data-filter');
            applyInstructorFilter(filterValue);
        });
    });
});
</script>

@endsection