<?php

namespace App\View\Components\Form;

use Illuminate\View\Component;

class InputPassword extends Component
{
    public $label, $old, $optional, $info, $addon;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($label=false, $old='', $optional=false, $info='', $addon="<i class='ti ti-lock'></i>")
    {
        $this->label = $label;
        $this->old = $old;
        $this->optional = $optional;
        $this->info = $info;
        $this->addon = $addon;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.form.input-password');
    }
}
