@if ($label !== false)
    @php
    $divclose = '</div>';
    $optional = ($optional) ? '' : ' <span class="text-danger set-tooltip" title="Wajib Diisi">*</span>';
    @endphp

    <div class="form-group">
        <label>{!! $label . $optional !!}</label>
@endif

<div class="input-group input-group-password">
    <span class="input-group-text">{!! $addon !!}</span>
    <input type="password" value="{{ $old }}"
        {{ $attributes->merge(['class' => 'form-control', 'placeholder' => '.....', 'autocomplete' => 'new-password']) }}>
    <button type="button" class="input-group-text btn-toggle-password" tabindex="-1"
        title="{{ __('label.show_password') }}"
        data-label-show="{{ __('label.show_password') }}"
        data-label-hide="{{ __('label.hide_password') }}">
        <i class="ti ti-eye"></i>
    </button>
</div>

@if (!empty($info))
    <small class="text-muted">{{ $info }}</small>
@endif

{!! @$divclose !!}
