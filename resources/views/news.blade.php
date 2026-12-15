@extends('layouts.app')

@section('title', 'Berita & Artikel - Balindo Paradiso')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/news-section.css') }}">
@endpush

@section('content')

{{-- ================= HERO SECTION BERITA ================= --}}
<section class="wrapper image-wrapper bg-image bg-fixed position-relative text-white news-hero-section"
         data-image-src="{{ asset('img/photos/bg3.jpg') }}">
    {{-- Overlay Gradasi Biru Laut Dalam --}}
    <div class="position-absolute top-0 start-0 w-100 h-100 hero-overlay-blue z-1 pe-none"></div>

    <div class="container py-14 py-md-18 text-center position-relative z-2">
        <div class="row">
            <div class="col-md-10 col-lg-9 mx-auto" data-aos="fade-up">
                <span class="badge hero-glass-badge rounded-pill px-4 py-2 mb-3 text-uppercase fs-12 fw-semibold">
                    Berita &amp; Artikel
                </span>
                <h1 class="display-1 fs-36 fs-md-54 fw-bold text-white mb-3">
                    Informasi Terkini &amp; <span class="text-gradient-ocean">Tips Karir Kapal Pesiar</span>
                </h1>
                <p class="lead fs-18 fs-md-20 text-white opacity-90 mb-5 mx-auto news-hero-desc">
                    Update kegiatan kampus, informasi penyaluran kapal pesiar &amp; perhotelan, serta panduan karier internasional.
                </p>
                <a href="{{ url('/') }}" class="btn btn-outline-white rounded-pill btn-sm px-5 py-2 fw-semibold">
                    &larr; Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ================= KONTEN BERITA, FILTER & PENCARIAN ================= --}}
