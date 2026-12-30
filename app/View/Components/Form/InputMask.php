<?php

namespace App\View\Components\Form;

use Illuminate\View\Component;

class InputMask extends Component
{
    public $label, $old, $optional, $info, $mask;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($mask, $label=false, $old='', $optional=false, $info='')
    {
        $this->label = $label;
        $this->old = $old;
        $this->optional = $optional;
        $this->info = $info;
        $this->mask = $mask;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.form.input-mask');
    }
}
