<?php

namespace App\Livewire;

use App\Models\VillageProfile;
use Livewire\Component;

class ProfilePage extends Component
{
    public $profile;

    public function mount()
    {
        $this->profile = VillageProfile::first();
    }

    public function render()
    {
        return view('livewire.profile-page', [
            'profile' => $this->profile,
        ]);
    }
}
