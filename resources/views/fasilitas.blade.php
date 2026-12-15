@extends('layouts.app')

@section('title', 'Fasilitas Kampus - Balindo Paradiso')

@section('content')
@php
  $itemsFasilitas = collect($fasilitas);
  $previousUrl = url()->previous() !== url()->current() ? url()->previous() : route('home');
@endphp

{{-- ================= HERO HEADER FASILITAS ================= --}}
<section class="wrapper image-wrapper bg-image bg-fixed position-relative text-white fasilitas-hero-section"
         data-image-src="{{ asset('img/photos/ruangkelas.png') }}">
  {{-- Overlay Gradasi Biru Laut Dalam --}}
  <div class="position-absolute top-0 start-0 w-100 h-100 hero-overlay-blue z-1 pe-none"></div>

  <div class="container pt-14 pb-12 pt-md-18 pb-md-14 position-relative z-2">
    <div class="row align-items-center g-6">
      <div class="col-lg-8" data-aos="fade-right">
        <nav aria-label="breadcrumb" class="mb-3">
          <ol class="breadcrumb fs-13 mb-0">
            <li class="breadcrumb-item"><a href="{{ route('about') }}" class="text-white text-decoration-none">About Us</a></li>
            <li class="breadcrumb-item text-white-50 active" aria-current="page">Fasilitas</li>
          </ol>
        </nav>

        <h1 class="display-2 fs-32 fs-md-48 fw-bold text-white mb-3">
          Fasilitas Berstandar Kapal Pesiar dan Hotel Berbintang untuk <span class="text-gradient-ocean">Pelatihan dan Praktik</span>
        </h1>

        <p class="lead fs-17 text-white opacity-90 mb-0 fasilitas-hero-desc">
          Fasilitas modern yang dirancang menyerupai lingkungan kerja asli di hotel bintang lima dan kapal pesiar internasional.
        </p>
      </div>

      <div class="col-lg-4" data-aos="fade-left">
        <div class="card border-0 shadow-lg rounded-4 bg-white text-dark p-5 frame-blue-glow">
          <div class="fs-11 text-uppercase fw-bold text-primary mb-2">
            Ringkasan Fasilitas
          </div>
          <div class="display-6 fw-bold mb-1">
            <span class="text-gradient-blue">{{ $itemsFasilitas->count() }} Fasilitas</span>
          </div>
          <p class="text-muted fs-14 mb-0">
            Mendukung praktik harian hospitality &amp; cruise ship training.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ================= DAFTAR FASILITAS ================= --}}
<section class="wrapper section-blue-mist py-14 py-md-16">
  <div class="container">

    <div class="row align-items-end justify-content-between g-4 mb-10">
      <div class="col-md-8" data-aos="fade-up">
        <span class="section-pill-blue fs-10 fs-md-11 px-3 py-1 mb-2 d-inline-block">
          {{ $itemsFasilitas->count() }} Fasilitas Tersedia
        </span>
        <h2 class="display-5 fw-bold mb-0">
          Fasilitas Pelatihan <span class="text-gradient-blue">Standar Industri</span>
        </h2>
      </div>
      <div class="col-md-4 text-md-end" data-aos="fade-up">
        <span class="section-pill-blue fs-10 px-3 py-1 d-inline-block">
          Hotel Bintang Lima &amp; Kapal Pesiar
        </span>
      </div>
    </div>

    @if ($itemsFasilitas->isNotEmpty())
      <div class="row gy-6 gx-md-6 gx-lg-6">
        @foreach ($itemsFasilitas as $item)
          <div class="col-12 col-md-6 col-lg-4 d-flex" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3 + 1) * 100 }}">
            <div class="card program-card border-0 shadow-lg rounded-4 w-100 bg-white p-2 d-flex flex-column overflow-hidden">
              <div class="card-img-top position-relative overflow-hidden rounded-3 ratio ratio-4x3 bg-light flex-shrink-0">
                @if(!empty($item->gambar))
                  <img
                    src="{{ asset('storage/' . $item->gambar) }}"
                    class="w-100 h-100 object-fit-cover fasilitas-img"
                    alt="{{ $item->judul }}"
                  >
                @else
                  <img
                    src="{{ asset('img/photos/ruangkelas.png') }}"
                    class="w-100 h-100 object-fit-cover fasilitas-img"
                    alt="{{ $item->judul }}"
                  >
                @endif
              </div>

              <div class="card-body d-flex flex-column flex-grow-1 p-4 p-md-5">
                <h3 class="mb-2 fw-bold fs-20 text-dark">{{ $item->judul }}</h3>
                <p class="text-muted fs-14 lh-base mb-0">{{ $item->deskripsi }}</p>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @else
      <div class="row justify-content-center">
        <div class="col-lg-8 text-center py-8" data-aos="fade-up">
          <div class="partner-banner-box rounded-4 p-6 p-md-8 d-inline-block">
            <p class="text-muted fst-italic mb-4">Belum ada data fasilitas yang ditambahkan.</p>
            <a href="{{ $previousUrl }}" class="btn btn-sm btn-modern-blue rounded-pill px-5 py-2 fw-semibold">
              Kembali ke Halaman Sebelumnya
            </a>
          </div>
        </div>
      </div>
    @endif

  </div>
</section>

{{-- ================= CTA SECTION PENUTUP ================= --}}
<section class="wrapper section-ocean-gradient text-white">
  <div class="container py-14 py-md-16 text-center position-relative z-2" data-aos="zoom-in">
   
    <h2 class="display-4 fw-bold text-white mb-3">
      Siap Memulai Perjalanan <span class="text-gradient-ocean">Kariermu?</span>
    </h2>
    <p class="lead fs-18 text-white opacity-90 mx-auto mb-6 fasilitas-cta-desc">
      Bergabunglah bersama Balindo Paradiso dan persiapkan dirimu untuk berkarier di industri hospitality dan kapal pesiar internasional.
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