<?php

namespace App\Livewire\Admin\Jabatan;

use App\Models\Departement;
use App\Models\Jabatan;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, WithoutUrlPagination;
    public function delete($id)
    {
        Jabatan::find($id)->delete();
        session()->flash('sukses', 'Jabatan berhasil dihapus.');
    }
    public function render()
    {
        // $jabatan = Jabatan::inPerusahaan()->where('departement_id', $this->departement_id)->get();
        return view('livewire.admin.jabatan.index', [
<<<<<<< HEAD
            'jabatan' => Jabatan::inPerusahaan()->paginate(10)
=======
            'jabatan' => Jabatan::inPerusahaan()->orderBy('departement_id')->latest()->paginate(10)
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
        ]);
    }
}
