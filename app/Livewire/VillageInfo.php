<?php

namespace App\View\Components;

use App\Models\VillageProfile;
use Illuminate\View\Component;

class VillageInfo extends Component
{
    public $profile;

    public function __construct()
    {
        $this->profile = VillageProfile::first();
    }

    public function render()
    {
        return view('components.village-info');
    }
}
