<?php

namespace App\View\Components\Form;

use Illuminate\View\Component;

class InputGroup extends Component
{
    public $label, $old, $optional, $info, $addon, $addon_end, $addon_position, $type;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($addon, $label=false, $old='', $optional=false, $info='', $addonEnd='', $addonPosition='left', $type='text')
    {
        $this->type = $type;
        $this->label = $label;
        $this->old = $old;
        $this->optional = $optional;
        $this->info = $info;
        $this->addon = $addon;
        $this->addon_end = $addonEnd;
        $this->addon_position = $addonPosition;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.form.input-group');
    }
}
