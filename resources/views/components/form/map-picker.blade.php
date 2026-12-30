<x-form.input-group-button
    :id="$name"
    :name="$name"
    :label="$label"
    :old="$coordinate"
    :info="$info"
    :button-id="'btn-map-' . $uid"
    button-class="btn btn-warning"
    button-type="button"
    button-label="<i class='ti ti-map-pin-plus'></i>"
    :button-title="__('button.select_on_map')"
    :optional="$optional"
/>

<input type="hidden" name="{{ $latitude_name }}" id="{{ $latitude_name }}" value="{{ $latitude }}">
<input type="hidden" name="{{ $longitude_name }}" id="{{ $longitude_name }}" value="{{ $longitude }}">

<div class="modal fade" id="modal-map-{{ $uid }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="ti ti-map-2"></i> &nbsp;{{ __('label.select_on_map') }}
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted mb-2"><small>{{ $hint }}</small></p>

                <div class="mb-3">
                    <x-form.input-group
                        id="map-search-{{ $uid }}"
                        addon="<i class='ti ti-search'></i>"
                        placeholder="{{ __('label.search_address') }}"
                        autocomplete="off"
                    />
                    <div class="list-group mt-1 map-search-result"
                        id="map-search-result-{{ $uid }}" style="max-height: 240px; overflow-y: auto; display: none;">
                    </div>
                </div>

                <div id="map-picker-{{ $uid }}" style="height: 420px; border-radius: 6px;"></div>
            </div>
            <div class="modal-footer">
                <span class="me-auto text-muted"><small id="map-selected-{{ $uid }}">-</small></span>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    {{ __('button.close') }}
                </button>
                <button type="button" class="btn btn-primary" id="btn-map-apply-{{ $uid }}">
                    <i class="ti ti-check me-2"></i>{{ __('button.choose') }}
                </button>
            </div>
        </div>
    </div>
</div>

@push('styles')
    @once
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    @endonce
@endpush

@push('scripts')
    @once
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    @endonce

