<div class="empty-state">
    <div class="empty-state-icon">
        <i class="{{ $icon }}"></i>
    </div>
    <p class="empty-state-title">No Data Available</p>
    <p class="empty-state-desc">{{ $description }}</p>

    @if (!empty($actionRoute))
        <a href="{{ $actionRoute }}" class="{{ $actionClass }}">
            <i class="{{ $actionIcon }} me-2"></i>{{ __($actionLabel) }}
        </a>
    @endif
</div>