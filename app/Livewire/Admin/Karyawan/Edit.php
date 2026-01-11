<?php

namespace App\Livewire\Admin\Karyawan;

use App\Models\Departement;
use App\Models\Jabatan;
use App\Models\Karyawan;
use Livewire\Component;

class Edit extends Component
{
    public $karyawan;
    public $departement_id;

    public function rules()
    {
        return [
            'karyawan.nama' => 'required|string|max:255',
            'karyawan.email' => 'required|email|max:255',
            'karyawan.no_hp' => 'required|string|max:255',
            'karyawan.alamat' => 'required|string|max:255',
            'karyawan.jabatan_id' => 'required|exists:jabatans,id',
        ];
    }
    public function mount($id)
    {
        $this->karyawan = Karyawan::find($id);
        $this->departement_id = $this->karyawan->jabatan->departement_id;
    }
    public function save()
    {
        $this->validate();
        $this->karyawan->save();
        session()->flash('sukses', 'Karyawan berhasil diperbarui.');
        return $this->redirectIntended(route('karyawan.index'), true);
    }
    public function render()
    {
        $jabatan = Jabatan::inPerusahaan()->where('departement_id', $this->departement_id)->get();
        return view('livewire.admin.karyawan.edit', [
            'jabatan' => $jabatan,
            'departement' => Departement::inPerusahaan()->get(),
        ]);
    }
}
