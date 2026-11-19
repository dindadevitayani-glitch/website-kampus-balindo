@extends('layouts.app')

@section('content')

<section class="wrapper bg-dark">
    <div class="swiper-container swiper-hero dots-over" data-margin="0" data-autoplay="true" data-autoplaytime="7000" data-nav="true" data-dots="true" data-items="1">
        <div class="swiper">
            <div class="swiper-wrapper">
                
                <div class="swiper-slide bg-overlay bg-overlay-400 bg-dark bg-image" data-image-src="{{ asset('img/photos/kapal1.jpg') }}">
                    <div class="container h-100">
                        <div class="row h-100">
                            <div class="col-md-10 offset-md-1 col-lg-7 offset-lg-0 col-xl-6 col-xxl-5 text-center text-lg-start justify-content-center align-self-center">
                                <p class="lead fs-40 lh-sm mb-2 text-white animate__animated animate__slideInDown">Selamat Datang di</p>
                                <h2 class="display-1 fs-70 mb-2 text-nowrap text-white animate__animated animate__slideInRight">LPKS Balindo Paradiso</h2>  
                                <p class="lead fs-25 lh-sm mb-2 text-white animate__animated animate__slideInLeft">Akademi Pelatihan Perhotelan dan Kapal Pesiar</p>
                                <div class="animate__animated animate__slideInUp"><a href="#" class="btn btn-lg btn-outline-white rounded-pill">Daftar Sekarang!</a></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide bg-overlay bg-overlay-400 bg-dark bg-image" data-image-src="{{ asset('img/photos/bg9.jpg') }}">
                    <div class="container h-100">
                        <div class="row h-100">
                            <div class="col-md-10 offset-md-1 col-lg-7 offset-lg-5 col-xl-6 offset-xl-6 col-xxl-5 offset-xxl-6 text-center text-lg-start justify-content-center align-self-center">
                                <h2 class="display-1 fs-56 mb-4 text-white animate__animated animate__slideInDown">If You Can Dream It, You Can Do It</h2>
                                <p class="lead fs-23 lh-sm mb-7 text-white animate__animated animate__slideInRight">Langkah awal menuju karir global impianmu dimulai di sini. Bergabunglah dengan program pelatihan standar internasional kami.</p>
                                <div class="animate__animated animate__slideInUp"><a href="{{ url('/kontak') }}" class="btn btn-lg btn-outline-white rounded-pill">Mulai Langkah Pertama</a></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

{{-- Why Choose Us --}}

<section class="wrapper bg-light">
  <div class="container py-14 py-md-16">
    <div class="row gx-lg-8 gx-xl-12 gy-10 align-items-center">
      
      <div class="col-lg-6" data-aos="fade-right">
        <div class="row g-3 align-items-center">
          <div class="col-6">
            <figure class="rounded shadow-lg mb-3"><img src="{{ asset('img/photos/ab1.jpg') }}" alt="" style="width: 100%; height: auto; object-fit: cover;"></figure>
            <figure class="rounded shadow-lg"><img src="{{ asset('img/photos/ab2.jpg') }}" alt="" style="width: 100%; height: auto; object-fit: cover;"></figure>
          </div>
          <div class="col-6">
            <figure class="rounded shadow-lg"><img src="{{ asset('img/photos/ab3.jpg') }}" alt="" style="width: 100%; height: auto; object-fit: cover;"></figure>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <h2 class="fs-15 text-uppercase text-line text-primary mb-3" data-aos="fade-up">Mengapa Memilih Kami</h2>
        <h3 class="display-4 mb-5" data-aos="fade-up" data-aos-delay="100">Membangun Karir Global dengan <span class="text-primary">Standar Terbaik.</span></h3>
        
        <div class="row gy-6">
          <div class="col-md-6">
            <div class="d-flex flex-row mb-2" data-aos="fade-up" data-aos-delay="200">
              <div><span class="icon btn btn-circle btn-soft-primary disabled me-4"><i class="uil uil-medal"></i></span></div>
              <div>
                <h4 class="mb-1 fs-17">Kurikulum Global</h4>
                <p class="mb-0 fs-15 text-muted">Standar maritim internasional.</p>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="d-flex flex-row mb-2" data-aos="fade-up" data-aos-delay="300">
              <div><span class="icon btn btn-circle btn-soft-primary disabled me-4"><i class="uil uil-users-alt"></i></span></div>
              <div>
                <h4 class="mb-1 fs-17">Instruktur Ahli</h4>
                <p class="mb-0 fs-15 text-muted">Mentor praktisi berpengalaman.</p>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="d-flex flex-row mb-2" data-aos="fade-up" data-aos-delay="400">
              <div><span class="icon btn btn-circle btn-soft-primary disabled me-4"><i class="uil uil-briefcase-alt"></i></span></div>
              <div>
                <h4 class="mb-1 fs-17">Peluang Kerja</h4>
                <p class="mb-0 fs-15 text-muted">Akses langsung ke agensi resmi.</p>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="d-flex flex-row mb-2" data-aos="fade-up" data-aos-delay="500">
              <div><span class="icon btn btn-circle btn-soft-primary disabled me-4"><i class="uil uil-building"></i></span></div>
              <div>
                <h4 class="mb-1 fs-17">Fasilitas Modern</h4>
                <p class="mb-0 fs-15 text-muted">Lab praktek standar bintang 5.</p>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="d-flex flex-row mb-2" data-aos="fade-up" data-aos-delay="600">
              <div><span class="icon btn btn-circle btn-soft-primary disabled me-4"><i class="uil uil-comment-alt-notes"></i></span></div>
              <div>
                <h4 class="mb-1 fs-17">Program Bahasa Inggris</h4>
                <p class="mb-0 fs-15 text-muted">Fokus komunikasi interview.</p>
              </div>
            </div>
          </div>
          <div class="col-md-6">
            <div class="d-flex flex-row mb-2" data-aos="fade-up" data-aos-delay="700">
              <div><span class="icon btn btn-circle btn-soft-primary disabled me-4"><i class="uil uil-file-check-alt"></i></span></div>
              <div>
                <h4 class="mb-1 fs-17">Sertifikat Resmi</h4>
                <p class="mb-0 fs-15 text-muted">Legalitas lengkap & diakui.</p>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ================= PROGRAM PENDIDIKAN SECTION ================= -->
