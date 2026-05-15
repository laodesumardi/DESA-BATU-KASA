<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\VillageProfile;
use App\Models\Resident;
use App\Models\Article;
use App\Models\UMKM;

class HomePage extends Component
{
    public $profile;

    public function mount()
    {
        $this->profile = VillageProfile::first();
    }

    public function render()
    {
        return view('livewire.home-page', [
            'profile' => $this->profile,

            'totalNews' => Article::published()->count(),
            'totalUmkm' => UMKM::active()->count(),

            'latestNews' => Article::latest()->take(6)->get(),
            'latestAnnouncements' => collect(),
            'upcomingEvents' => collect(),
        ]);
    }
}
