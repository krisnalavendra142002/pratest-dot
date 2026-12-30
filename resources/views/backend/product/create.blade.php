@extends('layouts.backend.index')

@section('title', $title)
@section('content')
<div class="card card-page">
    <div class="card-header">
        <x-section.page
            :label="'Tambah ' . $title"
            :icon="$icon"
            :breadcrumbs="[
                ['label' => __('label.dashboard'), 'url' => route('dashboard.index')],
                ['label' => $title, 'url' => route('product.index')],
                ['label' => __('button.create')],
            ]"
            action="create"
        />
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route('product.store') }}" class="form-block">
            @csrf

            <div class="row g-3">
                <div class="col-md-4">
                    <x-form.select
                        id="category_id"
                        name="category_id"
                        :label="__('label.category')"
                        :placeholder="__('label.select_choose')"
                        :option="$categories"
                        :old="old('category_id')"
                    />
                </div>

                <div class="col-md-4">
                    <x-form.input-group
                        name="sku"
                        :label="__('label.sku')"
                        :old="old('sku')"
                        placeholder="Contoh: ELK-0001"
                        addon="<i class='ti ti-barcode'></i>"
                    />
                </div>

                <div class="col-md-4">
                    <x-form.input-group
                        name="name"
                        :label="__('label.name') . ' ' . __('label.product')"
                        :old="old('name')"
                        placeholder="Contoh: Laptop Kerja 14 Inch"
                        addon="<i class='ti ti-package'></i>"
                    />
                </div>

                <div class="col-md-4">
                    <x-form.input-group-mask
                        name="price"
                        :label="__('label.price')"
                        mask="nominal"
                        :old="old('price', 0)"
                        addon="Rp"
                    />
                </div>

                <div class="col-md-4">
                    <x-form.input-group
                        name="stock"
                        type="number"
                        min="0"
                        :label="__('label.stock')"
                        :old="old('stock', 0)"
                        addon="<i class='ti ti-stack-2'></i>"
                    />
                </div>

                <div class="col-md-4">
                    <x-form.radio
                        name="status"
                        :label="__('label.status')"
                        :option="Common::option('status_active')"
                        :old="old('status', 1)"
                    />
                </div>

                <div class="col-12">
                    <x-form.text-area
                        name="description"
                        :label="__('label.description')"
                        :old="old('description')"
                        :optional="true"
                        rows="3"
                        placeholder="Tuliskan deskripsi atau spesifikasi produk..."
                    />
                </div>
            </div>

            <x-form.button-submit :cancel-route="route('product.index')" />
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const error = @json($errors->first());

$(document).ready(function() {
    if (error) {
        setNotifInfo(error)
    }

    setSelect2()
    $(".nominal-mask").inputmask({alias: "nominal"})
})
</script>
@endpush
