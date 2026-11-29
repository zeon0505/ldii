<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Kategori extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'slug',
        'deskripsi',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Kategori $kategori): void {
            if (empty($kategori->slug)) {
                $kategori->slug = Str::slug($kategori->nama);
            }
        });

        static::updating(function (Kategori $kategori): void {
            $kategori->slug = Str::slug($kategori->nama);
        });
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('nama');
    }

    /** @return HasMany<Berita> */
    public function beritas(): HasMany
    {
        return $this->hasMany(Berita::class, 'kategori', 'slug');
    }
}
