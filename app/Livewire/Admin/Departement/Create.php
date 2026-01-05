<?php

namespace App\Livewire\Admin\Departement;

use App\Models\Departement;
use Livewire\Component;

class Create extends Component
{
    public $departement;
    public function rules()
    {   
        return ['departement.nama' => 'required|string|max:255'];
    }
    public function mount()
    {
        $this->departement = new Departement();
    }
    public function save()
    {
        $this->validate();
        $this->departement->perusahaan_id = session('perusahaan_id');
        $this->departement->save();
        session()->flash('sukses', 'Departement berhasil dibuat.');
        return $this->redirectIntended(route('departement.index', true));
    }
    public function render()
    {
        return view('livewire.admin.departement.create');
    }
}
