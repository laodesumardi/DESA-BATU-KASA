<?php

namespace App\Livewire;

use App\Models\VillageProfile;
use App\Models\EmergencyContact;
use Livewire\Component;

class ContactPage extends Component
{
    public function render()
    {
        $profile = VillageProfile::first();
        $emergencyContacts = EmergencyContact::active()->ordered()->get();

        return view('livewire.contact-page', [
            'profile' => $profile,
            'emergencyContacts' => $emergencyContacts,
        ]);
    }
}
