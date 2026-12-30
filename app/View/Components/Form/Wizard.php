<?php

namespace App\View\Components\Form;

use Illuminate\View\Component;

class Wizard extends Component
{
    public $compact, $steps, $step_count, $cancel_route;

    /* Compact Format ( $compact ) -> Type : Object
    *   [
    *       'steps' => (object) [
    *           ['icon' => 'icon-class', 'name' => 'Step Label'],
    *           ...other step...
    *       ],
    *       ...other data or variable...
    *   ]
    */

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($compact, $cancelRoute)
    {
        $this->steps = json_decode(json_encode($compact->steps));
        $this->step_count = count($compact->steps);
        $this->compact = $compact;
        $this->cancel_route = $cancelRoute;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.form.wizard');
    }
}
