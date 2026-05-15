<?php

namespace App\Livewire;

use App\Models\Aspiration;
use Livewire\Component;
use Livewire\WithPagination;

class AspirationsPage extends Component
{
    use WithPagination;

    public $category = 'all';
    public $status = 'all';

    public function render()
    {
        $aspirations = Aspiration::query()
            ->when($this->category != 'all', function ($query) {
                return $query->where('category', $this->category);
            })
            ->when($this->status != 'all', function ($query) {
                return $query->where('status', $this->status);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.aspirations-page', [
            'aspirations' => $aspirations,
        ]);
    }
}
