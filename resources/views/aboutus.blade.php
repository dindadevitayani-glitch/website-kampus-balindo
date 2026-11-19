@extends('layouts.app')

@section('content')

<!-- 1. Hero Section (Gaya Editorial Modern) -->
<section class="wrapper image-wrapper bg-image bg-overlay text-white"
        data-image-src="{{ asset('img/photos/Picture5.jpg') }}" 
        style="background-image: url('{{ asset('img/photos/Picture5.jpg') }}'); 
               background-size: cover; 
               background-position: center center; 
               min-height: 75vh; 
               display: flex; 
               align-items: center;">
    <div class="container py-14 text-center">
        <span class="badge bg-primary text-white rounded-pill text-uppercase mb-3 px-4 py-2 fs-13 fw-bold" data-aos="fade-down">
            Tentang Kami
        </span>
        <h1 class="display-2 text-white fw-bold mb-3" data-aos="fade-up">
            Mencetak Profesional Perhotelan & Kapal Pesiar Berstandar Global
        </h1>
        <p class="lead fs-20 mx-auto" style="max-width: 750px;" data-aos="fade-up" data-aos-delay="200">
            Hadir dengan kurikulum berbasis industri untuk menjawab kebutuhan tenaga kerja kompeten di perhotelan bintang lima dan kapal pesiar internasional.
        </p>
    </div>
</section>

<!-- 2. Latar Belakang & Identitas Lembaga (Referensi Primakara: Narasi & Filosofi) -->
<section class="wrapper bg-light">
    <div class="container py-14 py-md-16">
        <div class="row gx-lg-10 gy-10 align-items-center mb-14">
            <!-- Gambar -->
            <div class="col-lg-6" data-aos="fade-right">
                <div class="position-relative">
                    <div class="rounded-xl shadow-lg overflow-hidden">
                        <img src="{{ asset('img/photos/Picture2.jpg') }}" 
                             class="img-fluid w-100 object-fit-cover" 
                             style="max-height: 480px;" 
                             alt="Tentang LPKS Balindo Paradiso">
                    </div>
                    <!-- Floating Badge Sertifikasi/Keunggulan -->
                    <div class="card shadow-lg border-0 position-absolute bottom-0 end-0 m-4 d-none d-sm-block" style="max-width: 240px;">
                        <div class="card-body p-4 d-flex align-items-center">
                            <div class="icon text-primary fs-32 me-3">
                                <i class="uil uil-award"></i>
                            </div>
                            <div>
                                <h5 class="mb-0 fw-bold text-dark">Kurikulum Global</h5>
                                <span class="fs-13 text-muted">Standar Industri Internasional</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Narasi Latar Belakang -->
            <div class="col-lg-6" data-aos="fade-left">
                <span class="fs-14 text-uppercase text-primary fw-bold tracking-wider d-block mb-2">
                    Latar Belakang Kami
                </span>
                <h2 class="display-4 fw-bold text-dark mb-4">
                    Tetap Relevan di Tengah Persaingan Industri Global
                </h2>
                <p class="fs-16 text-muted mb-4 leading-relaxed">
                    Lahirnya <strong>LPKS Balindo Paradiso</strong> didasari oleh pesatnya perkembangan industri pariwisata dan pelayaran dunia yang menuntut sumber daya manusia tidak hanya terampil secara teknis, tetapi juga memiliki etos kerja, mentalitas tangguh, dan kemampuan komunikasi bahasa asing yang mumpuni.
                </p>
                <p class="fs-16 text-muted mb-5 leading-relaxed">
                    Kami hadir menjembatani generasi muda Indonesia menuju karier internasional melalui pelatihan praktik intensif, bimbingan instruktur praktisi, serta kemitraan langsung dengan agen penyalur kapal pesiar dan jaringan hotel internasional.
                </p>
                <a href="{{ route('kontak') }}" class="btn btn-primary rounded-pill px-5 py-3 fw-semibold">
                    Konsultasi Program
                </a>
            </div>
        </div>

        <!-- Identitas & Nilai Utama (Referensi Seksi "Identitas") -->
        <div class="row">
            <div class="col-12" data-aos="fade-up">
                <div class="card bg-soft-primary border-0 rounded-xl p-6 p-md-10">
                    <div class="row align-items-center gy-6">
                        <div class="col-lg-4">
                            <span class="badge bg-primary text-white rounded-pill text-uppercase mb-2 px-3 py-1">Identitas Kami</span>
                            <h3 class="display-6 fw-bold text-dark mb-0">Filosofi Balindo Paradiso</h3>
                        </div>
                        <div class="col-lg-8">
                            <p class="fs-16 text-dark mb-0 leading-relaxed">
                                Nama <strong>Balindo Paradiso</strong> merepresentasikan semangat keramahan khas Bali dan Indonesia (<em>Balindo</em>) yang dipadukan dengan standar pelayanan kelas dunia bak surga kenyamanan bagi setiap tamu (<em>Paradiso</em>). Filosofi ini kami tanamkan kepada setiap peserta didik agar menjadi duta pariwisata Indonesia yang membanggakan di kancah internasional.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. Visi & Misi (Referensi Primakara: Misi Bernomor 01, 02, dst.) -->
