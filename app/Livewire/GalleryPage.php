<?php

namespace App\Livewire;

use App\Models\Gallery;
use Livewire\Component;
use Livewire\WithPagination;

class GalleryPage extends Component
{
    use WithPagination;

    public $type = 'all';

    public function render()
    {
        $galleries = Gallery::query()
            ->when($this->type != 'all', function ($query) {
                return $query->where('type', $this->type);
            })
            ->latest()
            ->paginate(12);

        return view('livewire.gallery-page', [
            'galleries' => $galleries,
        ]);
    }
}
