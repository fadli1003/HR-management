<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
<<<<<<< HEAD
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
=======
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7

class Jabatan extends Model
{
    // protected $table = "jabatans";
    protected $fillable = [
        'jabatan',
        'departement_id',
    ];

<<<<<<< HEAD
    public function departement() : BelongsTo
    {
        return $this->belongsTo(Departement::class);
    }
    public function karyawan() : HasMany
=======
    public function departement()
    {
        return $this->belongsTo(Departement::class);
    }
    public function karyawans()
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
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
