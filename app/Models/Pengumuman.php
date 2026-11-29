<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    use HasFactory;

    protected $table = 'pengumumans';

    protected $fillable = [
        'judul',
        'isi',
        'lampiran',
        'is_published',
        'published_at',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'views' => 'integer',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderByDesc('published_at');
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
