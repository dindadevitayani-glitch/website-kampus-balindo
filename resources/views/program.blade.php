@extends('layouts.app')

@section('content')

<!-- ================= HERO SECTION PROGRAM ================= -->
<section class="wrapper bg-dark text-white text-center py-14 py-md-16 bg-overlay bg-overlay-400 bg-image" data-image-src="{{ asset('img/photos/kapal1.jpg') }}">
  <div class="container">
    <div class="row">
      <div class="col-md-10 col-lg-8 mx-auto">
        <h1 class="display-1 text-white mb-3 animate__animated animate__slideInDown">{{ __('Penerimaan Mahasiswa Baru') }}</h1>
        <p class="lead fs-20 text-white-50 mb-0 animate__animated animate__slideInUp">
          {{ __('Program Pendidikan & Pelatihan Standar Internasional Kapal Pesiar & Hotel Bintang 5.') }}
        </p>
      </div>
    </div>
  </div>
</section>

<!-- ================= DAFTAR PROGRAM DETAIL SESUAI BROSUR ================= -->
<section class="wrapper bg-light py-14 py-md-16">
  <div class="container">
    
    <div class="row text-center mb-10">
      <div class="col-md-10 col-lg-8 mx-auto">
        <h2 class="fs-15 text-uppercase text-line text-primary mb-3">{{ __('Pilihan Jurusan') }}</h2>
        <h3 class="display-4 mb-0">{{ __('Program Biaya & Skema Angsuran') }}</h3>
      </div>
    </div>

    <div class="row gy-8">

      <!-- 1. Dining Room & Cabin Steward -->
      <div class="col-lg-6" data-aos="fade-up">
        <div class="card shadow-lg border-0 h-100 overflow-hidden">
          <figure class="card-img-top m-0">
            <img src="{{ asset('img/photos/bg2.jpg') }}" alt="Dining Room & Cabin Steward" class="img-fluid w-100" style="height: 220px; object-fit: cover;">
          </figure>
          <div class="card-body p-7">
            <span class="badge bg-pale-primary text-primary rounded-pill mb-3">{{ __('Reguler Cruise Line Class (1 Tahun)') }}</span>
            <h3 class="card-title h3 mb-2">1. Dining Room & Cabin Steward</h3>
            <p class="text-muted fs-15 mb-4">{{ __('Pelatihan tata rumah tangga stateroom kapal pesiar & layanan restoran internasional.') }}</p>
            
            <div class="bg-soft-primary rounded p-4 mb-4">
              <h4 class="text-primary mb-1">Total Biaya: Rp 17.000.000</h4>
              <p class="fs-14 mb-0 text-dark"><strong>Angsuran I:</strong> Rp 11.000.000 | <strong>Angsuran II:</strong> Rp 6.000.000</p>
            </div>
            
            <a href="{{ url('/kontak') }}" class="btn btn-outline-primary btn-sm rounded-pill">{{ __('Daftar Jurusan Ini') }}</a>
          </div>
        </div>
      </div>

      <!-- 2. Bar Class -->
      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
        <div class="card shadow-lg border-0 h-100 overflow-hidden">
          <figure class="card-img-top m-0">
            <img src="{{ asset('img/photos/bg2.jpg') }}" alt="Bar Class" class="img-fluid w-100" style="height: 220px; object-fit: cover;">
          </figure>
          <div class="card-body p-7">
            <span class="badge bg-pale-primary text-primary rounded-pill mb-3">{{ __('Reguler Cruise Line Class (1 Tahun)') }}</span>
            <h3 class="card-title h3 mb-2">2. Bar Class</h3>
            <p class="text-muted fs-15 mb-4">{{ __('Keahlian bartending, mixology, barista, dan manajemen bar kapal pesiar & hotel.') }}</p>
            
            <div class="bg-soft-primary rounded p-4 mb-4">
              <h4 class="text-primary mb-1">Total Biaya: Rp 17.000.000</h4>
              <p class="fs-14 mb-0 text-dark"><strong>Angsuran I:</strong> Rp 11.000.000 | <strong>Angsuran II:</strong> Rp 6.000.000</p>
            </div>
            
            <a href="{{ url('/kontak') }}" class="btn btn-outline-primary btn-sm rounded-pill">{{ __('Daftar Jurusan Ini') }}</a>
          </div>
        </div>
      </div>

      <!-- 3. Culinary Class -->
      <div class="col-lg-6" data-aos="fade-up">
        <div class="card shadow-lg border-0 h-100 overflow-hidden">
          <figure class="card-img-top m-0">
            <img src="{{ asset('img/photos/bg2.jpg') }}" alt="Culinary Class" class="img-fluid w-100" style="height: 220px; object-fit: cover;">
          </figure>
          <div class="card-body p-7">
            <span class="badge bg-pale-primary text-primary rounded-pill mb-3">{{ __('Reguler Cruise Line Class (1 Tahun)') }}</span>
            <h3 class="card-title h3 mb-2">3. Culinary Class</h3>
            <p class="text-muted fs-15 mb-4">{{ __('Penguasaan pengolahan kuliner internasional, galley kapal pesiar, dan higienitas pangan.') }}</p>
            
            <div class="bg-soft-primary rounded p-4 mb-4">
              <h4 class="text-primary mb-1">Total Biaya: Rp 25.500.000</h4>
              <p class="fs-14 mb-0 text-dark"><strong>Angsuran I:</strong> Rp 10.000.000 | <strong>Angsuran II:</strong> Rp 10.500.000 | <strong>Angsuran III:</strong> Rp 5.000.000</p>
            </div>
            
            <a href="{{ url('/kontak') }}" class="btn btn-outline-primary btn-sm rounded-pill">{{ __('Daftar Jurusan Ini') }}</a>
          </div>
        </div>
      </div>

      <!-- 4. Butler Class -->
      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
        <div class="card shadow-lg border-0 h-100 overflow-hidden">
          <figure class="card-img-top m-0">
            <img src="{{ asset('img/photos/bg2.jpg') }}" alt="Butler Class" class="img-fluid w-100" style="height: 220px; object-fit: cover;">
          </figure>
          <div class="card-body p-7">
            <span class="badge bg-pale-yellow text-yellow rounded-pill mb-3">{{ __('Program 2 Tahun') }}</span>
            <h3 class="card-title h3 mb-2">4. Butler Class</h3>
            <p class="text-muted fs-15 mb-4">{{ __('Layanan personal VIP tingkat lanjut (personalized butler service) untuk perhotelan & yacht/kapal mewah.') }}</p>
            
            <div class="bg-soft-primary rounded p-4 mb-4">
              <h4 class="text-primary mb-1">Total Biaya: Rp 21.000.000</h4>
              <p class="fs-14 mb-0 text-dark"><strong>Angsuran I:</strong> Rp 10.000.000 | <strong>Angsuran II:</strong> Rp 6.000.000 | <strong>Angsuran III:</strong> Rp 5.000.000</p>
            </div>
            
            <a href="{{ url('/kontak') }}" class="btn btn-outline-primary btn-sm rounded-pill">{{ __('Daftar Jurusan Ini') }}</a>
          </div>
        </div>
      </div>

      <!-- 5. SPA Reguler -->
      <div class="col-lg-4" data-aos="fade-up">
        <div class="card shadow-lg border-0 h-100 overflow-hidden">
          <figure class="card-img-top m-0">
            <img src="{{ asset('img/photos/bg2.jpg') }}" alt="SPA Reguler" class="img-fluid w-100" style="height: 180px; object-fit: cover;">
          </figure>
          <div class="card-body p-7">
            <span class="badge bg-pale-red text-red rounded-pill mb-3">{{ __('SPA Program') }}</span>
            <h3 class="card-title h4 mb-2">5. SPA Reguler</h3>
            <p class="text-muted fs-15 mb-4">{{ __('Pelatihan terapis SPA profesional lengkap standar internasional.') }}</p>
            
            <div class="bg-soft-primary rounded p-3 mb-4">
              <h5 class="text-primary mb-1">Total: Rp 16.500.000</h5>
              <p class="fs-13 mb-0 text-dark"><strong>Angs I:</strong> Rp 11.000.000 <br> <strong>Angs II:</strong> Rp 5.500.000</p>
            </div>
            
            <a href="{{ url('/kontak') }}" class="btn btn-outline-primary btn-sm rounded-pill">{{ __('Daftar Jurusan Ini') }}</a>
          </div>
        </div>
      </div>

      <!-- 6. SPA Executive -->
      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
        <div class="card shadow-lg border-0 h-100 overflow-hidden">
          <figure class="card-img-top m-0">
            <img src="{{ asset('img/photos/bg3.jpg') }}" alt="SPA Executive" class="img-fluid w-100" style="height: 180px; object-fit: cover;">
          </figure>
          <div class="card-body p-7">
            <span class="badge bg-pale-red text-red rounded-pill mb-3">{{ __('SPA Program') }}</span>
            <h3 class="card-title h4 mb-2">6. SPA Executive</h3>
            <p class="text-muted fs-15 mb-4">{{ __('Program singkat akselerasi keahlian SPA terafiliasi industri.') }}</p>
            
            <div class="bg-soft-primary rounded p-3 mb-4">
              <h5 class="text-primary mb-1">Total: Rp 9.000.000</h5>
              <p class="fs-13 mb-0 text-dark"><strong>Angs I:</strong> Rp 5.000.000 <br> <strong>Angs II:</strong> Rp 4.000.000</p>
            </div>
            
            <a href="{{ url('/kontak') }}" class="btn btn-outline-primary btn-sm rounded-pill">{{ __('Daftar Jurusan Ini') }}</a>
          </div>
        </div>
      </div>

      <!-- 7. Executive Class & Galley Utility -->
      <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
        <div class="card shadow-lg border-0 h-100 overflow-hidden">
          <figure class="card-img-top m-0">
            <img src="{{ asset('img/photos/about2.jpg') }}" alt="Executive Class & Galley Utility" class="img-fluid w-100" style="height: 180px; object-fit: cover;">
          </figure>
          <div class="card-body p-7">
            <span class="badge bg-pale-green text-green rounded-pill mb-3">{{ __('Executive Program') }}</span>
            <h3 class="card-title h4 mb-2">7. Executive Class & Galley Utility</h3>
            <p class="text-muted fs-15 mb-4">{{ __('Program persiapan cepat operasional galley & utility kapal pesiar.') }}</p>
            
            <div class="bg-soft-primary rounded p-3 mb-4">
              <h5 class="text-primary mb-1">Total: Rp 9.000.000</h5>
              <p class="fs-13 mb-0 text-dark"><strong>Angs I:</strong> Rp 5.000.000 <br> <strong>Angs II:</strong> Rp 4.000.000</p>
            </div>
            
            <a href="{{ url('/kontak') }}" class="btn btn-outline-primary btn-sm rounded-pill">{{ __('Daftar Jurusan Ini') }}</a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ================= BENEFIT & FASILITAS INCLUDED ================= -->
