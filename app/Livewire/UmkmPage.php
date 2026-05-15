<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Umkm;
use App\Models\Product;

class UmkmPage extends Component
{
    public $search = '';

    public function render()
    {
        $umkms = Umkm::query()
            ->when($this->search, function ($q) {
                $q->where('business_name', 'like', "%{$this->search}%");
            })
            ->get();

        $featuredProducts = Product::available()
            ->latest()
            ->take(8)
            ->get();

        return view('livewire.umkm-page', compact('umkms', 'featuredProducts'));
    }
}
