<?php

namespace App\Livewire;

use App\Models\Aspiration;
use Livewire\Component;

class AspirationForm extends Component
{
    public $submitter_name;
    public $phone;
    public $message;
    public $category;
    public $success = false;

    protected $rules = [
        'submitter_name' => 'required|string|min:3|max:100',
        'phone' => 'nullable|string|max:20',
        'message' => 'required|string|min:10|max:1000',
        'category' => 'required|in:suggestion,criticism,complaint,proposal',
    ];

    protected $messages = [
        'submitter_name.required' => 'Nama wajib diisi',
        'submitter_name.min' => 'Nama minimal 3 karakter',
        'message.required' => 'Pesan wajib diisi',
        'message.min' => 'Pesan minimal 10 karakter',
        'category.required' => 'Kategori wajib dipilih',
    ];

    public function submit()
    {
        $this->validate();

        Aspiration::create([
            'submitter_name' => $this->submitter_name,
            'phone' => $this->phone,
            'message' => $this->message,
            'category' => $this->category,
            'status' => 'pending',
        ]);

        $this->success = true;
        $this->reset(['submitter_name', 'phone', 'message', 'category']);

        session()->flash('message', 'Aspirasi berhasil dikirim! Terima kasih atas partisipasi Anda.');
    }

    public function render()
    {
        return view('livewire.aspiration-form');
    }
}
