<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AppLayout extends Component
{
    public function __construct(
<<<<<<< HEAD
        public array $nav = [],
        public ?string $title = null,
        /** Halaman tanpa header & pembungkus konten, dipakai pilih peran dan login. */
        public bool $polos = false,
    ) {}
=======
        public ?array $nav = [],
        public ?string $title = null,
        public bool $polos = false,
    ) {
        $this->nav = $nav ?? [];
    }
>>>>>>> 91d5fd567846ffc7e1c5b140a73bff09579cbb49

    public function render(): View
    {
        return view('layouts.app');
    }
}
