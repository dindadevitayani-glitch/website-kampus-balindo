@extends('layouts.app')

@section('content')

{{-- ================= HERO SECTION KONTAK ================= --}}
<section class="wrapper image-wrapper bg-image bg-fixed position-relative text-white kontak-hero-section"
         data-image-src="{{ asset('img/photos/bg3.jpg') }}">
    {{-- Overlay Gradasi Biru Laut Dalam --}}
    <div class="position-absolute top-0 start-0 w-100 h-100 hero-overlay-blue z-1 pe-none"></div>

    <div class="container kontak-hero-container text-center position-relative z-2">
        <div class="row">
            <div class="col-md-10 col-lg-8 col-xl-7 mx-auto" data-aos="fade-up">
                <span class="badge hero-glass-badge rounded-pill px-4 py-2 mb-3 text-uppercase fs-12 fw-semibold">
                    Layanan Informasi 
                </span>
                <h1 class="display-1 fs-38 fs-md-56 fw-bold mb-3 text-white">
                    Hubungi <span class="text-gradient-ocean">Kami</span>
                </h1>
                <p class="lead fs-18 fs-md-20 px-lg-4 text-white opacity-90 mb-0">
                    Mempunyai pertanyaan seputar pendaftaran, program pelatihan, atau pendaftaran agen? Tim kami siap membantu Anda.
                </p>
            </div>
        </div>
    </div>
</section>

