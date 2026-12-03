<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AppLayout extends Component
{
    public function __construct(
        public ?array $nav = [],
        public ?string $title = null,
        public bool $polos = false,
    ) {
        $this->nav = $nav ?? [];
    }

    public function render(): View
    {
        return view('layouts.app');
    }
}
