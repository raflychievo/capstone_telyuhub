<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\Support\Collection;

class EventGrid extends Component
{
    public Collection $events;
    public string $title;
    public bool $filterable;
    public bool $grayscale;

    public function __construct(
        Collection $events,
        string $title = 'Events',
        bool $filterable = true,
        bool $grayscale = false
    ) {
        $this->events = $events;
        $this->title = $title;
        $this->filterable = $filterable;
        $this->grayscale = $grayscale;
    }

    public function render()
    {
        return view('components.event-grid');
    }
}
