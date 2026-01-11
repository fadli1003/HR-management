<?php

namespace App\Livewire\Admin\Jabatan;

use App\Models\Departement;
use App\Models\Jabatan;
use Livewire\Component;

class Create extends Component
{
    public $jabatan;
    public function rules()
    {
        return [
            'jabatan.jabatan' => 'required|string|max:255',
            'jabatan.departement_id' => 'required|exists:departements,id',
        ];
    }
    public function mount(){
        $this->jabatan = new Jabatan();
    }
    public function save()
    {
        $this->validate();
        $this->jabatan->save();
        session()->flash('sukses', 'Jabatan berhasil dibuat.');
        return $this->redirectIntended(route('jabatan.index', true));
    }
    public function render()
    {
        return view('livewire.admin.jabatan.create', [
            'departement' => Departement::inPerusahaan()->get(),
            'jabatan' => Jabatan::all(),
        ]);
    }
}
