@php
$set_dashboard = ($controller === 'dashboard') ? 'active' : '';
$set_category = ($controller === 'product-category') ? 'active' : '';
$set_product = ($controller === 'product') ? 'active' : '';
@endphp

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="{{ route('dashboard.index') }}" class="app-brand-link text-decoration-none d-flex align-items-center gap-2">
            <span class="app-brand-logo demo d-inline-flex align-items-center justify-content-center rounded-3 text-white"
                style="width: 34px; height: 34px; background: rgba(255,255,255,0.18);">
                <i class="ti ti-packages" style="font-size: 20px;"></i>
            </span>
            <span class="app-brand-text demo menu-text fw-bold text-white ms-1" style="font-size: 1.05rem;">
                {{ config('app.name') }}
            </span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>

    <ul class="menu-inner py-1">
        <li class="menu-item {{ $set_dashboard }}">
            <a href="{{ route('dashboard.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-chart-donut-filled me-3"></i>
                <div>{{ __('label.dashboard') }}</div>
            </a>
        </li>

        <li class="menu-header small text-uppercase">
            <span class="menu-header-text">{{ strtoupper(__('label.master_data')) }}</span>
        </li>

        <li class="menu-item {{ $set_category }}">
            <a href="{{ route('product-category.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-category me-3"></i>
                <div>{{ __('label.product_category') }}</div>
            </a>
        </li>

        <li class="menu-item {{ $set_product }}">
            <a href="{{ route('product.index') }}" class="menu-link">
                <i class="menu-icon tf-icons ti ti-package me-3"></i>
                <div>{{ __('label.product') }}</div>
            </a>
        </li>
    </ul>
</aside>
