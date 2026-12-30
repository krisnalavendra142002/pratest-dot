@if ($label !== false)
    @php
    $divclose = '</div>';
    $optional = ($optional) ? '' : ' <span class="text-danger set-tooltip" title="Wajib Diisi">*</span>';
    @endphp

    <div class="form-group">
        <label>{!! $label . $optional !!}</label>
@endif

@if ($addon_position == 'left')
    <div class="input-group">
        <span class="input-group-text">{!! $addon !!}</span>
        <input type="text" value="{{ $old }}" {{ $attributes->merge(['class' => 'form-control ' . $mask . '-mask', 'placeholder' => '.....', 'autocomplete' => 'off']) }}>
    </div>
@elseif ($addon_position == 'right')
    <div class="input-group">
        <input type="text" value="{{ $old }}" {{ $attributes->merge(['class' => 'form-control ' . $mask . '-mask', 'placeholder' => '.....', 'autocomplete' => 'off']) }}>
        <span class="input-group-text">{!! $addon !!}</span>
    </div>
@else
    <input type="text" value="{{ $old }}" {{ $attributes->merge(['class' => 'form-control ' . $mask . '-mask', 'placeholder' => '.....', 'autocomplete' => 'off']) }}>
@endif

@if (!empty($info))
    <small class="text-muted">{{ $info }}</small>
@endif

{!! @$divclose !!}

@push('scripts')
    @once
    <script src="{{ asset('vendors/input-mask/inputmask.js') }}"></script>
    <script src="{{ asset('vendors/input-mask/jquery.inputmask.js') }}"></script>
    <script src="{{ asset('vendors/input-mask/inputmask.numeric.extensions.js') }}"></script>
    <script src="{{ asset('vendors/input-mask/inputmask.extensions.js') }}"></script>
    @endonce
@endpush
