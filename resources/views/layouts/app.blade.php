<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Balindo Paradiso - Hotel and Cruise Ship Training Academy">
    <meta name="author" content="DindaDev_">
    <title>Balindo Paradiso</title>
    
    <!-- Favicon & Vendor CSS -->
    <link rel="shortcut icon" href="{{ asset('img/photos/logo-balindo.png') }}">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="stylesheet" href="{{ asset('css/plugins.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <!-- Custom CSS Terpisah (Sudah Diaktifkan) -->
    <link rel="stylesheet" href="{{ asset('css/style1.css') }}">
</head>
<body>
    <div class="content-wrapper">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg classic transparent navbar-light">
            <div class="container flex-lg-row flex-nowrap align-items-center">
                <div class="navbar-brand w-100">
                    <a href="{{ route('home') }}">
                        <img src="{{ asset('img/logodark.png') }}" style="max-height: 50px; width: auto;" alt="Balindo Paradiso" />
                    </a>
                </div>

                <div class="navbar-collapse offcanvas offcanvas-nav offcanvas-start">
                    <div class="offcanvas-header d-lg-none">
                        <a href="{{ route('home') }}">
                            <img src="{{ asset('img/photos/logo-balindo.png') }}" style="max-height: 45px; width: auto;" alt="Balindo Paradiso" />
                        </a>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                    </div>

                    <div class="offcanvas-body ms-lg-auto d-flex flex-column h-100">
                        <ul class="navbar-nav align-items-lg-center">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About Us</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('program') ? 'active' : '' }}" href="{{ route('program') }}">Program</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('galeri') ? 'active' : '' }}" href="{{ route('galeri') }}">Galeri</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('kontak') ? 'active' : '' }}" href="{{ route('kontak') }}">Kontak</a>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="navbar-other ms-lg-4">
                    <ul class="navbar-nav flex-row align-items-center ms-auto">
                        <li class="nav-item d-none d-md-block">
                            <a href="https://balindoparadiso.com" class="btn btn-modern-blue btn-lg rounded-pill px-5 px-md-6 text-nowrap">
                                Daftar Sekarang
                            </a>
                        </li>
                        <li class="nav-item d-lg-none">
                            <button class="hamburger offcanvas-nav-btn"><span></span></button>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        <!-- /.navbar -->

        <!-- Konten Utama Halaman -->
        <main> 
            @yield('content')
        </main>
    </div> 

    <!-- Footer Modern Gradasi Biru Gelap -->
    <footer class="footer-modern text-white">
        <div class="container py-10 py-md-12">
            <div class="row gy-6 gy-lg-0 justify-content-between">
                <!-- Kolom Brand & Deskripsi -->
                <div class="col-md-12 col-lg-4">
                    <div class="widget">
                        <a href="http://127.0.0.1:8000/" class="footer-logo-link d-inline-block mb-3" aria-label="Balindo Paradiso">
                            <img src="{{ asset('img/logobalindo.png') }}"
                                alt="Balindo Paradiso Logo"
                                class="footer-logo" />
                        </a>
                        <p class="mb-4 footer-desc">
                            Lembaga pelatihan perhotelan dan kapal pesiar profesional yang mencetak tenaga kerja siap bersaing di industri pariwisata internasional.
                        </p>
                        <nav class="nav social social-modern">
                            <a href="https://youtube.com/@balindoparadiso9745?si=wrB7yGuNoqLJkpEa" aria-label="YouTube"><i class="uil uil-youtube"></i></a>
                            <a href="https://www.facebook.com/share/1FRR8z5876/?mibextid=wwXIfr" aria-label="Facebook"><i class="uil uil-facebook-f"></i></a>
                            <a href="https://www.instagram.com/lpkbalindoparadiso?cnvx=MWQwbzJsc3BicDh5NA==" aria-label="Instagram"><i class="uil uil-instagram"></i></a>
                            <a href="https://www.tiktok.com/@balindoparadiso?_r=1&_t=ZS-9CB5KU5yIdT" aria-label="TikTok">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                                    <path d="M9 0h1.98c.144.715.54 1.617 1.235 2.512C12.895 3.389 13.797 4 15 4v2c-1.753 0-3.07-.814-4-1.829V11a5 5 0 1 1-5-5v2a3 3 0 1 0 3 3z"/>
                                </svg>
                            </a>
                        </nav>
                    </div>
                </div>

                <!-- Kolom Navigasi -->
                <div class="col-md-6 col-lg-3">
                    <div class="widget">
                        <h5 class="widget-title mb-4 text-white fw-semibold">Navigasi</h5>
                        <ul class="list-unstyled footer-links mb-0">
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li><a href="{{ route('about') }}">About Us</a></li>
                            <li><a href="{{ route('program') }}">Program Pelatihan</a></li>
                            <li><a href="{{ route('galeri') }}">Galeri</a></li>
                            <li><a href="{{ route('kontak') }}">Kontak</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Kolom Kontak -->
                <div class="col-md-6 col-lg-4">
                    <div class="widget">
                        <h5 class="widget-title mb-4 text-white fw-semibold">Hubungi Kami</h5>
                        <ul class="list-unstyled mb-0">
                            <li class="d-flex align-items-start mb-3">
                                <i class="uil uil-map-marker text-info fs-20 me-3 mt-1"></i>
                                <span style="color: rgba(255,255,255,0.75);">Jl. Teuku Umar Barat No.234 A, Denpasar Barat, Bali 80119</span>
                            </li>
                            <li class="d-flex align-items-center mb-3">
                                <i class="uil uil-envelope text-info fs-20 me-3"></i>
                                <a href="mailto:info@balindoparadiso.id" class="footer-contact-link">info@balindoparadiso.id</a>
                            </li>
                            <li class="d-flex align-items-center">
                                <i class="uil uil-whatsapp text-info fs-20 me-3"></i>
                                <a href="https://wa.me/6281237609833" target="_blank" class="footer-contact-link">+62 812-3760-9833</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Garis Pemisah & Copyright -->
            <hr class="footer-divider my-7" />
            <div class="d-md-flex align-items-center justify-content-between text-center text-md-start">
                <p class="mb-2 mb-md-0 fs-14" style="color: rgba(255,255,255,0.75);">
                    © 2026 <span class="text-white fw-medium">Balindo Paradiso</span>. All rights reserved.
                </p>
                <p class="mb-0 fs-14" style="color: rgba(255,255,255,0.75);">
                    Developed by <span class="text-white">DindaDev_</span>
                </p>
            </div>
        </div>
    </footer>

    <!-- Offcanvas Search -->
    <div class="offcanvas offcanvas-top bg-light" id="offcanvas-search" data-bs-scroll="true">
        <div class="container d-flex flex-row py-6">
            <form class="search-form w-100">
                <input type="text" class="form-control" placeholder="Type keyword and hit enter">
            </form>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
    </div>

    <!-- Scroll to Top -->
    <div class="progress-wrap">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
        </svg>
    </div>

    <!-- Vendor & Theme Scripts -->
    <script src="{{ asset('js/plugins.js') }}"></script>
    <script src="{{ asset('js/theme.js') }}"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        (function () {
            if (typeof AOS === 'undefined') return;

            const isMobile = window.innerWidth < 768;

            if (isMobile) {
                document.querySelectorAll('[data-aos="fade-left"], [data-aos="fade-right"]').forEach((el) => {
                    el.setAttribute('data-aos', 'fade-up');
                });
            }

            AOS.init({
                duration: isMobile ? 450 : 550,
                easing: 'ease-in-out',
                once: false,
                mirror: true,
                offset: isMobile ? 40 : 80,
                anchorPlacement: 'top-bottom',
                disable: function () {
                    return window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                }
            });

            window.addEventListener('resize', function () {
                AOS.refreshHard();
            }, { passive: true });
        })();
    </script>
</body>
</html> 