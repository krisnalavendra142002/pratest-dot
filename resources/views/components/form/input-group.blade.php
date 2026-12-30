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
        <input type="{{ $type }}" value="{{ $old }}"
            {{ $attributes->merge(['class' => 'form-control', 'placeholder' => '.....', 'autocomplete' => 'off']) }}>
    </div>

@elseif ($addon_position == 'right')
    <div class="input-group">
        <input type="{{ $type }}" value="{{ $old }}"
            {{ $attributes->merge(['class' => 'form-control', 'placeholder' => '.....', 'autocomplete' => 'off']) }}>
        <span class="input-group-text">{!! $addon !!}</span>
    </div>

@else
    <div class="input-group">
        <span class="input-group-text">{!! $addon !!}</span>
        <input type="{{ $type }}" value="{{ $old }}"
            {{ $attributes->merge(['class' => 'form-control', 'placeholder' => '.....', 'autocomplete' => 'off']) }}>
        <span class="input-group-text">{!! $addon_end !!}</span>
    </div>
@endif

@if (!empty($info))
    <small class="text-muted">{{ $info }}</small>
@endif

{!! @$divclose !!}
