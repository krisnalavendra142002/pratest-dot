<div class="form-group">
    <label class="form-check-label">
        <input type="checkbox" class="form-check-input"{{ $attributes }}{{ ($attributes->get('value') == $old) ? ' checked' : '' }}>
        &nbsp;{!! $label !!}
        <i class="input-helper"></i>
    </label>
</div>