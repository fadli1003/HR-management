<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payroll extends Model
{
    use SoftDeletes;
    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class);
    }

    public function gaji()
    {
        return $this->hasMany(Gaji::class);
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class);
    }
    public function scopeInPerusahaan($query)
    {
        return $query->where('perusahaan_id', $this->perusahaan_id);
    }

    public function getBulanTahunAttribute()
    {
        return $this->tahun . '-' . $this->bulan;
    }

    public function getBulanStringAttribute()
    {
        return Carbon::parse($this->bulan_tahun)->format('F Y');
    }
}