<section class="wrapper bg-soft-light">
  <div class="container py-14 py-md-16">
    <div class="row text-center mb-10">
      <div class="col-md-10 col-lg-8 col-xl-7 mx-auto" data-aos="fade-up">
        <h2 class="fs-15 text-uppercase text-line text-primary mb-3">Program Unggulan</h2>
        <h3 class="display-4 mb-4">Pilihan Program Pendidikan & Pelatihan</h3>
        <p class="lead fs-18 text-muted mb-0">Dirancang khusus sesuai standar industri perhotelan bintang 5 dan kapal pesiar internasional.</p>
      </div>
    </div>
    
    <div class="row g-8">
      @if(isset($programs) && !$programs->isEmpty())
        @foreach($programs as $program)
          <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
            <div class="card shadow-lg h-100 border-0 lift">
              <div class="card-body d-flex flex-column p-7">
                <div class="d-flex align-items-center justify-content-between mb-4">
                  <span class="badge bg-pale-primary text-primary rounded-pill fs-13 px-3 py-2">
                    <i class="uil uil-clock me-1"></i> {{ $program->duration ?? '1 Tahun' }}
                  </span>
                  <span class="icon btn btn-circle btn-soft-primary disabled fs-20"><i class="{{ $program->icon ?? 'uil uil-book-open' }}"></i></span>
                </div>
                <h4 class="mb-2 fs-20">{{ $program->title }}</h4>
                <p class="text-muted fs-15 mb-5 flex-grow-1">{{ Str::limit($program->description, 120) }}</p>
                <div>
                  <a href="{{ route('program.show', $program->id ?? '#') }}" class="more hover link-primary fw-bold">Detail Program</a>
                </div>
              </div>
            </div>
          </div>
        @endforeach
      @else
        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
          <div class="card shadow-lg h-100 border-0 lift">
            <div class="card-body d-flex flex-column p-7">
              <div class="d-flex align-items-center justify-content-between mb-4">
                <span class="badge bg-pale-primary text-primary rounded-pill fs-13 px-3 py-2">
                  <i class="uil uil-clock me-1"></i> 1 Tahun (6 Bln Teori + 6 Bln OJT)
                </span>
                <span class="icon btn btn-circle btn-soft-primary disabled fs-20"><i class="uil uil-bed"></i></span>
              </div>
              <h4 class="mb-2 fs-20">Departemen Tata Rumah Tangga (Housekeeping)</h4>
              <p class="text-muted fs-15 mb-5 flex-grow-1">Fokus pada keahlian pengelolaan tata rumah tangga hotel dan *stateroom* kapal pesiar dengan standar kebersihan maritim.</p>
              <div>
                <a href="#" class="more hover link-primary fw-bold">Detail Program</a>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
          <div class="card shadow-lg h-100 border-0 lift">
            <div class="card-body d-flex flex-column p-7">
              <div class="d-flex align-items-center justify-content-between mb-4">
                <span class="badge bg-pale-primary text-primary rounded-pill fs-13 px-3 py-2">
                  <i class="uil uil-clock me-1"></i> 1 Tahun (6 Bln Teori + 6 Bln OJT)
                </span>
                <span class="icon btn btn-circle btn-soft-primary disabled fs-20"><i class="uil uil-utensils"></i></span>
              </div>
              <h4 class="mb-2 fs-20">Layanan Makanan & Minuman (F&B Service)</h4>
              <p class="text-muted fs-15 mb-5 flex-grow-1">Pelatihan pelayanan restoran, *barista*, *bartending*, serta standar etika jamuan makan taraf internasional.</p>
              <div>
                <a href="#" class="more hover link-primary fw-bold">Detail Program</a>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
          <div class="card shadow-lg h-100 border-0 lift">
            <div class="card-body d-flex flex-column p-7">
              <div class="d-flex align-items-center justify-content-between mb-4">
                <span class="badge bg-pale-primary text-primary rounded-pill fs-13 px-3 py-2">
                  <i class="uil uil-clock me-1"></i> 1 Tahun (6 Bln Teori + 6 Bln OJT)
                </span>
                <span class="icon btn btn-circle btn-soft-primary disabled fs-20"><i class="uil uil-restaurant"></i></span>
              </div>
              <h4 class="mb-2 fs-20">Seni Kuliner (Culinary Arts)</h4>
              <p class="text-muted fs-15 mb-5 flex-grow-1">Penguasaan teknik memasak hidangan internasional, manajemen dapur, dan standar higienitas keamanan pangan (*HACCP*).</p>
              <div>
                <a href="#" class="more hover link-primary fw-bold">Detail Program</a>
              </div>
            </div>
          </div>
        </div>
      @endif
    </div>

    <div class="text-center mt-10" data-aos="fade-up">
      <a href="{{ url('/program') }}" class="btn btn-primary rounded-pill px-6">Lihat Semua Program</a>
    </div>
  </div>
