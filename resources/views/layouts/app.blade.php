<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="description" content="Balindo Paradiso - Professional Training Center">
    <meta name="author" content="elemis">
    <title>Balindo Paradiso</title>
    
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    <link rel="shortcut icon" href="{{ asset('img/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/plugins.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    {{-- <link rel="stylesheet" href="{{ asset('css/style1.css') }}"> --}}

 {{-- <style>
    /* Layout footer tetap di bawah */
    body {
        display: flex;
        flex-direction: column;
        min-height: 100vh;
    }
    .content-wrapper {
        flex: 1 0 auto;
    }
    footer {
        flex-shrink: 0;
    }

    /* Perbaikan Navbar Responsif Mobile */
    @media (max-width: 991.98px) {
        .navbar {
            background-color: rgba(30, 34, 41, 0.95) !important;
        }
        .logo-light {
            display: none !important;
        }
        .logo-dark {
            display: block !important;
        }
        .offcanvas-nav {
            background-color: #1e2229 !important;
        }
    }
</style> --}}
</head>
<body>
  <div class="content-wrapper">
    <nav class="navbar navbar-expand-lg classic transparent navbar-light">
  <div class="container flex-lg-row flex-nowrap align-items-center">
    <div class="navbar-brand w-100">
      <a href="./index.html">
        <img src="{{ asset('img/logodark.png') }}" style="max-height: 50px; width: auto;" alt="" />
      </a>
    </div>
    <div class="navbar-collapse offcanvas offcanvas-nav offcanvas-start">
      <div class="offcanvas-header d-lg-none">
        <a href="./index.html"><img src="{{ asset('img/logobalindo.png') }}" style="width: 80%; alt="" /></a>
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

        <!-- /.navbar-nav -->

        <!-- /offcanvas-nav-other -->
      </div>
      <!-- /.offcanvas-body -->
    </div>
    <!-- /.navbar-collapse -->
    <div class="navbar-other ms-lg-4">
      <ul class="navbar-nav flex-row align-items-center ms-auto">
        <li class="nav-item d-none d-md-block">
          <a href="#" class="btn btn-sm btn-primary rounded-pill" data-bs-toggle="modal" data-bs-target="trueLink">Daftar Sekarang</a>
        </li>
        <li class="nav-item d-lg-none">
          <button class="hamburger offcanvas-nav-btn"><span></span></button>
        </li>
      </ul>
      <!-- /.navbar-nav -->
    </div>
    <!-- /.navbar-other -->
  </div>
  <!-- /.container -->
</nav>
<!-- /.navbar -->

<!--/.modal -->

<!--/.modal -->
<!-- /.offcanvas -->


        <main> 
            @yield('content')
        </main>
    </div> 

    <footer class="bg-dark text-inverse">
        <div class="container py-10 py-md-12">
            <div class="row gy-6 gy-lg-0">
                <div class="col-md-12 col-lg-4">
                    <div class="widget">
                        <img class="mb-4" src="{{ asset('img/logobalindo.png') }}" srcset="{{ asset('img/logobalindo.png') }}" style="max-height: 50px; width: auto;" alt="Logo" />
                        <p class="mb-4">© 2026 DindaDev_. All rights reserved.</p>
                        <nav class="nav social social-white">
                            <a href="#"><i class="uil uil-youtube"></i></a>
                            <a href="#"><i class="uil uil-facebook-f"></i></a>
                            <a href="#"><i class="uil uil-instagram"></i></a>
                        </nav>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3 offset-lg-1">
                    <div class="widget">
                        <h4 class="widget-title mb-3 text-white">Learn More</h4>
                        <ul class="list-unstyled mb-0">
                            <li><a href="#" class="hover">About Us</a></li>
                            <li><a href="#" class="hover">Our Story</a></li>
                            <li><a href="#" class="hover">Projects</a></li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4">
                    <div class="widget">
                        <h4 class="widget-title mb-3 text-white">Get in Touch</h4>
                        <address class="pe-xl-15">Jalan Teuku Umar Barat No.234 A, Denpasar Barat, Bali</address>
                        <a href="mailto:info@balindoparadiso.id" class="link-body">info@balindoparadiso.id</a><br /> 
                        <span class="d-block mt-1">00 (123) 456 78 90</span>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <div class="offcanvas offcanvas-top bg-light" id="offcanvas-search" data-bs-scroll="true">
        <div class="container d-flex flex-row py-6">
            <form class="search-form w-100">
                <input type="text" class="form-control" placeholder="Type keyword and hit enter">
            </form>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
    </div>

    <div class="progress-wrap">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
        </svg>
    </div>

    <script src="{{ asset('js/plugins.js') }}"></script>
    <script src="{{ asset('js/theme.js') }}"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 700,
            easing: 'ease-in-out',
            once: false,
            anchorPlacement: 'top-bottom',
        });
    </script>
</body>
</html>