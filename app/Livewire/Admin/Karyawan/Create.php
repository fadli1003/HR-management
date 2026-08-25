<?php

namespace App\Livewire\Admin\Karyawan;

use App\Models\Departement;
use App\Models\Jabatan;
use App\Models\Karyawan;
use Livewire\Component;

class Create extends Component
<<<<<<< HEAD
{   
=======
{
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
    public $karyawan;
    public $departement_id;

    public function rules()
    {
        return [
            'karyawan.nama' => 'required|string|max:255',
<<<<<<< HEAD
            'karyawan.email' => 'required|email|max:255',
=======
            'karyawan.email' => 'required|email|max:255|unique:email',
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
            'karyawan.no_hp' => 'required|string|max:255',
            'karyawan.alamat' => 'required|string|max:255',
            'karyawan.jabatan_id' => 'required|exists:jabatans,id',
        ];
    }
    public function mount()
    {
        $this->karyawan = new Karyawan();
    }
    public function save()
    {
        $this->validate();
        $this->karyawan->save();
        session()->flash('sukses', 'Karyawan berhasil ditambahkan.');
        return $this->redirectIntended(route('karyawan.index'), true);
    }
    public function render()
    {
        $jabatan = Jabatan::inPerusahaan()->where('departement_id', $this->departement_id)->get();
        return view('livewire.admin.karyawan.create', [
            'jabatan' => $jabatan,
            'departement' => Departement::inPerusahaan()->get(),
        ]);
    }
}
