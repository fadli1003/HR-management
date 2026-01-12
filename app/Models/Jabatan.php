<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    // protected $table = "jabatans";
    protected $fillable = [
        'jabatan',
        'departement_id',
    ];

    public function departement()
    {
        return $this->belongsTo(Departement::class);
    }
    public function karyawans()
    {
        return $this->hasMany(Karyawan::class);
    }

    public function scopeInPerusahaan($query)
    {
        return $query->whereHas('departement', function ($q){
            $q->inPerusahaan();
        });
    }
}
