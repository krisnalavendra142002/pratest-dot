<?php

namespace App\View\Components;

use Illuminate\Support\Str;
use Illuminate\View\Component;

class MapPicker extends Component
{
    public $name, $label, $info, $hint, $optional;
    public $latitude_name, $longitude_name, $latitude, $longitude;
    public $uid, $coordinate;

    /**
     * Pemilih titik koordinat: kolom teks berisi "latitude, longitude",
     * tombol peta di sisinya, dan modal peta Leaflet.
     *
     * @return void
     */
    public function __construct(
        $name = 'coordinate',
        $label = null,
        $latitudeName = 'address_latitude',
        $longitudeName = 'address_longitude',
        $latitude = '',
        $longitude = '',
        $info = null,
        $hint = null,
        $optional = false
    ) {
        $this->name = $name;
        $this->label = $label ?? __('label.coordinate');
        $this->latitude_name = $latitudeName;
        $this->longitude_name = $longitudeName;
        $this->latitude = $latitude;
        $this->longitude = $longitude;
        $this->info = $info ?? __('string.coordinate_hint');
        $this->hint = $hint ?? __('string.map_click_hint_default');
        $this->optional = $optional;

        // Dipakai sebagai akhiran id supaya satu halaman boleh memuat lebih dari satu peta
        $this->uid = Str::slug($name, '_');
        $this->coordinate = ($latitude !== '' && $latitude !== null && $longitude !== '' && $longitude !== null)
            ? $latitude . ', ' . $longitude
            : '';
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.form.map-picker');
    }
}
