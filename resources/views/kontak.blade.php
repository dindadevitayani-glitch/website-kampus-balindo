@extends('layouts.app')

@section('content')

<!-- ================= HERO SECTION ================= -->
<section class="wrapper bg-soft-primary">
  <div class="container pt-10 pb-12 pt-md-14 pb-md-16 text-center">
    <div class="row">
      <div class="col-md-9 col-lg-7 col-xl-6 mx-auto" data-aos="fade-up">
        <h1 class="display-1 mb-3">Hubungi Kami</h1>
        <p class="lead px-lg-5 text-muted">Mempunyai pertanyaan seputar pendaftaran, program pelatihan, atau pendaftaran agen? Kami siap membantu Anda.</p>
      </div>
    </div>
  </div>
</section>

<!-- ================= CONTACT INFO CARDS ================= -->
<section class="wrapper bg-light">
  <div class="container py-10 py-md-12">
    <div class="row g-6 mb-10">
      
      <!-- Alamat -->
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
        <div class="card h-100 shadow-sm border-0 contact-card bg-soft-light">
          <div class="card-body d-flex flex-row p-6">
            <div>
              <span class="icon btn btn-circle btn-lg btn-soft-primary disabled me-4"><i class="uil uil-location-point"></i></span>
            </div>
            <div>
              <h4 class="mb-1">Alamat Kampus</h4>
              <address class="mb-0 text-muted fs-15">Jl. Teuku Umar Barat No.234 A, Denpasar Barat, Bali</address>
            </div>
          </div>
        </div>
      </div>

      <!-- Telepon & WA -->
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
        <div class="card h-100 shadow-sm border-0 contact-card bg-soft-light">
          <div class="card-body d-flex flex-row p-6">
            <div>
              <span class="icon btn btn-circle btn-lg btn-soft-primary disabled me-4"><i class="uil uil-phone-volume"></i></span>
            </div>
            <div>
              <h4 class="mb-1">Telepon / WhatsApp</h4>
              <p class="mb-0 text-muted fs-15">+62 812-3456-7890</p>
              <p class="mb-0 text-muted fs-15">00 (123) 456 78 90</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Email -->
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
        <div class="card h-100 shadow-sm border-0 contact-card bg-soft-light">
          <div class="card-body d-flex flex-row p-6">
            <div>
              <span class="icon btn btn-circle btn-lg btn-soft-primary disabled me-4"><i class="uil uil-envelope-alt"></i></span>
            </div>
            <div>
              <h4 class="mb-1">Email Resmi</h4>
              <p class="mb-0"><a href="mailto:info@balindoparadiso.id" class="link-body fs-15">info@balindoparadiso.id</a></p>
              <p class="mb-0"><a href="mailto:admissions@balindoparadiso.id" class="link-body fs-15">admissions@balindoparadiso.id</a></p>
            </div>
          </div>
        </div>
      </div>

    </div>

    <!-- ================= FORM & MAP SECTION ================= -->
    <div class="row gy-10 gx-lg-8 gx-xl-12 align-items-stretch">
      
      <!-- Form Kirim Pesan Interaktif -->
      <div class="col-lg-6" data-aos="fade-right">
        <div class="card shadow-lg border-0 rounded-4">
          <div class="card-body p-8 p-md-10">
            <h2 class="display-6 mb-3">Kirim Pesan</h2>
            <p class="lead fs-16 text-muted mb-7">Isi formulir di bawah ini dan tim kami akan menghubungi Anda kembali dalam kurun waktu 1x24 jam.</p>

            @if(session('success'))
              <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            @endif

            <form class="contact-form" method="POST" action="{{ url('/kontak') }}">
              @csrf
              <div class="row gx-4">
                x
                <div class="col-md-6">
                  <div class="form-floating mb-4">
                    <input id="form_name" type="text" name="name" class="form-control" placeholder="Nama Lengkap" required>
                    <label for="form_name">Nama Lengkap *</label>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-floating mb-4">
                    <input id="form_phone" type="tel" name="phone" class="form-control" placeholder="Nomor WhatsApp">
                    <label for="form_phone">Nomor WhatsApp</label>
                  </div>
                </div>

                <div class="col-12">
                  <div class="form-floating mb-4">
                    <input id="form_email" type="email" name="email" class="form-control" placeholder="Email" required>
                    <label for="form_email">Alamat Email *</label>
                  </div>
                </div>

                <div class="col-12">
                  <div class="form-floating mb-4">
                    <select class="form-select" id="form_subject" name="subject">
                      <option selected value="Informasi Pendaftaran">Informasi Pendaftaran Siswa Baru</option>
                      <option value="Informasi Program">Tanya Program & Kurikulum</option>
                      <option value="Kerjasama Agensi">Kerjasama / Penyaluran Kerja</option>
                      <option value="Lainnya">Lainnya</option>
                    </select>
                    <label for="form_subject">Topik Pertanyaan</label>
                  </div>
                </div>

                <div class="col-12">
                  <div class="form-floating mb-5">
                    <textarea id="form_message" name="message" class="form-control" placeholder="Tuliskan pesan Anda" style="height: 140px" required></textarea>
                    <label for="form_message">Pesan Anda *</label>
                  </div>
                </div>

                <div class="col-12">
                  <button type="submit" class="btn btn-primary rounded-pill btn-send mb-3 w-100">
                    <i class="uil uil-message me-2"></i> Kirim Pesan
                  </button>
                </div>

              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Google Maps & Fast Action Widget -->
      <div class="col-lg-6 d-flex flex-column justify-content-between" data-aos="fade-left">
        
        <!-- Interactive CTA Box -->
        <div class="card bg-primary text-white mb-6 rounded-4 shadow-md">
          <div class="card-body p-6 d-flex align-items-center justify-content-between">
            <div>
              <h4 class="text-white mb-1"><i class="uil uil-whatsapp me-2"></i> Respon Lebih Cepat?</h4>
              <p class="mb-0 text-white-50 fs-14">Konsultasi langsung via WhatsApp dengan Tim Admission.</p>
            </div>
            <a href="https://wa.me/6281234567890?text=Halo%20Balindo%20Paradiso,%20saya%20ingin%20bertanya%20mengenai%20pendaftaran" target="_blank" class="btn btn-white text-primary rounded-pill px-4 flex-shrink-0 ms-3">
              Chat WA
            </a>
          </div>
        </div>

        <!-- Google Maps Embed -->
        <div class="map-container flex-grow-1 min-h-300">
          <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3944.254123456789!2d115.1900000000000!3d-8.675000000000000!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zOMKwNDAnMzAuMCJTIDExNcKwMTEnMjQuMCJF!5e0!3m2!1sid!2sid!4v1600000000000!5m2!1sid!2sid" 
            width="100%" 
            height="100%" 
            style="border:0; min-height: 380px;" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
          </iframe>
        </div>

      </div>

    </div>
  </div>
</section>

@endsection