<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
<<<<<<< HEAD
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Perusahaan extends Model
{
    use SoftDeletes;
=======

class Perusahaan extends Model
{
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
    protected $fillable = [
        'nama',
        'email',
        'logo',
        'website',
    ];
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'pengguna_perusahaan');
    }

<<<<<<< HEAD
    public function departement(): HasMany
=======
    public function departements(): HasMany
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
    {
        return $this->hasMany(Departement::class, 'perusahaan_id');
    }

<<<<<<< HEAD
    public function jabatan(): HasMany
=======
    public function jabatans(): HasMany
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
    {
        return $this->throughDepartement()->hasJabatan();
    }

<<<<<<< HEAD
    public function getLogoUrlAttribute(): string
    {
        return $this->logo ? asset('storage/' . $this->logo) : asset('img/logo_default.png');
    }

    public function initials(): String
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }
=======
    public function logo()
    {
        return $this->logo ? asset('storage/' . $this->logo) : asset('img/logo_default.png');
    }
>>>>>>> 629dc3786c415e1fe234684d0c21c6e170c7bef7
}
