@if ($label !== false)
    @php
    $divclose = '</div>';
    $optional = ($optional) ? '' : ' <span class="text-danger set-tooltip" title="Wajib Diisi">*</span>';
    @endphp

    <div class="form-group">
        <label>{!! $label !!}{!! $optional !!}</label>
@endif

<div class="form-box d-flex flex-column">
    @foreach($option as $value => $label)
        @php
        if ($value == $old)
            $selected = ' checked';
        else
            $selected = ($value == 1) ? ' checked' : '';
        @endphp

        <div class="mb-1">
            <input
                type="radio"
                id="{{ $attributes->get('name') . '-' . $value }}"
                class="custom-control-input"
                value="{{ $value }}"
                {{ $attributes }}{{ $selected }}
            >

            <label
                class="custom-control-label"
                for="{{ $attributes->get('name') . '-' . $value }}"
            >
                {{ $label }}
            </label>
        </div>
    @endforeach
</div>

@if (!empty($info))
    <small class="text-muted">{{ $info }}</small>
@endif

{!! @$divclose !!}
