<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jabatan extends Model
{
    // protected $table = "jabatans";
    protected $fillable = [
        'jabatan',
        'departement_id',
    ];

    public function departement() : BelongsTo
    {
        return $this->belongsTo(Departement::class);
    }
    public function karyawan() : HasMany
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
