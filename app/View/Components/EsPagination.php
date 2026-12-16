<?php

namespace App\View\Components;

use Illuminate\Contracts\Pagination\Paginator;
use Illuminate\View\Component;
use Illuminate\View\View;

class EsPagination extends Component
{
    public function __construct(
        public Paginator $paginator
    ) {}

    public function render(): View
    {
        return view('components.es-pagination');
    }
}