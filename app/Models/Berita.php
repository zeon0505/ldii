<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Berita extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'slug',
        'thumbnail',
        'ringkasan',
        'konten',
        'kategori',
        'is_published',
        'published_at',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'views' => 'integer',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Berita $berita): void {
            if (empty($berita->slug)) {
                $berita->slug = Str::slug($berita->judul);
            }
        });
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->orderByDesc('published_at')
            ->orderByDesc('created_at');
    }

    /**
     * Format tanggal dan jam publikasi dalam zona waktu WIB.
     */
    public function formattedTimestamp(): string
    {
        $date = $this->published_at ?? $this->created_at;

        return $date->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i').' WIB';
    }
}
