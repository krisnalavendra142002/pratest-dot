<div class="page-header d-md-flex justify-content-between">
    <div>
        @if(!empty($action) && !empty($breadcrumbs))
            <div class="mb-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        @foreach ($breadcrumbs as $crumb)
                            @if ($loop->last || empty($crumb['url']))
                                <li class="breadcrumb-item active" aria-current="page">{{ $crumb['label'] }}</li>
                            @else
                                <li class="breadcrumb-item">
                                    <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a>
                                </li>
                            @endif
                        @endforeach
                    </ol>
                </nav>
            </div>
        @endif

        <h4 class="card-title mb-2 font-weight-bold">
            <i class="{{ $icon }}"></i> &nbsp;{{ $label }}
        </h4>
    </div>

    {{-- Slot dipakai untuk tombol tambahan di samping tombol tambah data --}}
    @if (!empty($createRoute) || $slot->isNotEmpty())
        <div class="mt-2 d-flex flex-wrap align-items-center gap-2">
            {{ $slot }}

            @if (!empty($createRoute))
                <a href="{{ $createRoute }}" class="btn btn-primary ml-0 ml-md-2 mt-2 mt-md-0">
                    <i class="fa-solid fa-plus me-2"></i>{{ __('button.create') }}
                </a>
            @endif
        </div>
    @endif
</div>
