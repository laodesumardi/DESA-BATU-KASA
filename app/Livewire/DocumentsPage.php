<?php

namespace App\Livewire;

use App\Models\Document;
use Livewire\Component;
use Livewire\WithPagination;

class DocumentsPage extends Component
{
    use WithPagination;

    public $search = '';
    public $category = '';

    protected $queryString = ['search', 'category'];

    // Definisikan categories
    protected function getCategories()
    {
        return [
            'perdes' => 'Peraturan Desa',
            'peraturan' => 'Peraturan Lainnya',
            'laporan' => 'Laporan',
            'profil' => 'Profil Desa',
            'surat' => 'Surat Keputusan',
            'umum' => 'Dokumen Umum',
        ];
    }

    public function render()
    {
        $documents = Document::query()
            ->when($this->category, function ($query) {
                return $query->where('category', $this->category);
            })
            ->when($this->search, function ($query) {
                return $query->where('title', 'like', '%' . $this->search . '%')
                    ->orWhere('description', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(12);

        return view('livewire.documents-page', [
            'documents' => $documents,
            'categories' => $this->getCategories(),
        ]);
    }
}
