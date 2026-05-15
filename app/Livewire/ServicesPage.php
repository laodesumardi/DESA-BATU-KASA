<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Service;

class ServicesPage extends Component
{
    public $selectedService = null;

    public function selectService($id)
    {
        $this->selectedService = Service::find($id);
    }

    public function closeDetail()
    {
        $this->selectedService = null;
    }

    public function render()
    {
        return view('livewire.services-page', [
            'services' => Service::where('is_active', true)->latest()->get()
        ]);
    }
}
