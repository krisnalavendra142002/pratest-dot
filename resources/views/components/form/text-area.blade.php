@if ($label !== false)
    @php
    $divclose = '</div>';
    $optional = ($optional) ? '' : ' <span class="text-danger set-tooltip" title="Wajib Diisi">*</span>';
    @endphp

    <div class="form-group">
        <label>{{ $label }}{!! $optional !!}</label>
@endif

<textarea {{ $attributes->merge(['class' => 'form-control', 'placeholder' => '.....']) }}>{{ $old }}</textarea>

@if (!empty($info))
    <small class="text-muted">{{ $info }}</small>
@endif

{!! @$divclose !!}