<script>
$(document).ready(function() {
    // Titik tengah & zoom awal peta Indonesia, dipakai bila lokasi tidak diketahui
    const MAP_CENTER = [-2.5489, 118.0149]
    const MAP_ZOOM = 5
    const MAP_ZOOM_SELECTED = 16

    let map = null
    let marker = null
    let selected = null
    let searchTimer = null
    let searchRequest = null

    function mapRender() {
        if (map !== null) {
            map.invalidateSize()
            return
        }

        map = L.map("map-picker-{{ $uid }}").setView(MAP_CENTER, MAP_ZOOM)

        L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
            maxZoom: 19,
            attribution: "&copy; OpenStreetMap"
        }).addTo(map)

        map.on("click", function(e) {
            mapSetMarker(e.latlng.lat, e.latlng.lng)
        })
    }

    function mapSetMarker(latitude, longitude) {
        selected = {
            latitude: parseFloat(latitude).toFixed(7),
            longitude: parseFloat(longitude).toFixed(7)
        }

        if (marker === null) {
            marker = L.marker([latitude, longitude], { draggable: true }).addTo(map)

            marker.on("dragend", function() {
                let position = marker.getLatLng()
                mapSetMarker(position.lat, position.lng)
            })
        } else {
            marker.setLatLng([latitude, longitude])
        }

        $("#map-selected-{{ $uid }}").html(selected.latitude + ", " + selected.longitude)
    }

    /**
     * Koordinat masih kosong: minta izin lokasi ke browser. Bila diizinkan,
     * peta langsung diarahkan dan ditandai pada posisi sekarang; bila ditolak
     * peta tetap menampilkan seluruh Indonesia.
     */
    function mapLocate() {
        if (navigator.geolocation === undefined)
            return

        navigator.geolocation.getCurrentPosition(function(position) {
            // Diabaikan bila titik sudah dipilih sendiri sebelum izin dijawab
            if (selected !== null)
                return

            mapSetMarker(position.coords.latitude, position.coords.longitude)
            map.setView([position.coords.latitude, position.coords.longitude], MAP_ZOOM_SELECTED)
        }, function() {
            // Izin ditolak atau lokasi tidak terbaca, peta dibiarkan apa adanya
        }, {
            enableHighAccuracy: true,
            timeout: 10000
        })
    }

    function mapSearchRender(results) {
        let list = $("#map-search-result-{{ $uid }}")
        list.empty()

        if (results.length === 0) {
            list.append('<span class="list-group-item text-muted">' +
                '{{ __('string.map_search_not_found') }}</span>')
        } else {
            results.forEach(function(result) {
                list.append($('<button type="button" class="list-group-item list-group-item-action"></button>')
                    .text(result.display_name)
                    .attr('data-lat', result.lat)
                    .attr('data-lon', result.lon))
            })
        }

        list.show()
    }

    function mapSearch(query) {
        if (searchRequest !== null) {
            searchRequest.abort()
        }

        searchRequest = $.ajax({
            type: "GET",
            url: "https://nominatim.openstreetmap.org/search",
            dataType: "json",
            data: {
                format: "json",
                q: query,
                limit: 6,
                countrycodes: "id"
            },
            success: function(results) {
                mapSearchRender(results)
            }
        })
    }

    $("#map-search-{{ $uid }}").on("input", function() {
        let query = $(this).val().trim()

        clearTimeout(searchTimer)

        if (query.length < 3) {
            $("#map-search-result-{{ $uid }}").hide()
            return
        }

        // Ditunda supaya tidak mengirim request ke Nominatim di setiap ketukan tombol
        searchTimer = setTimeout(function() {
            mapSearch(query)
        }, 500)
    })

    $("#map-search-result-{{ $uid }}").on("click", ".list-group-item-action", function() {
        let latitude = parseFloat($(this).attr("data-lat"))
        let longitude = parseFloat($(this).attr("data-lon"))

        $("#map-search-{{ $uid }}").val($(this).text())
        $("#map-search-result-{{ $uid }}").hide()

        mapSetMarker(latitude, longitude)
        map.setView([latitude, longitude], MAP_ZOOM_SELECTED)
    })

    // Daftar saran ditutup bila area lain di dalam modal diklik
    $("#modal-map-{{ $uid }}").on("click", function(e) {
        if (!$(e.target).closest("#map-search-{{ $uid }}, #map-search-result-{{ $uid }}").length) {
            $("#map-search-result-{{ $uid }}").hide()
        }
    })

    function coordinateApply(latitude, longitude) {
        $("#{{ $latitude_name }}").val(latitude)
        $("#{{ $longitude_name }}").val(longitude)
        $("#{{ $name }}").val(latitude + ", " + longitude)
    }

    $("#btn-map-{{ $uid }}").click(function() {
        $("#modal-map-{{ $uid }}").modal("show")
    })

    $("#modal-map-{{ $uid }}").on("shown.bs.modal", function() {
        mapRender()

        $("#map-search-{{ $uid }}").val("")
        $("#map-search-result-{{ $uid }}").hide().empty()

        let latitude = $("#{{ $latitude_name }}").val()
        let longitude = $("#{{ $longitude_name }}").val()

        if (latitude !== "" && longitude !== "") {
            mapSetMarker(latitude, longitude)
            map.setView([latitude, longitude], MAP_ZOOM_SELECTED)
        } else
            mapLocate()
    })

    $("#btn-map-apply-{{ $uid }}").click(function() {
        if (selected === null) {
            setNotifInfo("{{ __('string.map_not_selected') }}")
            return
        }

        coordinateApply(selected.latitude, selected.longitude)
        $("#modal-map-{{ $uid }}").modal("hide")
    })

    // Koordinat boleh ditempel manual dengan format "latitude, longitude"
    $("#{{ $name }}").on("change", function() {
        let value = $(this).val().split(",")
        let latitude = parseFloat(value[0])
        let longitude = parseFloat(value[1])

        if (isNaN(latitude) || isNaN(longitude)) {
            coordinateApply("", "")
            $(this).val("")
            selected = null
            return
        }

        selected = { latitude: latitude, longitude: longitude }
        coordinateApply(latitude, longitude)

        if (map !== null) {
            mapSetMarker(latitude, longitude)
            map.setView([latitude, longitude], MAP_ZOOM_SELECTED)
        }
    })
})
</script>
@endpush
