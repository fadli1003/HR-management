<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
<<<<<<< HEAD
use Illuminate\Database\Eloquent\SoftDeletes;

class Payroll extends Model
{
    use SoftDeletes;
=======

class Payroll extends Model
{
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
    public function perusahaan()
    {
        return $this->belongsTo(Perusahaan::class);
    }

<<<<<<< HEAD
    public function gaji()
=======
    public function gajis()
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
    {
        return $this->hasMany(Gaji::class);
    }

<<<<<<< HEAD
    public function pembayaran()
=======
    public function pembayarans()
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
    {
        return $this->hasMany(Pembayaran::class);
    }
    public function scopeInPerusahaan($query)
    {
        return $query->where('perusahaan_id', $this->perusahaan_id);
    }

<<<<<<< HEAD
    public function getBulanTahunAttribute()
=======
    public function getAttributeBulanTahun()
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
    {
        return $this->tahun . '-' . $this->bulan;
    }

<<<<<<< HEAD
    public function getBulanStringAttribute()
=======
    public function getAttributeBulanString()
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
    {
        return Carbon::parse($this->bulan_tahun)->format('F Y');
    }
}
