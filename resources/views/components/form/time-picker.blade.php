@if ($label !== false)
    @php
    $divclose = '</div>';
    $optional = ($optional) ? '' : ' <span class="text-danger set-tooltip" title="Wajib Diisi">*</span>';
    @endphp

    <div class="form-group">
        <label>{!! $label !!}{!! $optional !!}</label>
@endif

<div class="input-group">
    <div class="input-group-prepend">
        <span class="input-group-text">
            <small><i class="fas fa-clock"></i></small>
        </span>
    </div>
    <input type="text" value="{{ $old }}" {{ $attributes->merge(['class' => 'form-control timepicker', 'placeholder' => '.....', 'autocomplete' => 'off']) }}>
</div>

@if (!empty($info))
    <small class="text-muted">{{ $info }}</small>
@endif

{!! @$divclose !!}

@push('styles')
    @once
    <link rel="stylesheet" href="{{ asset('themes/gogi/vendors/clockpicker/bootstrap-clockpicker.min.css') }}">
    @endonce
@endpush

@push('scripts')
    @once
    <script src="{{ asset('themes/gogi/vendors/clockpicker/bootstrap-clockpicker.min.js') }}"></script>
    @endonce

    <script>
    setTimePicker()
    </script>
@endpush
