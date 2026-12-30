<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Login - {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&family=Inter:wght@400;500;600;700&display=swap">

    <link rel="stylesheet" href="{{ asset('vendors/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/sweetalert/sweetalert2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/util.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">

    @stack('styles')

    <script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
    <script>
        const label_search = "{{ __('label.search') }}"
        const label_edit = "{{ __('button.edit') }}"
        const label_delete = "{{ __('button.delete') }}"
        const label_success = "{{ strtoupper(__('label.success')) }}"
        const label_failed = "{{ strtoupper(__('label.failed')) }}"
        const label_info = "{{ strtoupper(__('label.info')) }}"
        const label_confirmation = "{{ strtoupper(__('label.confirmation')) }}"
        const label_yes = "{{ strtoupper(__('button.yes')) }}"
        const label_cancel = "{{ strtoupper(__('button.cancel')) }}"
        const label_choose = "{{ __('label.choose') }}"
        const label_nodata = "{{ __('string.no_data_available') }}"
        const string_confirm_delete = "{{ __('string.confirm_delete') }}"
    </script>
</head>

<body>
    <div class="auth-page">
        <aside class="auth-visual">
            <div class="auth-visual-slideshow">
                @php
                    $authSlides = [
                        'family-using-smartphone-browsing-internet-together-at-home-on-weekend.jpg',
                        'young-asian-spouses-relaxing-using-digital-tablet-browsing-internet-indoors.jpg',
                        'cheerful-asian-couple-using-digital-tablet-browsing-internet-at-home.jpg',
                    ];
                @endphp
                @foreach ($authSlides as $slide)
                    <div class="auth-visual-slide {{ $loop->first ? 'is-active' : '' }}"
                        style="background-image: url('{{ asset('frontend/img/' . $slide) }}');"></div>
                @endforeach
            </div>
            <div class="auth-visual-overlay"></div>

            <div class="auth-visual-body">
                <a href="{{ route('base') }}" class="auth-visual-brand text-decoration-none d-inline-flex align-items-center gap-2 text-white">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-3"
                        style="width: 42px; height: 42px; background: rgba(255,255,255,0.18); font-size: 20px;">
                        <i class="fas fa-boxes-stacked"></i>
                    </span>
                    <span class="fs-4 fw-bold">{{ config('app.name') }}</span>
                </a>

                <div class="auth-visual-content">
                    <h1 class="auth-visual-title">
                        Kelola Produk <span class="dynamic-wrapper" id="auth-dynamic-wrapper"><span
                                class="dynamic-text" id="auth-dynamic-text">Cepat</span></span>,
                        Dalam Satu Dashboard Terpadu
                    </h1>
                    <p class="auth-visual-text">
                        Atur kategori produk, stok, harga, dan data katalog secara terstruktur, cepat, dan mudah digunakan.
                    </p>

                    <ul class="auth-visual-points">
                        <li><i class="fas fa-bolt"></i> Server-Side DataTables</li>
                        <li><i class="fas fa-layer-group"></i> Relasi Kategori &amp; Produk</li>
                        <li><i class="fas fa-shield-halved"></i> Encrypted Route Binding</li>
                    </ul>
                </div>

                <p class="auth-visual-footer">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            </div>
        </aside>

        <main class="auth-panel">
            @yield('content')
        </main>
    </div>

    <script src="{{ asset('vendors/js/vendor.bundle.base.js') }}"></script>
    <script src="{{ asset('vendors/sweetalert/sweetalert2.all.min.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>

    <script>
        $(document).ready(function() {
            const words = ['Cepat', 'Rapi', 'Akurat'];
            const wrapper = $('#auth-dynamic-wrapper');
            const text = $('#auth-dynamic-text');
            let wordIndex = 0;

            function showWord() {
                text.text(words[wordIndex]);
                wrapper.css('width', 'auto');

                const width = text.outerWidth();

                wrapper.css('width', 0).animate({ width: width }, 800, 'linear', function() {
                    setTimeout(function() {
                        wrapper.animate({ width: 0 }, 600, 'linear', function() {
                            wordIndex = (wordIndex + 1) % words.length;
                            showWord();
                        });
                    }, 1600);
                });
            }

            showWord();

            const slides = $('.auth-visual-slide');
            let slideIndex = 0;

            if (slides.length > 1) {
                setInterval(function() {
                    slides.eq(slideIndex).removeClass('is-active');
                    slideIndex = (slideIndex + 1) % slides.length;
                    slides.eq(slideIndex).addClass('is-active');
                }, 5000);
            }
        });
    </script>

    @if (session()->has('success'))
        <script>
            $(document).ready(function() {
                setNotifSuccess("{{ session()->get('success') }}", false)
            })
        </script>
    @endif

    @if (session()->has('error'))
        <script>
            $(document).ready(function() {
                setNotifInfo("{{ session()->get('error') }}", false)
            })
        </script>
    @endif

    @stack('scripts')
</body>

</html>
