@if ($label !== false)
    @php
    $divclose = '</div>';
    $optional = ($optional) ? '' : ' <span class="text-danger set-tooltip" title="Wajib Diisi">*</span>';
    @endphp

    <div class="form-group">
        <label>{!! $label !!}{!! $optional !!}</label>
@endif

@if ($picker_type == 'date' or $picker_type == 'year')
    <div class="input-group">
        <span class="input-group-text">
            <i class="bx bx-calendar"></i>
        </span>

        <input
            type="text"
            value="{{ $old }}"
            {{ $attributes->merge([
                'class' => 'form-control ' . $picker_type . 'picker',
                'placeholder' => '.....',
                'autocomplete' => 'off'
            ]) }}>
    </div>
@else
    <input type="hidden" id="{{ $id_start }}" name="{{ $name_start }}" value="{{ $old_start }}">
    <input type="hidden" id="{{ $id_end }}" name="{{ $name_end }}" value="{{ $old_end }}">

    <div class="input-group">
        <span class="input-group-text">
            <i class="fas fa-calendar-day"></i>
        </span>
        <input type="text"
            value="{{ $old }}"
            class="form-control daterangespicker"
            placeholder="....."
            autocomplete="off">
    </div>
@endif

@if (!empty($info))
    <small class="text-muted">{{ $info }}</small>
@endif

{!! @$divclose !!}

@push('styles')
    @once
    <link rel="stylesheet" href="{{ asset('vendors/datepicker/daterangepicker.css') }}">
    @endonce
@endpush

@push('scripts')
    @once
    <script src="{{ asset('vendors/datepicker/daterangepicker.js') }}"></script>
    @endonce

    @if ($picker_type == 'date')
        <script>
        setDatePicker()
        </script>
    @elseif ($picker_type == 'date-range')
        <script>
        setDateRangePicker("#{{ $id_start }}", "#{{ $id_end }}")
        $(".daterangespicker").data("daterangepicker").setStartDate("{{ $old_start ? date('d-m-Y', strtotime($old_start)) : date('01-m-Y') }}");
        $(".daterangespicker").data("daterangepicker").setEndDate("{{ $old_end ? date('d-m-Y', strtotime($old_end)) : date('t-m-Y') }}");

        </script>
    @elseif ($picker_type == 'year')
        <script>
        setYearPicker()
        </script>
    @else
        <script>
        setYearRangePicker("#{{ $id_start }}", "#{{ $id_end }}")
        </script>
    @endif
@endpush