<section class="wrapper bg-white border-top border-bottom">
    <div class="container py-14 py-md-16">
        <div class="row gx-lg-10 gy-8 align-items-start">
            
            <!-- Kolom Visi (Kiri) -->
            <div class="col-lg-5" data-aos="fade-right">
                <span class="fs-14 text-uppercase text-primary fw-bold d-block mb-2">Arah & Tujuan</span>
                <h2 class="display-4 fw-bold text-dark mb-4">Visi Kami</h2>
                <div class="card bg-primary text-white border-0 rounded-xl shadow-lg p-6 p-md-8">
                    <div class="icon fs-36 mb-4 text-white">
                        <i class="uil uil-compass"></i>
                    </div>
                    <p class="fs-19 fw-medium leading-relaxed mb-0 text-white">
                        “Menjadi lembaga pelatihan kerja terbaik yang menghasilkan tenaga profesional berstandar internasional dan siap bersaing di industri perhotelan serta kapal pesiar global.”
                    </p>
                </div>
            </div>

            <!-- Kolom Misi Bernomor (Kanan) -->
            <div class="col-lg-7" data-aos="fade-left">
                <span class="fs-14 text-uppercase text-primary fw-bold d-block mb-2">Langkah Strategis</span>
                <h2 class="display-4 fw-bold text-dark mb-5">Misi Kami</h2>

                <div class="d-flex flex-column gap-4">
                    <!-- Misi 01 -->
                    <div class="d-flex align-items-start p-4 rounded-xl bg-light border">
                        <span class="display-6 fw-bold text-primary me-4 lh-1">01</span>
                        <div>
                            <h5 class="fw-bold text-dark mb-1">Pelatihan Berstandar Internasional</h5>
                            <p class="text-muted fs-15 mb-0">Menyelenggarakan pendidikan vokasi berbasis praktik nyata sesuai standar operasional hotel bintang lima dan kapal pesiar.</p>
                        </div>
                    </div>

                    <!-- Misi 02 -->
                    <div class="d-flex align-items-start p-4 rounded-xl bg-light border">
                        <span class="display-6 fw-bold text-primary me-4 lh-1">02</span>
                        <div>
                            <h5 class="fw-bold text-dark mb-1">Pengembangan Bahasa Inggris & Komunikasi</h5>
                            <p class="text-muted fs-15 mb-0">Membekali peserta didik dengan kemampuan bahasa Inggris maritim dan hospitality yang aktif serta percaya diri.</p>
                        </div>
                    </div>

                    <!-- Misi 03 -->
                    <div class="d-flex align-items-start p-4 rounded-xl bg-light border">
                        <span class="display-6 fw-bold text-primary me-4 lh-1">03</span>
                        <div>
                            <h5 class="fw-bold text-dark mb-1">Kemitraan & Penempatan Kerja Global</h5>
                            <p class="text-muted fs-15 mb-0">Memperluas jaringan kerja sama industri dan memberikan pendampingan penuh hingga peserta siap menghadapi wawancara kerja internasional.</p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- 4. Jejak Langkah / Milestone (Referensi Primakara: Timeline Perjalanan) -->
