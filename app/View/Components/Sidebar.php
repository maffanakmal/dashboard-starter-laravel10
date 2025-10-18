<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Sidebar extends Component
{
    /**
     * Create a new component instance.
     */
    public $links;

    public function __construct()
    {
        $this->links = [
            [
                'label' => 'Dashboard Analitik',
                'route' => 'home',
                'is_active' => request()->routeIs('home'),
                'icon' => 'fa fa-home',
                'is_dropdown' => false,
            ],
            [
                'label' => 'Data Master',
                'route' => 'home',
                'is_active' => request()->routeIs('home'),
                'icon' => 'fa fa-database',
                'is_dropdown' => true,
                'sub_links' => [
                    [
                        'label' => 'Data Siswa',
                        'route' => 'home',
                        'is_active' => request()->routeIs('home'),
                    ],
                    [
                        'label' => 'Data Kelas',
                        'route' => 'home',
                        'is_active' => request()->routeIs('home'),
                    ],
                ],
            ],
        ];
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.sidebar');
    }
}