<section class="wrapper section-blue-mist">
    <div class="container py-14 py-md-16">

        {{-- Filter Kategori & Pencarian --}}
        <div class="row align-items-center justify-content-between g-4 mb-10" data-aos="fade-up">

            <div class="col-lg-8">
                <div class="d-flex flex-wrap gap-2" id="news-category-filters">
                    <a href="{{ url('/news') }}"
                       data-category=""
                       class="btn btn-sm rounded-pill px-4 py-2 fw-semibold news-cat-btn {{ !request('category') ? 'btn-modern-blue' : 'btn-soft-primary text-primary' }}">
                        Semua
                    </a>

                    @foreach(['Kegiatan', 'Pengumuman', 'Penyaluran', 'Tips Karir'] as $category)
                        <a href="{{ url('/news?category=' . urlencode($category)) }}"
                           data-category="{{ $category }}"
                           class="btn btn-sm rounded-pill px-4 py-2 fw-semibold news-cat-btn {{ request('category') === $category ? 'btn-modern-blue' : 'btn-soft-primary text-primary' }}">
                            {{ $category }}
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Form Pencarian --}}
            <div class="col-lg-4">
                <form action="{{ url('/news') }}" method="GET" id="news-search-form">
                    <input type="hidden" name="category" id="news-category-input" value="{{ request('category') }}">

                    <div class="input-group news-search-group rounded-pill overflow-hidden bg-white shadow-sm p-1">
                        <input
                            type="text"
                            name="search"
                            id="news-search-input"
                            class="form-control border-0 bg-transparent ps-4 fs-14"
                            placeholder="Cari judul atau topik berita..."
                            value="{{ request('search') }}"
                        />
                        <button type="submit" class="btn btn-modern-blue btn-sm rounded-pill px-4 fw-semibold text-nowrap">
                            Cari
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Container Dinamis Grid Berita & Pagination --}}
        <div id="news-results-wrapper">
            {{-- Grid Semua Berita --}}
            <div class="row gy-6 gy-lg-8 justify-content-center align-items-stretch" id="news-grid">

                @forelse($news as $index => $item)
                    <div class="col-md-6 col-lg-4 d-flex" data-aos="fade-up" data-aos-delay="{{ ($index % 3) * 100 }}">
                        <article class="post w-100 h-100 d-flex">
                            <div class="card program-card news-card-modern w-100 h-100 shadow-lg border-0 rounded-4 overflow-hidden bg-white p-2">

                                {{-- Gambar Berita Menyesuaikan Ukuran Card --}}
                                <figure class="news-card-media m-0 rounded-3 bg-light">
                                    <a href="{{ url('/news/' . $item->slug) }}">
                                        @if($item->image)
                                            <img
                                                src="{{ asset('storage/' . $item->image) }}"
                                                alt="{{ $item->title }}"
                                                class="news-thumb-zoom"
                                            />
                                        @else
                                            <img
                                                src="{{ asset('img/photos/bg2.jpg') }}"
                                                alt="{{ $item->title }}"
                                                class="news-thumb-zoom"
                                            />
                                        @endif
                                    </a>
                                </figure>

                                {{-- Konten Card --}}
                                <div class="card-body p-4">

                                    {{-- Kategori & Judul --}}
                                    <div class="post-header mb-3">
                                        <span class="badge program-badge-blue rounded-pill fs-12 fw-semibold px-3 py-1 mb-2 d-inline-block">
                                            {{ $item->category ?? 'Umum' }}
                                        </span>

                                        <h2 class="post-title h4 fw-bold mt-1 mb-0">
                                            <a class="text-gradient-blue text-decoration-none"
                                               href="{{ url('/news/' . $item->slug) }}">
                                                {{ \Illuminate\Support\Str::limit($item->title, 52, '...') }}
                                            </a>
                                        </h2>
                                    </div>

                                    {{-- Ringkasan Berita --}}
                                    <div class="post-content mb-4">
                                        <p class="text-muted fs-14 mb-0 lh-base">
                                            {{ \Illuminate\Support\Str::limit(strip_tags($item->excerpt ?: $item->content), 110, '...') }}
                                        </p>
                                    </div>

                                    {{-- Footer Card (Tanggal & Tombol Selalu di Dalam Card) --}}
                                    <div class="post-footer pt-3 border-top d-flex align-items-center justify-content-between gap-2">
                                        <span class="fs-12 fw-medium text-muted text-nowrap flex-shrink-0">
                                            {{ $item->published_at ? $item->published_at->format('d M Y') : $item->created_at->format('d M Y') }}
                                        </span>

                                        <a href="{{ url('/news/' . $item->slug) }}"
                                           class="btn btn-modern-blue btn-sm rounded-pill px-3 py-1 fw-semibold fs-12 text-nowrap flex-shrink-0">
                                            Baca Selengkapnya &rarr;
                                        </a>
                                    </div>

                                </div>
                            </div>
                        </article>
                    </div>

                @empty

                    <div class="col-12 text-center py-8" data-aos="fade-up">
                        <div class="partner-banner-box rounded-4 p-6 p-md-8 d-inline-block">
                            <p class="text-muted fst-italic mb-4">
                                Belum ada berita atau artikel yang sesuai dengan filter saat ini.
                            </p>

                            @if(request('category') || request('search'))
                                <a href="{{ url('/news') }}"
                                   data-category=""
                                   class="btn btn-sm btn-modern-blue rounded-pill px-5 py-2 fw-semibold news-cat-btn">
                                    Reset Filter
                                </a>
                            @endif
                        </div>
                    </div>

                @endforelse

            </div>

            {{-- Pagination --}}
            @if($news->hasPages())
                <div class="mt-10 d-flex justify-content-center" id="news-pagination">
                    {{ $news->appends(request()->query())->links() }}
                </div>
            @endif
        </div>

    </div>
</section>

{{-- ================= CTA SECTION PENUTUP ================= --}}
<section class="wrapper section-ocean-gradient text-white">
    <div class="container py-14 py-md-16 text-center position-relative z-2" data-aos="zoom-in">
        <span class="badge hero-glass-badge rounded-pill px-4 py-2 mb-3 fs-12 text-uppercase fw-semibold">
            Karier Global Dimulai Di Sini
        </span>
        <h2 class="display-4 fw-bold text-white mb-3">
            Siap Bergabung Bersama <span class="text-gradient-ocean">LPKS Balindo Paradiso?</span>
        </h2>
        <p class="lead fs-18 text-white opacity-90 mx-auto mb-6 news-detail-cta-desc">
            Dapatkan pelatihan profesional standar kapal pesiar dan hotel bintang 5 bersama instruktur berpengalaman.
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