<section class="wrapper bg-soft-primary">
    <div class="container py-14 py-md-16">
        <div class="row text-center mb-10">
            <div class="col-lg-8 mx-auto" data-aos="fade-up">
                <span class="badge bg-primary text-white rounded-pill text-uppercase mb-3 px-3 py-2">Jejak Langkah</span>
                <h2 class="display-4 fw-bold text-dark">Perjalanan & Pencapaian Kami</h2>
                <p class="lead fs-16 text-muted">Komitmen berkelanjutan dalam meningkatkan mutu pelatihan dan penyaluran lulusan.</p>
            </div>
        </div>

        <div class="row gy-6">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card border-0 shadow-sm h-100 rounded-xl p-6">
                    <span class="fs-28 fw-bold text-primary mb-2">Pendirian</span>
                    <h5 class="fw-bold text-dark mb-2">Fokus Vokasi Pariwisata</h5>
                    <p class="text-muted fs-15 mb-0">Didirikan untuk menjawab kebutuhan tenaga kerja terampil di sektor perhotelan dan kapal pesiar dengan pendekatan praktik intensif.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card border-0 shadow-sm h-100 rounded-xl p-6">
                    <span class="fs-28 fw-bold text-primary mb-2">Modernisasi</span>
                    <h5 class="fw-bold text-dark mb-2">Pengembangan Lab Praktik</h5>
                    <p class="text-muted fs-15 mb-0">Menghadirkan fasilitas simulasi kabin kapal pesiar, dapur kuliner standar industri, serta laboratorium tata hidang dan bahasa.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="card border-0 shadow-sm h-100 rounded-xl p-6">
                    <span class="fs-28 fw-bold text-primary mb-2">Ekspansi</span>
                    <h5 class="fw-bold text-dark mb-2">Jejaring Alumni Internasional</h5>
                    <p class="text-muted fs-15 mb-0">Ratusan lulusan telah berkarier di berbagai jalur pelayaran internasional (River & Ocean Cruise) serta resor mewah mancanegara.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5. Civitas Instruktur & Mentor (Terhubung Dinamis dengan Filament + Filter Mata Kuliah) -->
<section class="wrapper bg-light">
    <div class="container py-14 py-md-16">
        
        <!-- Header Section -->
        <div class="row text-center mb-8">
            <div class="col-lg-8 mx-auto" data-aos="fade-up">
                <span class="badge bg-soft-primary text-primary text-uppercase mb-3 px-3 py-2 fs-14 fw-bold rounded-pill">
                    Civitas Instruktur
                </span>
                <h2 class="display-4 text-dark fw-bold">
                    Instruktur & Mentor Profesional
                </h2>
                <p class="lead fs-16 text-muted">
                    Dilatih langsung oleh para praktisi berpengalaman di industri perhotelan dan kapal pesiar internasional.
                </p>
            </div>
        </div>

        <!-- Tombol Filter Mata Kuliah -->
        @if($subjects->count() > 0)
        <div class="row mb-8" data-aos="fade-up" data-aos-delay="100">
            <div class="col-12 text-center">
                <div class="d-inline-flex flex-wrap justify-content-center gap-2" id="instructor-filters">
                    <button type="button" class="btn btn-primary rounded-pill px-4 py-2 filter-btn active" data-filter="all">
                        Semua Mata Kuliah
                    </button>
                    @foreach($subjects as $subject)
                        <button type="button" class="btn btn-outline-primary rounded-pill px-4 py-2 filter-btn" data-filter="{{ \Illuminate\Support\Str::slug($subject) }}">
                            {{ $subject }}
                        </button>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Grid Instruktur Dinamis -->
        <div class="row gy-6 gx-lg-8 text-center" id="instructor-grid">
            @forelse($instructors as $index => $instructor)
                <div class="col-md-6 col-lg-4 instructor-item" data-subject="{{ \Illuminate\Support\Str::slug($instructor->subject) }}" data-aos="fade-up" data-aos-delay="{{ ($index + 1) * 100 }}">
                    <div class="card shadow-lg border-0 h-100 rounded-xl overflow-hidden hover-lift">
                        <div class="card-body p-6">
                            <img class="rounded-circle w-20 h-20 mb-4 object-fit-cover shadow-sm mx-auto" 
                                 src="{{ $instructor->photo ? asset('storage/' . $instructor->photo) : asset('img/avatars/t1.jpg') }}" 
                                 alt="{{ $instructor->name }}">
                            
                            <h4 class="mb-2 fw-bold text-dark">{{ $instructor->name }}</h4>
                            
                            <div class="mb-3">
                                <span class="badge bg-soft-primary text-primary rounded-pill px-3 py-1 fs-13 fw-semibold">
                                    {{ $instructor->subject }}
                                </span>
                            </div>

                            <p class="text-muted fs-15 mb-0">
                                {{ $instructor->description }}
                            </p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-muted">Belum ada data instruktur yang ditambahkan.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- 6. Fasilitas Kampus (Referensi Primakara: Prime Facilities) -->
