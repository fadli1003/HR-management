<?php

namespace App\Livewire\Admin\Kontrak;

use App\Models\Departement;
use App\Models\Kontrak;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, WithoutUrlPagination;
    public $cari = '';
    // public $durasi;
    public function delete($id)
    {   
        Kontrak::find($id)->delete();
        session()->flash('sukses', 'Kontrak berhasil dihapus.');
    }

    public function render()
    {
        
        return view('livewire.admin.kontrak.index', [
            'kontrak' => Kontrak::inPerusahaan()->cariByKaryawan($this->cari)->paginate(10),
            // 'durasi' => Kontrak::inPerusahaan()->durasi(),
        ]);
    }
}
