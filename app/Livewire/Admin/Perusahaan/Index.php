<?php

namespace App\Livewire\Admin\Perusahaan;

use App\Models\Perusahaan;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;

class Index extends Component
{
    public function delete($id)
    {
        $perusahaan = Perusahaan::find($id);
        if($perusahaan->logo) {
            Storage::disk('public')->delete($perusahaan->logo);
        }
        $perusahaan->delete();
        session()->flash('sukses', 'Perusahaan berhasil dihapus.');
    }
    public function render()
    {
        return view('livewire.admin.perusahaan.index', [
            'perusahaan' => Perusahaan::latest()->paginate(perPage: 10),
        ]);
    }
}
