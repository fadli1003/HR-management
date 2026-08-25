<?php

namespace App\Livewire\Admin\Kontrak;

use App\Models\Departement;
<<<<<<< HEAD
use App\Models\Jabatan;
=======
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
use App\Models\Karyawan;
use App\Models\Kontrak;
use Livewire\Component;

class Create extends Component
<<<<<<< HEAD
{
=======
{   
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
    public $kontrak;
    public $cari = '';
    public $departement_id;

    public function rules()
    {
        return [
            'kontrak.jabatan_id' => 'required',
            'kontrak.karyawan_id' => 'required',
            'kontrak.awal_kontrak' => 'required|date',
            'kontrak.selesai_kontrak' => 'required|date',
            'kontrak.tipe_harga' => 'required',
            'kontrak.harga' => 'required|numeric',
        ];
    }
    public function mount()
    {
        $this->kontrak = new Kontrak();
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
        session()->flash('sukses', 'Kontrak berhasil dibuat.');
        return $this->redirectIntended(route('kontrak.index'), true);
    }
    public function render()
    {
        $karyawan = Karyawan::inPerusahaan()->cariByNama($this->cari)->get();
        $departement = Departement::inPerusahaan()->get();
<<<<<<< HEAD
        $dept = Departement::find($this->departement_id);
        $jabatan = $dept ? $dept->jabatan : collect([]);
        // $karyawan_by_dept = Karyawan::inPerusahaan()->when($this->departement_id, function($query) {
        //     return $query->whereHas('jabatan', function($q) {
        //         $q->where('departement_id', $this->departement_id);
        //     });
        // })->get();
        $karyawan_by_dept = $dept ? $dept->karyawan : $karyawan;
        return view('livewire.admin.kontrak.create', [
            'karyawan' => $karyawan,
            'k_by_d' => $karyawan_by_dept,
=======
        $jabatan = $this->departement_id ? Departement::find($this->departement_id)->jabatan : collect();
        // $karyawans = $jabatan ? Karyawan::where('jabatan_id', Departement::find($this->departement_id)->jabatan) : collect();
        return view('livewire.admin.kontrak.create', [
            'karyawan' => $karyawan,
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
            'departement' => $departement,
            'jabatan' => $jabatan,
        ]);
    }
}
