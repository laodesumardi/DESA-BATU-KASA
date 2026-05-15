<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\GovernmentStructure;

class GovernmentStructuresPage extends Component
{
    public function render()
    {
        $structures = GovernmentStructure::where('is_active', true)
            ->orderBy('order_number')
            ->get();

        return view('livewire.government-structures-page', [
            'structures' => $structures
        ]);
    }
}
