<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    public const CATEGORIES = [
        'noticia' => 'Noticia',
        'convocatoria' => 'Convocatoria',
        'taller' => 'Taller',
        'convenio' => 'Convenio',
        'logro' => 'Logro estudiantil',
    ];

    protected $fillable = [
        'title',
        'slug',
        'category',
        'excerpt',
        'body',
        'content_blocks',
        'cover_image',
        'images',
        'is_featured',
        'is_published',
        'published_at',
        'meta_title',
        'meta_description',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
            'images' => 'array',
            'content_blocks' => 'array',
        ];
    }
}
