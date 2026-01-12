<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $table = 'karyawans';
    protected $fillable = [
        'nama',
        'email',
        'no_hp',
        'jabatan_id',
        'alamat',
    ];

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class);
    }

    public function departement()
    {
        return $this->jabatan->departement;
    }

    public function scopeInPerusahaan($query)
    {
        return $query->whereHas('jabatan', function ($q){
            $q->inPerusahaan();
        });
    }
    public function scopeCariByNama($query, $nama)
    {
        return $query->where('nama', 'like', '%' . $nama . '%');
    }
    public function gajis()
    {
        return $this->hasMany(Gaji::class);
    }
    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class);
    }
    public function kontraks()
    {
        return $this->hasMany(Kontrak::class);
    }
    public function getKontrakAktif($awal_kontrak = null, $selesai_kontrak = null)
    {
        $awal_kontrak = $awal_kontrak ?? now();
        $selesai_kontrak = $selesai_kontrak ?? now();
        return $this->kontraks()->where('awal_kontrak', '<=', $awal_kontrak)
                            ->where('selesai_kontrak', '>=', $selesai_kontrak)
                            ->first();
    }
}
