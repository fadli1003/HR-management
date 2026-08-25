<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Departement extends Model
{
    protected $table = 'departements';
    protected $fillable = [
        'nama',
        'perusahaan_id',
    ];

<<<<<<< HEAD
    public function jabatan(): HasMany
=======
    public function jabatans(): HasMany
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
    {
        return $this->hasMany(Jabatan::class);
    }

<<<<<<< HEAD
    public function karyawan()
    {
        // return $this->throughJabatan()->hasKaryawan();
        return $this->hasManyThrough(Karyawan::class, Jabatan::class);
=======
    public function karyawans(): HasMany
    {
        return $this->throughJabatans()->hasKaryawan();
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
    }

    public function scopeInPerusahaan($query)
    {
        return $query->where('perusahaan_id', session('perusahaan_id'));
    }
}
