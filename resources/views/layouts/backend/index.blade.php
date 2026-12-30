<!DOCTYPE html>
<html
  lang="id"
  class="light-style layout-menu-fixed"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="{{ asset('') }}/"
  data-template="vertical-menu-template-free"
>
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
    />

    <title>@yield('title') - {{ config('app.name') }}</title>

    <meta name="description" content="" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Icons -->
    <link href="{{ asset('vendors/mdicons/css/materialdesignicons.min.css') }}" rel="stylesheet">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet"
    />

    <!-- Core Styles -->
    <link rel="stylesheet" href="{{ asset('vendors/fonts/boxicons.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('vendors/sweetalert/sweetalert2.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('vendors/tabler-icons/tabler-icons.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('vendors/fontawesome/css/all.min.css') }}" type="text/css">
    <link rel="stylesheet" href="{{ asset('vendors/css/core.css') }}" type="text/css" />
    <link rel="stylesheet" href="{{ asset('vendors/css/theme-default.css') }}" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('vendors/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/demo.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/app.css') }}" type="text/css">

    @stack('styles')

    <script src="{{ asset('vendors/js/helpers.js') }}"></script>
    <script src="{{ asset('js/config.js') }}"></script>

    <script>
    const label_search = "{{ __('label.search') }}"
    const label_edit = "{{ __('button.edit') }}"
    const label_delete = "{{ __('button.delete') }}"
    const label_show = "{{ __('button.show') }}"
    const label_success = "{{ strtoupper(__('label.success')) }}"
    const label_failed = "{{ strtoupper(__('label.failed')) }}"
    const label_info = "{{ strtoupper(__('label.info')) }}"
    const label_confirmation = "{{ strtoupper(__('label.confirmation')) }}"
    const label_yes = "{{ __('button.yes') }}"
    const label_cancel = "{{ __('button.cancel') }}"
    const label_choose = "{{ __('label.choose') }}"
    const label_nodata = "{{ __('string.no_data_available') }}"
    const string_confirm_delete = "{{ __('string.confirm_delete') }}"
    @php
    $jsMonthLong = [__('label.january'), __('label.february'), __('label.march'), __('label.april'), __('label.may'), __('label.june'), __('label.july'), __('label.august'), __('label.september'), __('label.october'), __('label.november'), __('label.december')];
    $jsMonthShort = [__('label.jan'), __('label.feb'), __('label.mar'), __('label.apr'), __('label.may'), __('label.jun'), __('label.jul'), __('label.aug'), __('label.sep'), __('label.oct'), __('label.nov'), __('label.dec')];
    $jsDayLong = [__('label.monday'), __('label.tuesday'), __('label.wednesday'), __('label.thursday'), __('label.friday'), __('label.saturday'), __('label.sunday')];
    $jsDayShort = [__('label.mon'), __('label.tue'), __('label.wed'), __('label.thu'), __('label.fri'), __('label.sat'), __('label.sun')];
    @endphp
    const month_mmmm = @json($jsMonthLong);
    const month_mmm = @json($jsMonthShort);
    const day_dddd = @json($jsDayLong);
    const day_ddd = @json($jsDayShort);

    const datatable_dom = "<'row'<'col-5 col-sm-5'l><'col-7 col-sm-7'f>><'row'<'col-12'tr>><'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>";
    const datatable_length = [[10, 25, 50, 100], [10, 25, 50, 100]];
    const datatable_language = {
      search: "",
      searchPlaceholder: "Search...",
      lengthMenu: "_MENU_ Data",
      info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
      infoEmpty: "Tidak ada data",
      infoFiltered: "(disaring dari _MAX_ total data)",
    };
    </script>
  </head>

  <body>
    <div class="layout-wrapper layout-content-navbar">
        @php
        $route = Str::of(Route::currentRouteName() ?? '')->explode('.');
        $controller = $route->get(0);
        $action = $route->get(1);
        $user = Auth::user();
        @endphp
      <div class="layout-container">
        <!-- Menu -->
        @include('layouts.backend.sidebar')
        <!-- / Menu -->

        <!-- Layout container -->
        <div class="layout-page">
          <!-- Navbar -->
          @include('layouts.backend.header')
          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->
            <div class="container-xxl flex-grow-1 container-p-y">
                @yield('content')
            </div>
            <!-- / Content -->

            <!-- Footer -->
            @include('layouts.backend.footer')
            <!-- / Footer -->

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
      </div>

      <!-- Overlay -->
      <div class="layout-overlay layout-menu-toggle"></div>
    </div>

    <script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('vendors/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('vendors/js/bootstrap.js') }}"></script>
    <script src="{{ asset('vendors/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('vendors/sweetalert/sweetalert2.all.min.js') }}"></script>
    <script src="{{ asset('vendors/js/menu.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>

    @if(session()->has('success'))
    <script>
        $(document).ready(function() {
            setNotifSuccess(@json(session()->get('success')), false)
        })
    </script>
    @endif

    @if(session()->has('error'))
    <script>
        $(document).ready(function() {
            setNotifInfo(@json(session()->get('error')), false)
        })
    </script>
    @endif

    @stack('scripts')
  </body>
</html>
