<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class DetailGallery extends Model
{
    use HasFactory;

    protected $table = 'detail_galleries';

    protected $fillable = ['image', 'caption', 'galeri_id', 'gallery_id'];

    public static function galleryForeignKey(): string
    {
        return Schema::hasColumn('detail_galleries', 'gallery_id')
            ? 'gallery_id'
            : 'galeri_id';
    }

    public function galeri(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Gallery::class, static::galleryForeignKey());
    }
}
