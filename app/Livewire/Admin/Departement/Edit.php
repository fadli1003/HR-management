<?php

namespace App\Livewire\Admin\Departement;

use App\Models\Departement;
use Livewire\Component;

class Edit extends Component
{
    public $departement;
<<<<<<< HEAD
    public function rules()
    {   
=======

    public function rules()
    {
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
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
