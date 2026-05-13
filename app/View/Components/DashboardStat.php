<?php

namespace App\View\Components;

use Illuminate\View\Component;

class DashboardStat extends Component
{
    public $title;
    public $value;
    public $icon;
    public $color;
    public $textColor;
    public $tooltip;

    /**
     * Create a new component instance.
     *
     * @param string $title
     * @param mixed $value
     * @param string|null $icon
     * @param string $color
     * @param string $textColor
     * @param string|null $tooltip
     */
    public function __construct($title, $value, $icon = null, $color = 'bg-white', $textColor = 'text-gray-800', $tooltip = null)
    {
        $this->title = $title;
        $this->value = $value;
        $this->icon = $icon;
        $this->color = $color;
        $this->textColor = $textColor;
        $this->tooltip = $tooltip;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render()
    {
        return view('components.dashboard-stat');
    }
}