{{-- ================= CONTACT INFO CARDS (SETENGAH MENIMPA HERO) ================= --}}
<section class="wrapper section-blue-mist kontak-body-section">
    <div class="container pb-14 pb-md-16">
        {{-- Baris 3 Card yang setengahnya naik menimpa bagian bawah Hero Section --}}
        <div class="row g-4 g-lg-6 kontak-overlap-cards mb-10 mb-md-12 position-relative z-3">

            {{-- Alamat --}}
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card h-100 bg-white shadow-lg border-0 rounded-4 contact-card contact-info-top-line">
                    <div class="card-body p-6 d-flex flex-column">
                        <span class="badge program-badge-blue rounded-pill px-3 py-1 mb-3 fs-11 fw-bold text-uppercase align-self-start">
                            Lokasi Kampus
                        </span>
                        <h2 class="h4 fw-bold mb-2 text-gradient-blue">Alamat Kampus</h2>
                        <address class="mb-3 text-muted fs-15 lh-base flex-grow-1">
                            Jl. Teuku Umar Barat No.234 A, Denpasar Barat, Bali 80119
                        </address>
                        <div>
                            <a href="https://maps.app.goo.gl/87FR6R32siQzqonh6" target="_blank" rel="noopener noreferrer" class="text-gradient-blue fs-14 fw-bold text-decoration-none">
                                Lihat Rute &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Telepon & WA --}}
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card h-100 bg-white shadow-lg border-0 rounded-4 contact-card contact-info-top-line">
                    <div class="card-body p-6 d-flex flex-column">
                        <span class="badge program-badge-blue rounded-pill px-3 py-1 mb-3 fs-11 fw-bold text-uppercase align-self-start">
                            Fast Response
                        </span>
                        <h2 class="h4 fw-bold mb-2 text-gradient-blue">Telepon / WhatsApp</h2>
                        <p class="mb-2 fs-16">
                            <a href="https://wa.me/6281237609833" target="_blank" rel="noopener noreferrer" class="link-dark fw-bold text-decoration-none">
                                +62 812-3760-9833
                            </a>
                        </p>
                        <span class="text-muted fs-13 d-block mt-auto">Senin – Sabtu, 08.00 – 17.00 WITA</span>
                    </div>
                </div>
            </div>

            {{-- Email --}}
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="card h-100 bg-white shadow-lg border-0 rounded-4 contact-card contact-info-top-line">
                    <div class="card-body p-6 d-flex flex-column">
                        <span class="badge program-badge-blue rounded-pill px-3 py-1 mb-3 fs-11 fw-bold text-uppercase align-self-start">
                            Korespondensi
                        </span>
                        <h2 class="h4 fw-bold mb-2 text-gradient-blue">Email Resmi</h2>
                        <p class="mb-2 fs-16">
                            <a href="mailto:info@balindoparadiso.id" class="link-dark fw-bold text-decoration-none">
                                info@balindoparadiso.id
                            </a>
                        </p>
                        <span class="text-muted fs-13 d-block mt-auto">Respon maksimal 1x24 jam kerja</span>
                    </div>
                </div>
            </div>

        </div>

        {{-- ================= FORM & MAP SECTION ================= --}}
        <div class="row gy-8 gx-lg-8 gx-xl-10 align-items-stretch">

            {{-- Form Kirim Pesan Interaktif --}}
            <div class="col-lg-6" data-aos="fade-right">
                <div class="card h-100 bg-white shadow-lg border-0 rounded-4 frame-blue-glow">
                    <div class="card-body p-6 p-sm-8 p-md-10">
                        <span class="section-pill-blue mb-3 d-inline-block">Formulir Online</span>
                        <h2 class="display-5 fw-bold mb-2">
                            Kirim <span class="text-gradient-blue">Pesan</span>
                        </h2>
                        <p class="fs-15 text-muted mb-6">
                            Isi formulir di bawah ini dan tim kami akan menghubungi Anda kembali dalam kurun waktu 1x24 jam.
                        </p>

                        @if(session('success'))
                            <div class="alert alert-success alert-icon alert-dismissible fade show rounded-3 mb-5" role="alert">
                                <i class="uil uil-check-circle"></i> {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-5" role="alert">
                                <ul class="mb-0 ps-3 fs-14">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <form class="contact-form" method="POST" action="{{ url('/kontak') }}">
                            @csrf
                            <div class="row gx-4">
                                <div class="col-md-6">
                                    <div class="form-floating mb-4">
                                        <input id="form_name" type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Nama Lengkap" required>
                                        <label for="form_name">Nama Lengkap *</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-floating mb-4">
                                        <input id="form_phone" type="tel" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="Nomor WhatsApp">
                                        <label for="form_phone">Nomor WhatsApp</label>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-floating mb-4">
                                        <input id="form_email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="Email" required>
                                        <label for="form_email">Alamat Email *</label>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-floating mb-4">
                                        <select class="form-select @error('subject') is-invalid @enderror" id="form_subject" name="subject">
                                            <option value="Informasi Pendaftaran" {{ old('subject') == 'Informasi Pendaftaran' ? 'selected' : '' }}>Informasi Pendaftaran Siswa Baru</option>
                                            <option value="Informasi Program" {{ old('subject') == 'Informasi Program' ? 'selected' : '' }}>Tanya Program &amp; Kurikulum</option>
                                            <option value="Kerjasama Agensi" {{ old('subject') == 'Kerjasama Agensi' ? 'selected' : '' }}>Kerjasama / Penyaluran Kerja</option>
                                            <option value="Lainnya" {{ old('subject') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                        </select>
                                        <label for="form_subject">Topik Pertanyaan</label>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-floating mb-5">
                                        <textarea id="form_message" name="message" class="form-control kontak-textarea @error('message') is-invalid @enderror" placeholder="Tuliskan pesan Anda" required>{{ old('message') }}</textarea>
                                        <label for="form_message">Pesan Anda *</label>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="btn btn-modern-blue rounded-pill btn-send w-100 py-3 fw-semibold">
                                        Kirim Pesan &rarr;
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Google Maps & Fast Action Widget --}}
            <div class="col-lg-6 d-flex flex-column" data-aos="fade-left">

                {{-- Interactive CTA Box (Gradasi Biru Laut Dalam) --}}
                <div class="card section-ocean-gradient text-white mb-6 rounded-4 border-0 shadow-lg">
                    <div class="card-body p-6 p-md-7 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-4 position-relative z-2">
                        <div>
                            <span class="badge hero-glass-badge rounded-pill px-3 py-1 mb-2 fs-11 text-uppercase fw-semibold">
                                Konsultasi Langsung
                            </span>
                            <h3 class="h4 fw-bold text-white mb-1">
                                Respon <span class="text-gradient-ocean">Lebih Cepat?</span>
                            </h3>
                            <p class="mb-0 text-white opacity-85 fs-14">
                                Konsultasi langsung via WhatsApp dengan Tim Admission kami.
                            </p>
                        </div>
                        <a href="https://wa.me/6281237609833?text=Halo%20Balindo%20Paradiso,%20saya%20ingin%20bertanya%20mengenai%20pendaftaran"
                           target="_blank" rel="noopener noreferrer"
                           class="btn btn-white text-primary fw-bold rounded-pill px-5 py-2 flex-shrink-0 shadow-sm">
                            Chat WA
                        </a>
                    </div>
                </div>

                {{-- Google Maps Embed --}}
                <div class="card flex-grow-1 bg-white shadow-lg border-0 rounded-4 overflow-hidden frame-blue-glow">
                    <div class="ratio ratio-4x3 flex-grow-1">
                        <iframe
                            src="https://maps.google.com/maps?q=Balindo+Paradiso,+Jl.+Teuku+Umar+Barat+No.234+A,+Pemecutan+Klod,+Kec.+Denpasar+Bar.,+Kota+Denpasar,+Bali+80119&t=&z=16&ie=UTF8&iwloc=&output=embed"
                            class="w-100 h-100 border-0"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                    <div class="card-footer bg-white border-top p-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <span class="text-dark fw-semibold fs-14">
                            Kampus Utama Denpasar Barat
                        </span>
                        <a href="https://maps.app.goo.gl/87FR6R32siQzqonh6" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-soft-primary rounded-pill px-4 fw-semibold">
                            Buka di Google Maps &rarr;
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>

@endsection