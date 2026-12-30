<?php

namespace App\View\Components\Section;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Page extends Component
{
    /**
     * Create a new component instance.
     *
     * @param  array<int, array{label: string, url?: string}>  $breadcrumbs
     */
    public function __construct(
        public string $label,
        public string $icon,
        public array $breadcrumbs = [],
        public string $createRoute = '',
        public string $action = '',
        public string $prefix = '',
    ) {}

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.section.page');
    }
}
