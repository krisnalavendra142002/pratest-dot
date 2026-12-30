@extends('layouts.backend.index')

@section('title', $title)
@section('content')
<div class="card card-page">
    <div class="card-header">
        <x-section.page
            :label="'Ubah ' . $title"
            :icon="$icon"
            :breadcrumbs="[
                ['label' => __('label.dashboard'), 'url' => route('dashboard.index')],
                ['label' => $title, 'url' => route('product-category.index')],
                ['label' => __('button.edit')],
            ]"
            action="edit"
        />
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route('product-category.update', $category->encrypted_id) }}" class="form-block">
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-6">
                    <x-form.input-group
                        name="name"
                        :label="__('label.name') . ' ' . __('label.category')"
                        :old="old('name', $category->name)"
                        placeholder="Contoh: Elektronik"
                        addon="<i class='ti ti-category'></i>"
                    />
                </div>

                <div class="col-md-6">
                    <x-form.radio
                        name="status"
                        :label="__('label.status')"
                        :option="Common::option('status_active')"
                        :old="old('status', $category->status)"
                    />
                </div>

                <div class="col-12">
                    <x-form.text-area
                        name="description"
                        :label="__('label.description')"
                        :old="old('description', $category->description)"
                        :optional="true"
                        rows="3"
                        placeholder="Tuliskan deskripsi singkat kategori produk..."
                    />
                </div>
            </div>

            <x-form.button-submit :cancel-route="route('product-category.index')" />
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
})
</script>
@endpush
