<?php

namespace App\Livewire\Admin\Departement;

use App\Models\Departement;
use Livewire\Component;

class Edit extends Component
{
    public $departement;
    public function rules()
    {   
        return [ 'departement.nama' => 'required|string|max:255'];
    }
    public function mount($id)
    {
        $this->departement = Departement::find($id);
    }
    public function save()
    {
        $this->validate();
        $this->departement->save();
        session()->flash('sukses', 'Departement berhasil diupdate.');
        return $this->redirectIntended(route('departement.index', true));
    }
    public function render()
    {
        return view('livewire.admin.departement.edit');
    }
}
