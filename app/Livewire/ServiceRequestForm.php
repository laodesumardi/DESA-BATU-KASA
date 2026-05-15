<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\ServiceRequest;
use App\Models\Service;

class ServiceRequestForm extends Component
{
    use WithFileUploads;

    public $service;
    public $nik, $full_name, $phone, $address, $additional_info;
    public $attachments = [];

    public function mount(Service $service)
    {
        $this->service = $service;
    }

    public function submit()
    {
        $this->validate([
            'nik' => 'required',
            'full_name' => 'required',
            'phone' => 'required',
            'address' => 'required',
        ]);

        $files = [];

        if ($this->attachments) {
            foreach ($this->attachments as $file) {
                $files[] = $file->store('attachments', 'public');
            }
        }

        ServiceRequest::create([
            'request_number' => 'REQ-' . time(),
            'resident_id' => 1, // sementara (nanti bisa auth user)
            'service_id' => $this->service->id,
            'additional_info' => $this->additional_info,
            'attachments' => json_encode($files),
            'status' => 'pending',
        ]);

        session()->flash('success', 'Pengajuan berhasil dikirim!');
        $this->reset();
    }

    public function render()
    {
        return view('livewire.service-request-form');
    }
}
