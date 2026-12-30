@if ($label !== false)
    @php
    $divclose = '</div>';
    $optional = ($optional) ? '' : ' <span class="text-danger set-tooltip" title="Wajib Diisi">*</span>';
    @endphp

    <div class="form-group">
        <label>{!! $label . $optional !!}</label>
@endif

@if ($button_position == 'left')
    <div class="input-group">
        <div class="input-group-prepend">
            <button type="{{ $button_type }}" id="{{ $button_id }}" class="{{ $button_class }}">
                {!! $button_label !!}
            </button>
        </div>
        <input type="text" value="{{ $old }}" {{ $attributes->merge(['class' => 'form-control', 'placeholder' => '.....', 'autocomplete' => 'off']) }}>
    </div>
@else
    <div class="input-group">
        <input type="text" value="{{ $old }}" {{ $attributes->merge(['class' => 'form-control', 'placeholder' => '.....', 'autocomplete' => 'off']) }}>
        <div class="input-group-append">
            <button type="{{ $button_type }}" id="{{ $button_id }}" class="{{ $button_class }}">
                {!! $button_label !!}
            </button>
        </div>
    </div>
@endif

@if (!empty($info))
    <small class="text-muted">{{ $info }}</small>
@endif

{!! @$divclose !!}