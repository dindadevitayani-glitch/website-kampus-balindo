@extends('layouts.app')

@section('title', 'Instruktur & Mentor Profesional - Balindo Paradiso')

@section('content')
@php
    $allInstructors = collect($instructors)->map(function ($item) {
        $item->display_subject = trim((string) ($item->subject ?? '')) !== ''
            ? trim((string) $item->subject)
            : 'Lainnya';

        return $item;
    });

    $groupSubjects = $allInstructors->pluck('display_subject')->unique()->values();
    $activeSubject = $selectedSubject ?: 'all';
    $mobileLimit = 3;
@endphp

{{-- ================= KONTEN UTAMA INSTRUKTUR ================= --}}
<section class="wrapper section-blue-mist instructor-main-section pt-0">
    <div class="container pt-4 pb-10 pt-md-6 pb-md-14">

        <!-- Header Halaman Instruktur -->
        <div class="row text-center mb-4 mb-md-6">
            <div class="col-lg-8 mx-auto" data-aos="fade-up" data-aos-once="false">
                
                <h1 class="display-2 fs-32 fs-md-48 fw-bold mb-2">
                    Instruktur &amp; <span class="text-gradient-blue">Profesional dan Berpengalaman</span>
                </h1>
                <p class="lead fs-15 fs-md-16 text-muted mb-0">
                    Seluruh instruktur merupakan praktisi berpengalaman di industri perhotelan dan kapal pesiar internasional serta <strong class="text-dark">bersertifikat metodologi</strong> pelatihan.
                </p>
            </div>
        </div>

        <!-- Filter Cepat Antar Kelompok Mata Kuliah -->
        @if($groupSubjects->count() > 0)
            <div class="row mb-6 mb-md-8" data-aos="fade-up" data-aos-delay="100" data-aos-once="false">
                <div class="col-12">
                    <div class="d-flex flex-wrap justify-content-center gap-2 pb-2 instructor-filter-bar" id="instructor-filters">
                        <button type="button"
                                class="btn btn-sm rounded-pill px-3 px-md-4 py-2 fs-12 fs-md-13 fw-semibold text-nowrap filter-btn {{ $activeSubject === 'all' ? 'btn-modern-blue active' : 'btn-soft-primary text-primary' }}"
                                data-filter="all">
                            <span class="d-inline d-sm-none">Semua</span>
                            <span class="d-none d-sm-inline">Semua Mata Kuliah</span>
                        </button>
                        @foreach($groupSubjects as $subject)
                            @php $slug = \Illuminate\Support\Str::slug($subject); @endphp
                            <button type="button"
                                    class="btn btn-sm rounded-pill px-3 px-md-4 py-2 fs-12 fs-md-13 fw-semibold text-nowrap filter-btn {{ $activeSubject === $slug ? 'btn-modern-blue active' : 'btn-soft-primary text-primary' }}"
                                    data-filter="{{ $slug }}">
                                {{ $subject }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Daftar Instruktur Dikelompokkan Berdasarkan Mata Kuliah -->
            <div id="instructor-groups">
                @foreach($groupSubjects as $subject)
                    @php
                        $slug = \Illuminate\Support\Str::slug($subject);
                        $groupInstructors = $allInstructors->filter(fn($item) => $item->display_subject === $subject)->values();
                        $hasExtraMobile = $groupInstructors->count() > $mobileLimit;
                    @endphp

                    <div class="instructor-group mb-10 mb-md-12 {{ ($activeSubject !== 'all' && $activeSubject !== $slug) ? 'd-none' : '' }}"
                         data-subject="{{ $slug }}"
                         data-aos="fade-up"
                         data-aos-once="false">

                        <!-- Header Kelompok Mata Kuliah -->
                        <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-2 border-bottom pb-3 mb-6">
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                <h2 class="h3 fs-22 fs-md-26 fw-bold mb-0">
                                    <span class="text-gradient-blue">{{ $subject }}</span>
                                </h2>
                                <span class="section-pill-blue fs-10 px-2 py-1 d-inline-block">
                                    {{ $groupInstructors->count() }} Instruktur
                                </span>
                            </div>
                            <span class="text-muted fs-12 fs-md-13 fw-medium">Bersertifikat Metodologi</span>
                        </div>

                        <!-- Grid Kolom Kartu Instruktur (2 Kolom HP, 3 Tablet, 4 Desktop) -->
                        <div class="row gy-4 gy-md-6 gx-3 gx-sm-4 gx-md-6 gx-lg-8">
                            @forelse($groupInstructors as $instructor)
                                @php $isMobileExtra = $loop->index >= $mobileLimit; @endphp
                                <div class="col-6 col-md-4 col-lg-3 d-flex instructor-card-col {{ $isMobileExtra ? 'mobile-extra-item d-none d-md-flex' : '' }}">
                                    <div class="card program-card border-0 shadow-lg h-100 w-100 rounded-4 bg-white overflow-hidden p-2">
                                        <div class="ratio ratio-1x1 rounded-3 overflow-hidden bg-light flex-shrink-0">
                                            <img class="w-100 h-100 object-fit-cover instructor-photo"
                                                 src="{{ $instructor->photo ? asset('storage/' . $instructor->photo) : asset('img/avatars/t1.jpg') }}"
                                                 alt="{{ $instructor->name }}">
                                        </div>
                                        <div class="card-body p-3 p-md-4 d-flex flex-column">
                                            <h3 class="h5 fs-14 fs-sm-16 fs-md-18 fw-bold text-dark mb-1 text-break">{{ $instructor->name }}</h3>
                                            @if(!empty($instructor->description))
                                                <p class="text-muted fs-12 fs-md-14 mb-0 text-break lh-base">
                                                    {{ $instructor->description }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12">
                                    <p class="text-muted fs-14 mb-0">Belum ada instruktur untuk mata kuliah {{ $subject }}.</p>
                                </div>
                            @endforelse
                        </div>

                        <!-- Tombol Tampilkan Semua / Ringkas Khusus Perangkat HP (< 768px) -->
                        @if($hasExtraMobile)
                            <div class="d-md-none text-center mt-5">
                                <button type="button"
                                        class="btn btn-sm btn-soft-primary rounded-pill px-4 py-2 fs-12 fw-semibold toggle-mobile-group"
                                        data-expanded="false">
                                    Lihat Semua ({{ $groupInstructors->count() }})
                                </button>
                            </div>
                        @endif

                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8" data-aos="fade-up">
                <div class="partner-banner-box rounded-4 p-6 p-md-8 d-inline-block">
                    <p class="text-muted mb-0">Belum ada data instruktur yang ditambahkan.</p>
                </div>
            </div>
        @endif

        <!-- Kembali ke About Us -->
        <div class="row mt-8" data-aos="fade-up" data-aos-once="false">
            <div class="col-12 text-center">
                <a href="{{ route('about') }}" class="btn btn-soft-primary rounded-pill px-5 py-2 fw-semibold fs-13 fs-md-14 d-inline-flex align-items-center gap-2">
                    <span aria-hidden="true">&larr;</span>
                    <span>Kembali ke Tentang Kami</span>
                </a>
            </div>
        </div>

    </div>
</section>

{{-- ================= CTA SECTION PENUTUP ================= --}}
<section class="wrapper section-ocean-gradient text-white">
    <div class="container py-14 py-md-16 text-center position-relative z-2" data-aos="zoom-in">
        <span class="badge hero-glass-badge rounded-pill px-3 py-1 mb-3 fs-10 fs-md-11 text-uppercase fw-semibold">
            Bimbingan Praktisi Industri
        </span>
        <h2 class="display-4 fs-28 fs-md-40 fw-bold text-white mb-3">
            Belajar Langsung dari <span class="text-gradient-ocean">Praktisi Kapal Pesiar &amp; Hotel</span>
        </h2>
        <p class="lead fs-16 fs-md-18 text-white opacity-90 mx-auto mb-6 instructor-cta-desc">
            Bergabunglah bersama LPKS Balindo Paradiso dan persiapkan karier globalmu bersama instruktur berpengalaman.
        </p>
        <div class="d-flex flex-nowrap justify-content-center align-items-center gap-2 gap-sm-3 hero-btn-group">
            <a href="https://balindoparadiso.com" class="btn btn-modern-blue btn-lg rounded-pill px-5 px-md-6 text-nowrap">
                Daftar Sekarang
            </a>
            <a href="{{ route('kontak') }}" class="btn btn-outline-white rounded-pill px-3 px-sm-5 px-md-6 py-2 py-sm-3 fs-14 fs-sm-16 fw-semibold text-nowrap flex-shrink-0">
                Hubungi Kami
            </a>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterButtons = document.querySelectorAll('#instructor-filters .filter-btn');
    const groups = document.querySelectorAll('#instructor-groups .instructor-group');
    const toggleButtons = document.querySelectorAll('.toggle-mobile-group');

    if (filterButtons.length && groups.length) {
        filterButtons.forEach(btn => {
            btn.addEventListener('click', function () {
                const targetFilter = this.getAttribute('data-filter');

                filterButtons.forEach(item => {
                    const isSelected = item === this;
                    item.classList.toggle('active', isSelected);
                    item.classList.toggle('btn-modern-blue', isSelected);
                    item.classList.toggle('btn-soft-primary', !isSelected);
                    item.classList.toggle('text-primary', !isSelected);
                });

                groups.forEach(group => {
                    const groupSubject = group.getAttribute('data-subject');
                    const shouldShow = targetFilter === 'all' || groupSubject === targetFilter;
                    group.classList.toggle('d-none', !shouldShow);
                });

                if (window.AOS) {
                    window.AOS.refresh();
                }
            });
        });
    }

    toggleButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            const groupEl = this.closest('.instructor-group');
            if (!groupEl) return;

            const extraItems = groupEl.querySelectorAll('.mobile-extra-item');
            const isExpanded = this.getAttribute('data-expanded') === 'true';
            const totalCount = groupEl.querySelectorAll('.instructor-card-col').length;

            extraItems.forEach(item => {
                item.classList.toggle('d-none', isExpanded);
            });

            this.setAttribute('data-expanded', (!isExpanded).toString());
            this.textContent = !isExpanded ? 'Tampilkan Lebih Sedikit' : `Lihat Semua (${totalCount})`;

            if (window.AOS) {
                window.AOS.refresh();
            }
        });
    });
});
</script>

@endsection