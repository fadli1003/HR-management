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

    public function jabatan(): HasMany
    {
        return $this->hasMany(Jabatan::class);
    }

    public function karyawan()
    {
        // return $this->throughJabatan()->hasKaryawan();
        return $this->hasManyThrough(Karyawan::class, Jabatan::class);
    }

    public function scopeInPerusahaan($query)
    {
        return $query->where('perusahaan_id', session('perusahaan_id'));
    }
}