<script>
(function () {
    const baseUrl = "{{ url('/news') }}";

    function updateCategoryUI(activeCategory) {
        const currentCat = activeCategory || '';
        document.querySelectorAll('.news-cat-btn').forEach(function (btn) {
            const btnCat = btn.getAttribute('data-category') || '';
            const isSelected = btnCat === currentCat;
            btn.classList.toggle('btn-modern-blue', isSelected);
            btn.classList.toggle('btn-soft-primary', !isSelected);
            btn.classList.toggle('text-primary', !isSelected);
        });
    }

    function showVisibleCards(wrapper) {
        if (!wrapper) return;
        wrapper.querySelectorAll('[data-aos]').forEach(function (el) {
            el.removeAttribute('data-aos-delay');
            el.classList.add('aos-init', 'aos-animate');
            el.style.opacity = '1';
            el.style.transform = 'none';
        });
        if (window.AOS && typeof window.AOS.refresh === 'function') {
            window.AOS.refresh();
        }
    }

    async function loadFilteredNews(targetUrl, activeCategory, searchQuery, pushHistory) {
        const resultsWrapper = document.getElementById('news-results-wrapper');
        const categoryInput = document.getElementById('news-category-input');

        if (!resultsWrapper) return;

        updateCategoryUI(activeCategory);
        if (categoryInput) categoryInput.value = activeCategory || '';

        resultsWrapper.style.transition = 'opacity 0.15s ease';
        resultsWrapper.style.opacity = '0.45';

        try {
            const response = await fetch(targetUrl, {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                }
            });

            if (!response.ok) {
                throw new Error('Response status: ' + response.status);
            }

            const htmlText = await response.text();
            const parsedDoc = new DOMParser().parseFromString(htmlText, 'text/html');
            const nextWrapper =
                parsedDoc.getElementById('news-results-wrapper') ||
                parsedDoc.getElementById('news-grid');

            if (nextWrapper) {
                if (nextWrapper.id === 'news-results-wrapper') {
                    resultsWrapper.innerHTML = nextWrapper.innerHTML;
                } else {
                    resultsWrapper.innerHTML = '';
                    resultsWrapper.appendChild(nextWrapper);
                }

                if (pushHistory) {
                    window.history.pushState(
                        { category: activeCategory || '', search: searchQuery || '' },
                        '',
                        targetUrl
                    );
                }

                showVisibleCards(resultsWrapper);
            }
        } catch (err) {
            console.error('Gagal memfilter berita:', err);
        } finally {
            resultsWrapper.style.opacity = '1';
        }
    }

    function handleNewsClick(e) {
        const catBtn = e.target.closest('.news-cat-btn');
        if (catBtn) {
            e.preventDefault();
            e.stopPropagation();
            if (typeof e.stopImmediatePropagation === 'function') {
                e.stopImmediatePropagation();
            }

            const category = catBtn.getAttribute('data-category') || '';
            const searchInput = document.getElementById('news-search-input');
            const searchVal = searchInput ? searchInput.value.trim() : '';

            const params = new URLSearchParams();
            if (category) params.set('category', category);
            if (searchVal) params.set('search', searchVal);

            const qs = params.toString();
            const urlToLoad = qs ? `${baseUrl}?${qs}` : baseUrl;

            loadFilteredNews(urlToLoad, category, searchVal, true);
            return false;
        }

        const pageLink = e.target.closest('#news-pagination a');
        if (pageLink && pageLink.href) {
            e.preventDefault();
            e.stopPropagation();
            if (typeof e.stopImmediatePropagation === 'function') {
                e.stopImmediatePropagation();
            }

            const urlObj = new URL(pageLink.href, window.location.origin);
            const cat = urlObj.searchParams.get('category') || '';
            const searchVal = urlObj.searchParams.get('search') || '';
            loadFilteredNews(pageLink.href, cat, searchVal, true);
            return false;
        }
    }

    window.addEventListener('click', handleNewsClick, true);
    document.addEventListener('click', handleNewsClick, true);

    const searchForm = document.getElementById('news-search-form');
    if (searchForm) {
        searchForm.addEventListener('submit', function (e) {
            e.preventDefault();
            e.stopPropagation();

            const categoryInput = document.getElementById('news-category-input');
            const searchInput = document.getElementById('news-search-input');
            const category = categoryInput ? categoryInput.value : '';
            const searchVal = searchInput ? searchInput.value.trim() : '';

            const params = new URLSearchParams();
            if (category) params.set('category', category);
            if (searchVal) params.set('search', searchVal);

            const qs = params.toString();
            const urlToLoad = qs ? `${baseUrl}?${qs}` : baseUrl;

            loadFilteredNews(urlToLoad, category, searchVal, true);
        }, true);
    }

    window.addEventListener('popstate', function () {
        const params = new URLSearchParams(window.location.search);
        const cat = params.get('category') || '';
        const q = params.get('search') || '';
        const searchInput = document.getElementById('news-search-input');
        if (searchInput) searchInput.value = q;
        loadFilteredNews(window.location.href, cat, q, false);
    });
})();
</script>

@endsection