<section class="wrapper bg-soft-primary py-12">
  <div class="container">
    <div class="row gy-8 align-items-center">
      
      <!-- Biaya Include -->
      <div class="col-lg-6">
        <h3 class="display-6 mb-4">{{ __('Biaya Pendidikan Sudah Termasuk:') }}</h3>
        <ul class="icon-list bullet-bg bullet-soft-primary fs-16 lh-lg mb-4">
          <li><i class="uil uil-check"></i>{{ __('Seragam Kuliah, Sepatu, dan Ikat Pinggang') }}</li>
          <li><i class="uil uil-check"></i>{{ __('Online Book') }}</li>
          <li><i class="uil uil-check"></i>{{ __('Biaya Middle Test dan Final Test') }}</li>
          <li><i class="uil uil-check"></i>{{ __('Uji Kompetensi dan Sertifikasi') }}</li>
        </ul>
        <div class="alert alert-primary d-inline-block fs-16 font-weight-bold m-0">
          {{ __('Biaya Pendaftaran: Rp 200.000') }}
        </div>
      </div>

      <!-- Fasilitas Kampus -->
      <div class="col-lg-6">
        <h3 class="display-6 mb-4">{{ __('Fasilitas Kampus:') }}</h3>
        <div class="row g-3">
          <div class="col-md-6">
            <div class="card border-0 shadow-sm p-3">
              <i class="uil uil-airplay text-primary fs-24 mb-2"></i>
              <h5 class="mb-1">{{ __('Kelas Full AC & Multimedia') }}</h5>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card border-0 shadow-sm p-3">
              <i class="uil uil-utensils text-primary fs-24 mb-2"></i>
              <h5 class="mb-1">{{ __('Ruang Praktek Lengkap') }}</h5>
              <small class="text-muted">{{ __('Bar, Resto, HK, SPA, Dishwasher, Kitchen') }}</small>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card border-0 shadow-sm p-3">
              <i class="uil uil-book-open text-primary fs-24 mb-2"></i>
              <h5 class="mb-1">{{ __('Perpustakaan & Lab Bahasa') }}</h5>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card border-0 shadow-sm p-3">
              <i class="uil uil-parking text-primary fs-24 mb-2"></i>
              <h5 class="mb-1">{{ __('Kantin & Area Parkir Luas') }}</h5>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ================= INFORMASI PEMBAYARAN & PENDAFTARAN ================= -->
<section class="wrapper bg-light py-12 text-center">
  <div class="container">
    <div class="card bg-primary text-white p-8 shadow-xl">
      <h3 class="display-6 text-white mb-3">{{ __('Pembayaran & Pendaftaran') }}</h3>
      <p class="fs-18 mb-4">
        {{ __('Pembayaran pendaftaran dan biaya kuliah dapat ditransfer melalui:') }}<br>
        <strong>Bank BNI No. Rekening: 2084332977</strong> (a/n Yayasan Balindo Paradiso)
      </p>
      <div class="d-flex justify-content-center gap-4 flex-wrap">
        <span class="btn btn-white text-primary rounded-pill"><i class="uil uil-phone me-1"></i> Telp: (0361) 485 823</span>
        <span class="btn btn-white text-primary rounded-pill"><i class="uil uil-whatsapp me-1"></i> WA: 081 237 609 833</span>
        <a href="https://www.balindoparadiso.co.id" target="_blank" class="btn btn-outline-white rounded-pill"><i class="uil uil-globe me-1"></i> www.balindoparadiso.co.id</a>
      </div>
    </div>
  </div>
</section>

@endsection