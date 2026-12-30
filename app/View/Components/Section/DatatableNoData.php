<?php

namespace App\View\Components\Section;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class DatatableNoData extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public string $icon,
        public string $description = 'Tambahkan data baru untuk memulai dengan klik tombol create dibawah ini',
        public string $actionRoute = '',
        public string $actionLabel = 'button.create',
        public string $actionIcon = 'fa-solid fa-plus',
        public string $actionClass = 'btn btn-primary btn-sm',
    ) {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.section.datatable-no-data');
    }
}
