<?php

use Livewire\Volt\Component;
use Illuminate\Support\Facades\URL;

new class extends Component {
    public $sesi_perusahaan;

    public function mount($perusahaan)
    {
        $this->sesi_perusahaan = $perusahaan;
    }

    public function pilihPerusahaan($id)
    {
        session(['perusahaan_id' => $this->sesi_perusahaan->id]);
        return $this->redirectIntended(URL::previous(), true);
<<<<<<< HEAD
    }
=======
    }   
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
}; ?>

<div>
    <flux:menu.item class="cursor-pointer" wire:click="pilihPerusahaan({{ $sesi_perusahaan->id }})">
        {{ $sesi_perusahaan->nama}}
    </flux:menu.item>
</div>
