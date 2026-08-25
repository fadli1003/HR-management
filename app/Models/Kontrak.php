<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
<<<<<<< HEAD
use Illuminate\Database\Eloquent\SoftDeletes;

class Kontrak extends Model
{

=======

class Kontrak extends Model
{
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
   protected $fillable = [
        'awal_kontrak',
        'selesai_kontrak',
   ];

   public function jabatan() :BelongsTo
   {
        return $this->belongsTo(Jabatan::class);
   }

   public function karyawan() :BelongsTo
   {
        return $this->belongsTo(Karyawan::class);
   }

   public function scopeInPerusahaan($query)
   {
        return $query->whereHas('jabatan', function ($q){
            $q->inPerusahaan();
        });
   }
<<<<<<< HEAD
   public function getDurasiAttribute()
=======
   public function getAttributeDurasi()
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
   {
        return Carbon::parse($this->awal_kontrak)->diffForHumans($this->selesai_kontrak);
   }

   public function scopeCariByKaryawan($query, $nama)
   {
        return $query->whereHas('karyawan', function ($q) use ($nama){
            $q->where('nama', 'like', "%$nama%");
        });
   }

   public function getTotalPendapatan($bulanTahun)
   {
        return $this->tipe_harga == 'perbulan' ? $this->harga : $this->harga * Carbon::parse($bulanTahun)->daysInMonth();
   }
}
