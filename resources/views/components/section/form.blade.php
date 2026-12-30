<div {{ $attributes->merge(['class' => $mt . ' ' . $mb . ' text-' . $color]) }}>
    <span class="pb-2 form-section">
        @if (!empty($icon))
            <i class="{{ $icon }}"></i>&nbsp;
        @endif

        <b>{{ $label }}</b>
    </span>
</div>
