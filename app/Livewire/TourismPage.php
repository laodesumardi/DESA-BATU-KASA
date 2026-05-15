<?php

namespace App\Livewire;

use App\Models\Tourism;
use Livewire\Component;

class TourismPage extends Component
{
    public function render()
    {
        $tourisms = Tourism::active()->get();

        return view('livewire.tourism-page', [
            'tourisms' => $tourisms,
        ]);
    }
}