</section>
<!-- ================= END PROGRAM PENDIDIKAN SECTION ================= -->

{{-- Official Partners --}}

<section class="wrapper bg-light">
  <div class="container py-10 py-md-14 border-top">
    <div class="row align-items-center gy-8">
      
      <div class="col-lg-4" data-aos="fade-right">
        <h2 class="fs-15 text-uppercase text-line text-primary mb-3">Mitra Resmi</h2>
        <h3 class="display-5 mb-3">Bekerja Sama dengan Agensi & Jaringan Global.</h3>
        <p class="lead fs-16 text-muted mb-0">Kami terhubung langsung dengan agensi resmi kapal pesiar internasional dan hotel bintang 5 untuk memastikan penyaluran karir alumni yang aman dan terpercaya.</p>
      </div>
      
      <div class="col-lg-8" data-aos="fade-left">
        <div class="swiper-container swiper-auto" data-margin="30" data-autoplay="true" data-autoplaytime="3000" data-items-xl="4" data-items-md="3" data-items-xs="2">
          <div class="swiper">
            <div class="swiper-wrapper align-items-center">
              
              @if($partners->isEmpty())
                <div class="text-center w-100 py-5">
                  <p class="text-muted fs-15 italic mb-0">Belum ada mitra resmi yang ditambahkan.</p>
                </div>
              @else
                @foreach($partners as $partner)
                  <div class="swiper-slide swiper-slide-partner">
                    <figure class="m-0">
                      <img 
                          src="{{ asset('storage/' . urldecode($partner->logo)) }}" 
                          alt="{{ $partner->name }}" 
                          class="partner-logo"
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
</section>

