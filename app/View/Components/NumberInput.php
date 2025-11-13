<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\Support\Facades\View;

class NumberInput extends Component
{
    public string $name;
    public string $label;

    public function __construct(string $name, string $label)
    {
        $this->name  = $name;
        $this->label = $label;
    }

    public function render()
    {
        /* ---------- ambil nilai default ---------- */
        $latest = optional(auth()->user())
            ->dataEntries()
            ->latest()
            ->first();

        $default = '';
        if ($latest && is_array($latest->data)) {
            $default = $latest->data[$this->name] ?? '';
        }

        $value = old($this->name, $default);

        /* ---------- render inline view + data ---------- */
        return View::make('components.number-input-temp', [
            'name'  => $this->name,
            'label' => $this->label,
            'value' => $value,
        ]);
    }
}