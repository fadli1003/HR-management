<?php

namespace App\Livewire\Admin\Departement;

use App\Models\Departement;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, WithoutUrlPagination;
    public function delete($id)
    {
        Departement::find($id)->delete();
        session()->flash('sukses', 'Depertement berhasil dihapus.');
    }
    public function render()
    {
        return view('livewire.admin.departement.index', [
<<<<<<< HEAD
            'departement' => Departement::inPerusahaan()->paginate(2)
=======
            'departement' => Departement::inPerusahaan()->paginate(10)
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
        ]);
    }
}
