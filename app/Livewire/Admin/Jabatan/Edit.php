<?php

namespace App\Livewire\Admin\Jabatan;

use App\Models\Departement;
use App\Models\Jabatan;
use Livewire\Component;

class Edit extends Component
{
    public $jabatan;
    public function rules()
    {
        return [
            'jabatan.jabatan' => 'required|string|max:255',
            'jabatan.departement_id' => 'required|exists:departements,id'
        ];
    }
    public function mount($id)
    {
        $this->jabatan = Jabatan::find($id);
    }
    public function save()
    {
        $this->validate();
        $this->jabatan->save();
        session()->flash('sukses', 'Jabatan berhasil diperbarui.');
        return $this->redirectIntended(route('jabatan.index', true));
    }
    public function render()
    {
        return view('livewire.admin.jabatan.edit', [
            'departement' => Departement::inPerusahaan()->get(),
        ]);
    }
}
