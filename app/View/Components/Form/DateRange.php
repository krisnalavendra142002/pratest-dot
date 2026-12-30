<?php

namespace App\View\Components\Form;

use Carbon\Carbon;
use Illuminate\View\Component;

class DateRange extends Component
{
    public $label, $old, $optional, $info, $range;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($label = false, $old = [], $optional = false, $info = '', $range = null)
    {
        $now = Carbon::now();
        $this->label = $label;
        $this->old = $old;
        $this->optional = $optional;
        $this->info = $info;
        if (empty($range)) {
            $this->range = "{
                'Hari Ini': [moment(), moment()],
                'Bulan Ini': [moment().startOf('month'), moment().endOf('month')],
                'Bulan Lalu': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')],
                'Tahun Ini ': [moment('" . $now->year . "-01-01'), moment('" . $now->year . "-12-31')],
                'Tahun Lalu': [moment('" . ($now->year - 1) . "-01-01'), moment('" . ($now->year - 1) . "-12-31')],
            }";

            // 'Seluruhnya': [moment('2024-01-01'), moment('" . $now->year . "-12-31')],
        } else {
            $this->range = $range;
        }
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.form.date-range');
    }
}
