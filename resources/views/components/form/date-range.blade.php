    @if ($label !== false)
        @php
            $divclose = '</div>';
            $optional = ($optional) ? '' : ' <span class="text-danger set-tooltip" title="Wajib Diisi">*</span>';
        @endphp

        <div class="form-group {{ @$errors->has(@$attributes['name']) ? 'has-error' : '' }}">
            <label>{{ $label }}{!! $optional !!}</label>
    @endif


    <div id="{{ $attributes->get('id') }}-label"
        style="background: #fff; cursor: pointer; padding: 5px 10px; border: 1px solid #ccc; width: 100%">
        <i class="fa-solid fa-calendar-day text-primary"></i>&nbsp;
        <span></span> <i class="mdi mdi-menu-down"></i>
    </div>
    <input type='hidden' value="{{ @$old['start'] }}" id="{{ $attributes->get('id') }}-start" class="{{ $attributes->get('class') }}"
        name="{{ $attributes->get('startname') ?? 'startname' }}">
    <input type='hidden' value="{{ @$old['end'] }}" id="{{ $attributes->get('id') }}-end" class="{{ $attributes->get('class') }}"
        name="{{ $attributes->get('endname') ?? 'endname' }}">

    @if (!empty($info))
        <small class="text-muted">{{ $info }}</small>
    @endif

    @if (@$errors->has(@$attributes['name']) && $label !== false)
        @foreach ($errors->get(@$attributes['name']) as $message)
            <p class="text-danger">{{ ucfirst($message) }}</p>
        @endforeach
    @endif
    {!! @$divclose !!}


    @push('styles')
        @once
            <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
        @endonce
    @endpush

    @push('scripts')
        @once
            <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
            <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
        @endonce

        <script type="text/javascript">
            $(function() {

                var start =moment();
                var end =  moment();

                function cb(s, e) {
                    start = s
                    end = e

                    const sf = s.format('YYYY-MM-DD')
                    const ef = e.format('YYYY-MM-DD')

                    $("#{{ $attributes->get('id') }}-label span").html(`${sf} - ${ef}`)
                    $("#{{ $attributes->get('id') }}-start").val(sf)
                    $("#{{ $attributes->get('id') }}-end").val(ef)

                    dateRangeCallback()
                }

                cb(start, end)

                $('#{{ $attributes->get('id') }}-label').daterangepicker({
                    startDate: start,
                    endDate: end,
                    ranges: {!! $range !!}
                }, cb);
            });
        </script>
    @endpush
