<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class);
    }

    public function gajis()
    {
        return $this->hasMany(Gaji::class);
    }

    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class);
    }
    public function scopeInPerusahaan($query)
    {
        return $query->where('perusahaan_id', $this->perusahaan_id);
    }

    public function getAttributeBulanTahun()
    {
        return $this->tahun . '-' . $this->bulan;
    }

    public function getAttributeBulanString()
    {
        return Carbon::parse($this->bulan_tahun)->format('F Y');
    }
}
