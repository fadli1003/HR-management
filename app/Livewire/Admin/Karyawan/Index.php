<?php

namespace App\Livewire\Admin\Karyawan;

use App\Models\Karyawan;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, WithoutUrlPagination;
    public function delete($id)
    {
        Karyawan::find($id)->delete();
        session()->flash('sukses', 'Karyawan berhasil dihapus.');
    }  
    public function render()
    {
        return view('livewire.admin.karyawan.index', [
            'karyawan' => Karyawan::inPerusahaan()->paginate(10)
        ]);
    }
}
