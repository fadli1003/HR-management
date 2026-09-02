<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Perusahaan extends Model
{
    use SoftDeletes;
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

    public function departement(): HasMany
    {
        return $this->hasMany(Departement::class, 'perusahaan_id');
    }

    public function jabatan(): HasMany
    {
        return $this->throughDepartement()->hasJabatan();
    }

    public function getLogoUrlAttribute(): string
    {
        return $this->logo ? asset('storage/' . $this->logo) : asset('img/logo_default.png');
    }

    // public function initials(): String
    // {
    //     return Str::of($this->name)
    //         ->explode(' ')
    //         ->take(2)
    //         ->map(fn ($word) => Str::substr($word, 0, 1))
    //         ->implode('');
    // }
}
