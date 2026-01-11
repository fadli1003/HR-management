<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gaji extends Model
{
    protected $fillable = [
        'payroll_id',
        'karyawan_id',
        'gaji_bruto'
    ];

    public function payroll()
    {
        return $this->belongsTo(Payroll::class);
    }
    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }
}