@extends('layouts.backend.index')

@section('title', $title)
@section('content')
<div class="card card-page">
    <div class="card-header">
        <x-section.page
            :label="$title"
            :icon="$icon"
            :breadcrumbs="[
                ['label' => __('label.dashboard'), 'url' => route('dashboard.index')],
                ['label' => $title],
            ]"
            :create-route="route('product.create')"
            action="index"
        />
    </div>

    <div class="card-body">
        <div class="row g-3 mb-3">
            <div class="col-sm-6 col-md-4">
                <x-form.select
                    id="filter-category"
                    name="filter_category"
                    :label="__('label.category')"
                    :placeholder="__('label.all_categories')"
                    :option="$categories"
                    :optional="true"
                />
            </div>

            <div class="col-sm-6 col-md-3">
                <x-form.select
                    id="filter-status"
                    name="filter_status"
                    :label="__('label.status')"
                    :placeholder="__('label.all_status')"
                    :option="Common::option('status_active')"
                    :optional="true"
                />
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover" id="table-product">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th style="width: 130px;">{{ __('label.sku') }}</th>
                        <th>{{ __('label.name') }} {{ __('label.product') }}</th>
                        <th>{{ __('label.category') }}</th>
                        <th class="text-end" style="width: 150px;">{{ __('label.price') }}</th>
                        <th class="text-center" style="width: 120px;">{{ __('label.stock') }}</th>
                        <th class="text-center" style="width: 110px;">{{ __('label.status') }}</th>
                        <th class="text-center" style="width: 60px;">#</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link href="{{ asset('vendors/datatables.net/datatables.net/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet">
@endpush

@push('scripts')
<script src="{{ asset('vendors/datatables.net/datatables.min.js') }}" type="text/javascript"></script>
<script src="{{ asset('vendors/datatables.net/datatables.net/js/dataTables.bootstrap5.min.js') }}" type="text/javascript"></script>

<script>
$(document).ready(function() {
    window.LaravelDataTables = window.LaravelDataTables || {}
    window.LaravelDataTables["table-product"] = $("#table-product").DataTable({
        dom: datatable_dom,
        language: {
            ...datatable_language,
            emptyTable: `<x-section.datatable-no-data
                :icon="$icon"
                :actionRoute="route('product.create')"
            />`
        },
        ajax: {
            url: "{{ route('product.datatable') }}",
            type: "POST",
            data: function(d) {
                d.category_id = $("#filter-category").val()
                d.status = $("#filter-status").val()
            }
        },
        processing: true,
        serverSide: true,
        deferRender: true,
        ordering: true,
        order: [[ 2, 'asc' ]],
        aLengthMenu: datatable_length,
        drawCallback: function() {
            $(".set-tooltip").tooltip({
                container: "body"
            })
        },
        columns: [
            {
                data: "id",
                class: "align-middle",
                width: "50px",
                orderable: false,
                searchable: false,
                render: function(data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1
                }
            },
            {
                data: "sku",
                class: "align-middle",
                render: function(data) {
                    return `<span class="badge bg-label-secondary">${htmlEntities(data)}</span>`
                }
            },
            {
                data: "name",
                class: "align-middle fw-semibold",
                render: function(data) {
                    return htmlEntities(data)
                }
            },
            {
                data: "category_name",
                class: "align-middle",
                orderable: false,
                render: function(data) {
                    return htmlEntities(data)
                }
            },
            {
                data: "price",
                class: "align-middle text-end fw-semibold",
                searchable: false,
                render: function(data, type, row) {
                    return row.price_formatted
                }
            },
            {
                data: "stock",
                class: "align-middle text-center",
                searchable: false,
                render: function(data, type, row) {
                    return row.stock_badge
                }
            },
            {
                data: "status",
                class: "align-middle text-center",
                searchable: false,
                render: function(data, type, row) {
                    return row.status_badge
                }
            },
            {
                data: null,
                class: "align-middle text-center",
                orderable: false,
                searchable: false,
                render: function(data, type, row) {
                    const url_edit = "{{ route('product.edit', '#') }}".replace("#", row.encrypted_id)
                    const url_destroy = "{{ route('product.destroy', '#') }}".replace("#", row.encrypted_id)

                    return `
                    <div class="dropdown">
                        <button class="btn btn-light btn-sm" type="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-ellipsis-vertical"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="${url_edit}">
                                    <i class="fas fa-pencil-alt me-2"></i> Ubah
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="javascript:void(0)"
                                    onclick="deleteConfirm('${url_destroy}', false, 'table-product')">
                                    <i class="fas fa-trash me-2"></i> Hapus
                                </a>
                            </li>
                        </ul>
                    </div>`
                }
            }
        ]
    })

    $("#filter-category, #filter-status").on("change", function() {
        window.LaravelDataTables["table-product"].ajax.reload()
    })

    $($.fn.dataTable.tables(true)).css('width', '100%')
})
</script>
@endpush