{{-- SECTION BERITA & ARTIKEL (NATIVE THEME BOOTSTRAP) --}}
<section class="wrapper bg-soft-light">
  <div class="container py-14 py-md-16">
    <div class="row align-items-end mb-10">
      <div class="col-md-8">
        <h2 class="fs-15 text-uppercase text-line text-primary mb-3">Berita & Artikel</h2>
        <h3 class="display-4 mb-0">Informasi Terkini & Tips Karir Kapal Pesiar</h3>
      </div>
      <div class="col-md-4 text-md-end mt-4 mt-md-0">
        <a href="{{ url('/news') }}" class="more hover link-primary fw-bold">Lihat Semua Berita</a>
      </div>
    </div>

    <div class="row g-8">
      @forelse($latestNews as $item)
        <div class="col-md-6 col-lg-4">
          <article class="post">
            <div class="card shadow-lg h-100 border-0 lift">
              <figure class="card-img-top overlay overlay-1 hover-scale">
                <a href="{{ url('/news/' . $item->slug) }}">
                  @if($item->image)
                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" style="height: 220px; object-fit: cover; width: 100%;" />
                  @else
                    <img src="https://placehold.co/600x400?text=Berita" alt="Default Image" style="height: 220px; object-fit: cover; width: 100%;" />
                  @endif
                </a>
                <figcaption>
                  <h5 class="from-top mb-0">Baca Artikel</h5>
                </figcaption>
              </figure>
              <div class="card-body d-flex flex-column p-6">
                <div class="post-header mb-3">
                  <div class="inline-badge bg-pale-primary text-primary rounded-pill fs-13 px-3 py-1 mb-2 d-inline-block">
                    {{ $item->category }}
                  </div>
                  <h4 class="post-title h3 mt-1 mb-2">
                    <a class="link-dark" href="{{ url('/news/' . $item->slug) }}">
                      {{ Str::limit($item->title, 55) }}
                    </a>
                  </h4>
                </div>
                <div class="post-content flex-grow-1">
                  <p class="text-muted fs-15 mb-4">
                    {{ $item->excerpt ?? Str::limit(strip_tags($item->content), 100) }}
                  </p>
                </div>
                <div class="post-footer d-flex align-items-center justify-content-between pt-3 border-top">
                  <ul class="post-meta flex-grow-1 mb-0 list-unstyled d-flex fs-13 text-muted">
                    <li class="post-date"><i class="uil uil-calendar-alt me-1"></i>{{ $item->published_at ? $item->published_at->format('d M Y') : $item->created_at->format('d M Y') }}</li>
                  </ul>
                  <a href="{{ url('/news/' . $item->slug) }}" class="more hover link-primary fs-14 fw-bold">Detail</a>
                </div>
              </div>
            </div>
          </article>
        </div>
      @empty
        <div class="col-12 text-center py-8">
          <p class="text-muted italic mb-0">Belum ada berita atau artikel yang ditambahkan.</p>
        </div>
      @endforelse
    </div>
  </div>
</section>
{{-- END SECTION BERITA & ARTIKEL --}}

{{-- KISAH ALUMNI --}}
<section class="wrapper bg-soft-primary">
  <div class="container py-14 py-md-16">
    <div class="row text-center">
      <div class="col-md-10 col-lg-8 col-xl-7 mx-auto" data-aos="fade-up">
        <h2 class="fs-15 text-uppercase text-line text-primary mb-3">Testimoni Alumni</h2>
        <h3 class="display-4 mb-10">Kisah Sukses Alumni dari Kapal Pesiar & Hotel Berbintang</h3>
      </div>
    </div>
    
    <div class="row g-8 mt-1">
      @if($testimonials->isEmpty())
        <div class="text-center w-100 py-5">
          <p class="text-muted fs-15 italic mb-0">Belum ada testimoni alumni yang ditambahkan.</p>
        </div>
      @else
        @foreach($testimonials as $testimonial)
          <div class="col-md-6 col-lg-4" data-aos="fade-up">
            <div class="card shadow-lg h-100">
              <div class="card-body">
                <span class="ratings five mb-3"></span>
                <blockquote class="icon mb-0">
                  <p class="fs-15 text-muted mb-4">"{{ $testimonial->content }}"</p>
                  <div class="d-flex align-items-center text-start">
                    <figure class="avatar w-11 h-11 me-4">
                      @if($testimonial->avatar)
                        <img src="{{ asset('storage/' . $testimonial->avatar) }}" class="rounded-circle" alt="{{ $testimonial->name }}">
                      @else
                        <img src="https://placehold.co/100x100?text=Alumni" class="rounded-circle" alt="Default Alumni">
                      @endif
                    </figure>
                    <div>
                      <h5 class="mb-1 fs-16">{{ $testimonial->name }}</h5>
                      <p class="mb-0 fs-14 text-primary">{{ $testimonial->role }}</p>
                    </div>
                  </div>
                </blockquote>
              </div>
            </div>
          </div>
        @endforeach
      @endif
    </div>
  </div>
</section>
{{-- END KISAH ALUMNI --}}

<div class="clearfix"></div>

@endsection