<section class="wrapper bg-soft-primary py-14 py-md-16">
    <div class="container">
        <div class="row align-items-center mb-10 text-center text-lg-start">
            <div class="col-lg-7" data-aos="fade-right">
                <span class="badge bg-primary text-white text-uppercase mb-3 px-3 py-2 fs-13 fw-bold rounded-pill d-inline-block">
                    Fasilitas Kampus
                </span>
                <h2 class="display-4 text-dark fw-bold mb-3 mb-lg-0">
                    Fasilitas Berkelas Dunia untuk Pembelajaran Praktik
                </h2>
            </div>
            <div class="col-lg-5" data-aos="fade-left">
                <p class="lead fs-16 text-muted mb-0">
                    Fasilitas laboratorium modern yang dirancang menyerupai lingkungan kerja asli di hotel bintang lima dan kapal pesiar internasional.
                </p>
            </div>
        </div>

        <div class="row gy-6 gx-md-6 gx-lg-6">
            @forelse ($fasilitas as $item)
                <div class="col-12 col-sm-6 col-lg-3 d-flex" data-aos="fade-up" data-aos-delay="{{ ($loop->index + 1) * 100 }}">
                    <div class="card border-0 shadow-sm rounded-xl w-100 bg-white p-2 hover-lift">
                        <div class="card-img-top position-relative overflow-hidden rounded-lg">
                            <img src="{{ asset('storage/' . $item->gambar) }}" class="img-fluid w-100 object-fit-cover" style="height: 200px;" alt="{{ $item->judul }}">
                        </div>
                        <div class="card-body p-4">
                            <h4 class="mb-2 fw-bold fs-18 text-dark">{{ $item->judul }}</h4>
                            <p class="text-muted fs-14 mb-0">{{ $item->deskripsi }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <p class="text-muted mb-0">Belum ada data fasilitas yang ditambahkan.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- 7. CTA Section -->
<section class="wrapper bg-light">
    <div class="container py-16 text-center" data-aos="zoom-in">
        <h2 class="display-4 fw-bold text-dark mb-3">
            Siap Memulai Karier Internasional Anda?
        </h2>
        <p class="lead fs-18 text-muted mb-5">
            Bergabunglah bersama LPKS Balindo Paradiso dan wujudkan impian bekerja di kapal pesiar maupun hotel bintang lima dunia.
        </p>
        <a href="{{ route('kontak') }}" class="btn btn-primary btn-lg rounded-pill px-6">
            Daftar Sekarang
        </a>
    </div>
</section>

<!-- Script Filter Instruktur -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterButtons = document.querySelectorAll('.filter-btn');
    const instructorItems = document.querySelectorAll('.instructor-item');

    filterButtons.forEach(button => {
        button.addEventListener('click', function () {
            filterButtons.forEach(btn => {
                btn.classList.remove('btn-primary', 'active');
                btn.classList.add('btn-outline-primary');
            });
            this.classList.remove('btn-outline-primary');
            this.classList.add('btn-primary', 'active');

            const filterValue = this.getAttribute('data-filter');

            instructorItems.forEach(item => {
                if (filterValue === 'all' || item.getAttribute('data-subject') === filterValue) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
});
</script>

@endsection