<?php

namespace App\Livewire\Admin\Kontrak;

use App\Models\Departement;
use App\Models\Jabatan;
use App\Models\Karyawan;
use App\Models\Kontrak;
use Livewire\Component;

class Edit extends Component
{
    public $kontrak;
    public $cari = '';
    public $departement_id;
    public $jabatans;

    public function rules()
    {
        return [
            'kontrak.jabatan_id' => 'required',
            'kontrak.karyawan_id' => 'required',
            'kontrak.awal_kontrak' => 'required|date',
            'kontrak.selesai_kontrak' => 'required|date|after:kontrak.awal_kontrak',
            'kontrak.tipe_harga' => 'required',
            'kontrak.harga' => 'required|numeric',
        ];
    }
    public function mount($id)
    {
        $this->kontrak = Kontrak::find($id);
        $this->cari = $this->kontrak->karyawan->nama;
        $this->departement_id = $this->kontrak->karyawan->jabatan->departement_id;
        $this->jabatans = Jabatan::where('id', $this->kontrak->karyawan->jabatan_id )->get();
    }
    public function pilihKaryawan($id)
    {
        $this->kontrak->karyawan_id = $id;
        $this->cari = $this->kontrak->karyawan->nama;
    }
    public function save()
    {
        $this->validate();
        $this->kontrak->save();
        session()->flash('sukses', 'Kontrak berhasil diupdate');
        return $this->redirectIntended(route('kontrak.index'), true);
    }
    public function render()
    {
        $karyawan = Karyawan::inPerusahaan()->cariByNama($this->cari)->get();
        $departement = Departement::inPerusahaan()->where('id', $this->departement_id)->get();
        $jabatan = $this->departement_id ? Departement::find($this->departement_id)->jabatan : collect();
        return view('livewire.admin.kontrak.edit', [
            'karyawan' => $karyawan,
            'departement' => $departement,
            'jabatan' => $jabatan,
            'jabatans' => $this->jabatans,
            'nama' => $this->cari,
        ]);
    }
}
