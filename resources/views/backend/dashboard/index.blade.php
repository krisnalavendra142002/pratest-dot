@extends('layouts.backend.index')

@section('title', $title)
@section('content')
<div class="card card-page px-3">

    <!-- HERO: RINGKASAN UTAMA -->
    <div class="row g-3 mt-3 px-3">
        <div class="col-lg-6">
            <div class="dash-hero-card is-balance h-100">
                <span class="dash-hero-decor dash-hero-decor-1"></span>
                <span class="dash-hero-decor dash-hero-decor-2"></span>

                <div class="dash-hero-label">
                    <span class="dash-hero-icon-badge"><i class="ti ti-wallet"></i></span>
                    {{ __('label.inventory_value') }}
                </div>

                <div class="dash-hero-value">{{ Common::moneyFormat($inventoryValue) }}</div>
                <div class="dash-hero-sub">Akumulasi nilai harga &times; stok seluruh produk</div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="dash-hero-card is-unpaid h-100">
                <span class="dash-hero-decor dash-hero-decor-1"></span>
                <span class="dash-hero-decor dash-hero-decor-2"></span>

                <div class="dash-hero-label">
                    <span class="dash-hero-icon-badge"><i class="ti ti-package"></i></span>
                    Ringkasan Katalog
                </div>

                <div class="row g-2">
                    <div class="col-6 dash-hero-split">
                        <div class="dash-hero-value dash-hero-value-sm">{{ number_format($totalProducts, 0, ',', '.') }}</div>
                        <div class="dash-hero-sub">{{ __('label.total_product') }} ({{ $activeProducts }} aktif)</div>
                    </div>

                    <div class="col-6">
                        <div class="dash-hero-value dash-hero-value-sm">{{ number_format($totalCategories, 0, ',', '.') }}</div>
                        <div class="dash-hero-sub">{{ __('label.total_category') }} ({{ $activeCategories }} aktif)</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- COUNTER -->
    <div class="row g-3 mt-1 px-3 py-3">
        <div class="col-md-4 d-flex">
            <div class="dash-stat-card w-100 h-100">
                <div class="d-flex align-items-center">
                    <span class="dash-stat-icon bg-primary-soft me-3">
                        <i class="ti ti-category"></i>
                    </span>
                    <div>
                        <div class="dash-stat-label">{{ __('label.total_category') }}</div>
                        <div class="dash-stat-value">{{ number_format($activeCategories, 0, ',', '.') }} <small class="fs-6 text-muted">Aktif</small></div>
                    </div>
                </div>

                <div class="dash-stat-footer">
                    <i class="ti ti-info-circle me-1"></i>
                    Dari total {{ $totalCategories }} kategori terdaftar
                </div>
            </div>
        </div>

        <div class="col-md-4 d-flex">
            <div class="dash-stat-card w-100 h-100">
                <div class="d-flex align-items-center">
                    <span class="dash-stat-icon bg-success-soft me-3">
                        <i class="ti ti-package"></i>
                    </span>
                    <div>
                        <div class="dash-stat-label">{{ __('label.total_product') }}</div>
                        <div class="dash-stat-value">{{ number_format($activeProducts, 0, ',', '.') }} <small class="fs-6 text-muted">Aktif</small></div>
                    </div>
                </div>

                <div class="dash-stat-footer">
                    <i class="ti ti-info-circle me-1"></i>
                    Dari total {{ $totalProducts }} produk terdaftar
                </div>
            </div>
        </div>

        <div class="col-md-4 d-flex">
            <div class="dash-stat-card w-100 h-100">
                <div class="d-flex align-items-center">
                    <span class="dash-stat-icon bg-danger-soft me-3">
                        <i class="ti ti-alert-triangle"></i>
                    </span>
                    <div>
                        <div class="dash-stat-label">{{ __('label.low_stock') }}</div>
                        <div class="dash-stat-value">{{ number_format($lowStockProducts, 0, ',', '.') }}</div>
                    </div>
                </div>

                <div class="dash-stat-footer">
                    <i class="ti ti-info-circle me-1"></i>
                    Produk dengan stok &le; 10 unit
                </div>
            </div>
        </div>
    </div>

    <!-- DATA RINGKASAN -->
    <div class="row g-3 px-3 pb-4">
        <div class="col-lg-5">
            <div class="card border shadow-none h-100">
                <div class="card-header d-flex justify-content-between align-items-center py-3">
                    <h6 class="mb-0 fw-bold">
                        <i class="ti ti-category me-1 text-primary"></i>{{ __('label.category_summary') }}
                    </h6>
                    <a href="{{ route('product-category.index') }}" class="btn btn-sm btn-outline-primary">
                        Lihat Semua
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('label.category') }}</th>
                                <th class="text-center">{{ __('label.product_count') }}</th>
                                <th class="text-center">{{ __('label.status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($categorySummary as $category)
                                <tr>
                                    <td class="fw-semibold">{{ $category->name }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-label-primary">{{ $category->products_count }}</span>
                                    </td>
                                    <td class="text-center">{!! $category->status_badge !!}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">
                                        {{ __('string.no_data_available') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border shadow-none h-100">
                <div class="card-header d-flex justify-content-between align-items-center py-3">
                    <h6 class="mb-0 fw-bold">
                        <i class="ti ti-package me-1 text-primary"></i>{{ __('label.latest_products') }}
                    </h6>
                    <a href="{{ route('product.index') }}" class="btn btn-sm btn-outline-primary">
                        Lihat Semua
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('label.product') }}</th>
                                <th>{{ __('label.category') }}</th>
                                <th class="text-end">{{ __('label.price') }}</th>
                                <th class="text-center">{{ __('label.stock') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($latestProducts as $product)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $product->name }}</div>
                                        <small class="text-muted">{{ $product->sku }}</small>
                                    </td>
                                    <td>{{ $product->category?->name ?? '-' }}</td>
                                    <td class="text-end">{{ Common::moneyFormat($product->price) }}</td>
                                    <td class="text-center">{!! $product->stock_badge !!}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        {{ __('string.no_data_available') }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
/* -------------------------------------------------------------- hero */

.dash-hero-card {
    position: relative;
    overflow: hidden;
    border-radius: 16px;
    padding: 24px;
    color: #fff;
}

.dash-hero-card.is-balance {
    background-image: linear-gradient(140deg, #29A9E0 0%, #0071BA 100%);
}

.dash-hero-card.is-unpaid {
    background-image: linear-gradient(140deg, #FA8D25 0%, #E4572E 100%);
}

.dash-hero-decor {
    position: absolute;
    border-radius: 50%;
    background: rgba(255, 255, 255, .1);
    pointer-events: none;
}

.dash-hero-decor-1 {
    width: 160px;
    height: 160px;
    top: -70px;
    right: -40px;
}

.dash-hero-decor-2 {
    width: 90px;
    height: 90px;
    bottom: -35px;
    right: 60px;
}

.dash-hero-label {
    position: relative;
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 18px;
}

.dash-hero-icon-badge {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background: rgba(255, 255, 255, .18);
    font-size: 16px;
}

.dash-hero-value {
    position: relative;
    font-size: 28px;
    font-weight: 700;
    line-height: 1.2;
}

.dash-hero-value-sm {
    font-size: 22px;
}

.dash-hero-sub {
    position: relative;
    font-size: 12.5px;
    opacity: .85;
    margin-top: 4px;
}

.dash-hero-split {
    border-right: 1px solid rgba(255, 255, 255, .25);
}

/* -------------------------------------------------------------- stat card */

.dash-stat-card {
    border: 1px solid #edf0f5;
    border-radius: 14px;
    background: #fff;
    padding: 20px;
}

.dash-stat-icon {
    display: flex;
    flex: 0 0 auto;
    align-items: center;
    justify-content: center;
    width: 48px;
    height: 48px;
    border-radius: 12px;
    font-size: 20px;
}

.bg-primary-soft { background: rgba(0, 113, 186, .1); color: #0071BA; }
.bg-danger-soft { background: rgba(228, 87, 46, .1); color: #E4572E; }
.bg-success-soft { background: rgba(28, 163, 111, .1); color: #1CA36F; }
.bg-info-soft { background: rgba(41, 169, 224, .12); color: #29A9E0; }
.bg-warning-soft { background: rgba(250, 141, 37, .12); color: #FA8D25; }

.dash-stat-label {
    font-size: 12.5px;
    color: #8a93a6;
}

.dash-stat-value {
    font-size: 22px;
    font-weight: 700;
    color: #25324a;
}

.dash-stat-footer {
    margin-top: 16px;
    padding-top: 12px;
    border-top: 1px dashed #e7eaf0;
    font-size: 12.5px;
    color: #8a93a6;
}

.dash-stat-split {
    border-right: 1px solid #e7eaf0;
}
</style>
@endpush
