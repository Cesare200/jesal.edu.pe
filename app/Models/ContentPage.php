<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentPage extends Model
{
    public const CATEGORIES = [
        'nosotros' => 'Nosotros',
        'academico' => 'Procesos académicos',
        'gestion' => 'Documentos de gestión',
        'entorno' => 'Entorno virtual',
    ];

    public const MENU_GROUPS = [
        'nosotros' => 'Nosotros',
        'gestion-institucional' => 'Gestión institucional',
        'de-interes' => 'De interés',
        'entorno-virtual' => 'Entorno virtual',
    ];

    public const MENU_SUBGROUPS = [
        'Procesos académicos' => 'Procesos académicos',
        'Documentos de gestión' => 'Documentos de gestión',
    ];

    protected $fillable = [
        'title',
        'slug',
        'category',
        'menu_group',
        'menu_subgroup',
        'menu_order',
        'show_in_menu',
        'excerpt',
        'body',
        'content_blocks',
        'attachment',
        'meta_title',
        'meta_description',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'show_in_menu' => 'boolean',
            'content_blocks' => 'array',
        ];
    }
}
