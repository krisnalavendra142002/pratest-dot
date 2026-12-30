@if ($label !== false)
    @php
    $divclose = '</div>';
    $optional = ($optional) ? '' : ' <span class="text-danger set-tooltip" title="Wajib Diisi">*</span>';
    @endphp

    <div class="form-group">
        <label>{!! $label !!}{!! $optional !!}</label>
@endif

<div class="form-box d-flex gap-4">
@foreach($option as $value => $label)
    @php
        $selected = ($value == $old) ? 'checked' : '';
    @endphp

    <div class="form-check">
        <input
            type="radio"
            id="{{ $attributes->get('name') . '-' . $value }}"
            class="form-check-input"
            value="{{ $value }}"
            {{ $attributes }}
            {{ $selected }}
        >
        <label class="form-check-label" for="{{ $attributes->get('name') . '-' . $value }}">
            {{ $label }}
        </label>
    </div>
@endforeach
</div>


@if (!empty($info))
    <small class="text-muted">{{ $info }}</small>
@endif

{!! @$divclose !!}
