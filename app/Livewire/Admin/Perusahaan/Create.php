<?php

namespace App\Livewire\Admin\Perusahaan;

use App\Models\Perusahaan;
use Livewire\Component;
use Livewire\WithFileUploads;

class Create extends Component
{   
    use WithFileUploads;
    public $perusahaan;
    public $logo;

    public function rules()
    {
        return [
            'perusahaan.nama' => 'required|string|max:255',
            'perusahaan.email' => 'required|string|max:255',
            'perusahaan.website' => 'nullable|url|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ];
    }

    public function mount()
    {
        $this->perusahaan = new Perusahaan();
    }
    public function save()
    {
        $this->validate();
        if ($this->logo) {
            $this->perusahaan->logo = $this->logo->store('logos', 'public');
        }
        $this->perusahaan->save();
        session()->flash('sukses', 'Perusahaan berhasil ditambahkan.');
        return $this->redirectIntended(route('perusahaan.index'), true); 
    }
    public function render()
    {
        return view('livewire.admin.perusahaan.create');
    }
}
