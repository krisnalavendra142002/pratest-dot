@if ($label !== false)
    @php
    $divclose = '</div>';
    $optional = ($optional) ? '' : ' <span class="text-danger set-tooltip" title="Wajib Diisi">*</span>';
    @endphp

    <div class="form-group">
        <label>{!! $label !!}{!! $optional !!}</label>
@endif

<select {{ $attributes->merge(['class' => 'select2 form-control', 'data-placeholder' => $attributes->get('placeholder') ?? '']) }}>

    <option value="">{{ $attributes->get('placeholder') ?? '' }}</option>

    @php
    // Kunci pilihan yang berupa angka diubah PHP menjadi integer, sedangkan nilai lama
    // yang kosong bernilai null. Perbandingan longgar membuat pilihan bernilai 0 ikut
    // terpilih walau belum ada yang dipilih, jadi keduanya disamakan dulu menjadi teks.
    $toText = fn ($value) => match (true) {
        $value instanceof BackedEnum => (string) $value->value,
        is_bool($value) => $value ? '1' : '0',
        default => (string) $value,
    };

    $old_selected = is_array($old)
        ? array_map($toText, $old)
        : (($old === null || $old === '') ? [] : [$toText($old)]);
    @endphp

    @foreach ($option as $value => $label)
        @php $selected = in_array($toText($value), $old_selected, true) ? ' selected' : ''; @endphp

        <option value="{{ $value }}"{{ $selected }}>{{ $label }}</option>
    @endforeach
</select>

@if (!empty($info))
    <small class="text-muted">{{ $info }}</small>
@endif

@if ($loading)
    <div class="loading-option" id="loading-{{ $attributes->get('id') }}">
        <img src="{{ asset('img/loading.gif') }}">
    </div>
@endif

{!! @$divclose !!}

@push('styles')
    @once
    <link rel="stylesheet" href="{{ asset('vendors/select2/css/select2.min.css') }}">

    @endonce
@endpush

@push('scripts')
    @once
    <script src="{{ asset('vendors/select2/js/select2.full.min.js') }}"></script>

    <script>
    setSelect2()
    </script>
    @endonce
@endpush
